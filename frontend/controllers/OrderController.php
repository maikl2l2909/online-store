<?php

namespace frontend\controllers;

use Biplane\YandexDirect\Api\V5\Contract\SuspendDynamicTextAdTargetsRequest;
use common\commands\AddToTimelineCommand;
use common\models\MailingList;
use common\models\OrderStatus;
use Yii;
use Swift_TransportException;
use yii\web\Controller;
use yii\helpers\Url;
use frontend\models\OrderForm;
use common\models\Order;
use common\models\OrderProduct;
use yz\shoppingcart\ShoppingCart;
use common\models\Product;
use common\enums\{PriceType, Country};
use common\models\OrderStatusChangeLog;

class OrderController extends Controller
{
    public function actionCreate()
    {
        // Глобальные настройки сайта.
        $priceType    = Yii::$app->priceType;
        $currencyCode = Yii::$app->currencyCode;
        $currencyRate = Yii::$app->currencyRate;
        
        $form = new OrderForm();
        $post = Yii::$app->request->post();
        $mailingListStatus = false;
        
        // меняем тип цен на разничные, если стояит оптовые цены и
        // при этом количество товаров в заказе меньше семи
        if ($canChangeRetailPriceType = $this->canChangeRetailPriceType()) {
            $priceType = PriceType::RETAIL;
        }
        
        if ($form->load($post) && $form->validate()) {

            // ---- условие на кол-во заказанных товаров (не больше 50 для 1 размера)
            $maxOrderProductCondition = true;
            foreach ($post['Product'] as $position) {
                foreach ($position as $size => $model) {
                    $model['quantity'] <= 10 ?: ($maxOrderProductCondition = false);
                }
            }

            if (!$maxOrderProductCondition) {
                Yii::$app->session->setFlash('alert', [
                    'body' => "Максимальное кол-во товаров одного размера не должно превышать 10.",
                    'options' => ['class' => 'alert-danger']
                ]);
                return $this->redirect(['cart/index']);
            }
            /* ---------------------------------------------------------------  */

            if ($form->mailingStatus == STATUS_ACTIVE && $form->email) {
                $model = new MailingList();
                $model->email = $form->email;
                $model->save();
                $mailingListStatus = true;
            }

            \Yii::$app->getSession()->setFlash('mailingListStatus', $mailingListStatus);

            $order = Order::create($form->name, $form->phone, $form->address, $form->email, null, $form->deliveryId, $form->paymentId);

            $order->time_of_order_code = $currencyCode;
            $order->time_of_order_rate = $currencyRate;

            // На момент оформления заказа (менеджеры в будущем могут изменять значения).
            $order->price_type    = $priceType;
            $order->currency_code = $currencyCode;
            $order->currency_rate = $currencyRate;
            $order->user_id = Yii::$app->user->id ?? null;
            
            // ставим метку true|false, что изменился тип цен с оптовых на розничные
            $order->changed_wholesale_price_type = $canChangeRetailPriceType;

            $order->order_region = isset($_COOKIE["city-data"]) ? json_decode($_COOKIE["city-data"])->postalCode : null;
            
            /**
             * Когда выбрано местоположение Россия и адрес не пустой
             * @todo Вынести в CommandBus, чтобы не тормозить оформление заказа HTTP-запросом к сервису DaData
             * @todo Именно в CommandBus обрабатывать исключения, а не бросать их пользователю
             */
            if (Country::RUSSIA == $post['location'] && !empty($order->address)) {
                /** @todo Лучше не использовать getBalance(), а вынести проверку адреса в фон */
                if (\Yii::$app->dadata->getBalance() > 0) {
                    $address = \Yii::$app->dadata->cleanAddress($order->address);
                    $order->address = $address->result ?? $address->source;
                    $order->postal_code = $address->postal_code;
                    $order->comment_private = sprintf('Адрес, который ввёл клиент: %s', $address->source);

                    // address quality
                    $order->dadata_address_qc = $address->qc;
                    $order->dadata_address_qc_complete = $address->qc_complete;
                    $order->dadata_address_qc_house = $address->qc_house;
                }
            }
            
            $order->save();
            
            OrderStatusChangeLog::log($order, true);
            
            $totalCostInUsDollars = 0;
            
            foreach ($post['Product'] as $productId => $product) {
                // вытягиваем розничную и опотовую цену
                $productModel = Product::findOne($productId);
                $price = $productModel->price;
                $priceDiscount = $productModel->price_discount;
                $priceDiscountActive = $productModel->price_discount_active;
                $priceRetailFinal = $productModel->price_retail_final;
                $priceWholesaleFinal = $productModel->price_wholesale_final;
                
                foreach ($product as $size => $value) {
                    for ($i = 0; $i < $value['quantity']; $i++) {
                        $orderProduct = OrderProduct::create(
                            $order->id,
                            $productId,
                            null,
                            $priceRetailFinal,
                            $priceWholesaleFinal,
                            1,
                            $value['size'] == 1000 ? null : $value['size'], // если был 1000 (временный размер для товаров без размера (прим. "Сумки")) - то записываем null
                            $price,
                            $priceDiscount,
                            $priceDiscountActive
                        );
                        
                        if ($orderProduct->save()) {
                            $cart = (new PageCart())->removeAll();
                        }
                        
                        $totalCostInUsDollars += ($priceType == PriceType::RETAIL)
                            ? $priceRetailFinal
                            : $priceWholesaleFinal;
                    }
                }
            }
            
            \Yii::$app->getSession()->setFlash('totalCostInUsDollars', $totalCostInUsDollars);
            \Yii::$app->getSession()->setFlash('orderId', $order->id);
            
            if ($canChangeRetailPriceType) {
                Yii::$app->getSession()->setFlash('changedWholesalePriceType', [
                    'body' => 'Мы изменили оптовые цены на розничные в вашем заказе, т. к. вы выбрали меньше семи товаров.',
                ]);
            }
            
            // отправим письмо покупателю, когда в его заказе
            // с оптовыми ценами меньше семи товаров (адрес почты
            // берётся из формы оформления заказа)
            if ($canChangeRetailPriceType && $order->id && $form->email) {
                $this->sendMessageWhenChangedWhoolesalePriceType($order, $form->email);
            }

            // Добавляем событие в хронологию
            Yii::$app->commandBus->handle(new AddToTimelineCommand([
                'category' => 'order',
                'event' => 'create',
                'data' => [
                    'client_name' => $order->name,
                    'order_id' => $order->id,
                    'created_at' => $order->created_at
                ]
            ]));
            
            \Yii::$app->commandBus->handle(new \common\events\OrderCreatedLogCommand([
                'id' => $order->id,
            ]));
            
            if (!empty($orderProduct)) {
                $this->sendNotifyMail($orderProduct->order_id);
                $this->sendEmailStatus($orderProduct->order_id, $orderProduct->order->email);
                
                return $this->redirect(Url::to(['/cart/thank-you']));
            } else {
                \Yii::$app->getSession()->setFlash('alert', [
                    'body' => Yii::t('frontend', 'Заказ не удался!'),
                    'options' => ['class'=>'alert-success']
                ]);
                
                return $this->redirect(Url::to(['/site/index']));
            }
        }
        
        return false;
    }
    
    /**
     * Проверяет, являются ли цены оптовыми в данный момент
     * 
     * @return bool
     */
    private function isWhoolesalePrices()
    {
        return Yii::$app->priceType === PriceType::WHOLESALE;
    }
    
    /**
     * Считает количество товаров в заказе
     * 
     * @return int
     */
    private function getOrderProductsCount()
    {
        $orderProductsCount = 0;
        
        foreach (Yii::$app->request->post('Product') ?? [] as $orderProductData) {
            foreach ($orderProductData as $orderProductInfo) {
                $orderProductsCount += $orderProductInfo['quantity'];
            }
        }
        
        return $orderProductsCount;
    }
    
    /**
     * Проверит можно ли менять тип цен на разничные
     * 
     * @return bool
     */
    private function canChangeRetailPriceType()
    {
        $orderProductsCount = $this->getOrderProductsCount();
        
        return $this->isWhoolesalePrices() && $orderProductsCount < 7;
    }
    
    /**
     * Отправит письмо покупателю, который выбрал меньше семи товаров
     * в заказе с оптовыми ценами
     * 
     * @param Order $order
     * @param string $email
     * 
     * @return void
     * 
     * @throws Swift_TransportException
     */
    private function sendMessageWhenChangedWhoolesalePriceType(Order $order, $email)
    {
        try {
            return Yii::$app->mailer
                ->compose()
                ->setTo($email)
                ->setSubject("Изменение оптовых цен на розничные в заказе #{$order->id}")
                ->setTextBody("Мы изменили оптовые цены на розничные в вашем заказе #{$order->id}, т. к. вы выбрали меньше семи товаров.")
                ->send()
            ;
        } catch (Swift_TransportException $e) {
            Yii::error("Ошибка при отправке почты покупателю (изменение типа цены с оптовой на розничную). Заказ #{$order->id}");
            $order->updateAttributes(['comment_private' => $order->comment_private . '\r\n\Не отправилась почта при изменение типа цены с оптовой на розничную.']);
            return $this->redirect(['cart/thank-you']);
        }
    }
    
    public function sendNotifyMail($orderId)
    {
        $to = env('NOTIFY_EMAIL');
        $title = "Новый заказ #{$orderId}";
        $host = env('BACKEND_HOST_INFO');
        $message = $host . '/order/view?id=' . $orderId;

        try {
            return Yii::$app->mailer
                ->compose()
                ->setTo($to)
                ->setSubject($title)
                ->setTextBody($message)
                ->send()
            ;
        }
        catch (Swift_TransportException $e) {
            Yii::error("Ошибка, при отправке почты (уведомление о новом заказе) менеджеру, после заказа. Заказ #" . $orderId, 'Отправка почты');
            $order = Order::findOne($orderId);
            $order->updateAttributes(['comment_private' => $order->comment_private . ' Не отправилась почта о новом заказе менеджеру.']);
            return $this->redirect(Url::to(['/cart/thank-you']));
        }
    }

    public function sendEmailStatus($orderId, $email)
    {
        if (empty($email)) {
            return false;
        }
        
        $to    = $email;
        $from  = env('ROBOT_EMAIL');
        $title = 'Заказ №' . $orderId. ', статус: Принят';

        try {
            return Yii::$app->mailer
                ->compose(['html' => 'status-is-accepted.php'], ['orderProducts' => OrderProduct::findAll(['order_id' => $orderId])])
                ->setTo($to)
                ->setFrom([$from => env('YANDEX_CONNECT_ADMIN_NAME')])
                ->setSubject($title)
                ->send()
                ;
        }
        catch (Swift_TransportException $e) {
            Yii::error("Ошибка, при отправке почты клиенту, после заказа. Заказ #" . $orderId . " E-mail:" .$email, 'Отправка почты');
            $order = Order::findOne($orderId);
            $order->updateAttributes(['comment_private' => $order->comment_private . ' Не отправилась почта о сделаном заказе клиенту.']);
            return $this->redirect(Url::to(['/cart/thank-you']));
        }
    }
}
