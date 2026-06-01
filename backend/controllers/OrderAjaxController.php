<?php

namespace backend\controllers;

use backend\models\search\OrderSearch;
use Carbon\Carbon;
use common\enums\CourierStatus;
use common\enums\OrderProductStatus;
use common\enums\PaymentStatus;
use common\enums\Country;
use common\enums\PriceType;
use common\models\Payment;
use common\models\TransportCompany;
use Yii;
use yii\db\AfterSaveEvent;
use yii\db\BaseActiveRecord;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\ContentNegotiator;
use yii\filters\VerbFilter;
use common\models\Order;
use common\models\ExchangeRate;
use common\models\OrderProduct;
use common\models\OrderStatus;
use common\models\OrderStatusChangeLog;

class OrderAjaxController extends Controller
{
    public $allowedAttributes = [
        'order_status_id'      => 'ctype_digit',
        'price_type'           => 'ctype_digit',
        'delivery_id'          => 'ctype_digit',
        'payment_id'           => 'ctype_digit',
        'currency_code'        => 'ctype_alpha',
        'currency_rate'        => 'is_numeric',
        'delivery_cost'        => 'is_numeric',
        'delivery_cost_ru'     => 'is_numeric',
        'delivery_cost_by'     => 'is_numeric',
        'delivery_cost_us'     => 'is_numeric',
        'delivery_cost_total'  => 'is_numeric',
        'track_code'           => 'is_string',
        'transport_company_id' => 'ctype_digit',
        'comment_private'      => 'is_string',
        'name'                 => 'is_string',
        'address'              => 'is_string',
        'email'                => [__CLASS__, 'is_email'],
        'manager_id'           => 'ctype_digit',
        'courier_id'           => 'ctype_digit',
        'payment_date'         => 'ctype_digit',
        'money_available'      => 'ctype_digit',
        'payment_status'       => 'ctype_digit',
        'postal_code'          => 'ctype_digit',
        'sale'                 => 'ctype_digit',
        'order_source_id'      => 'ctype_digit',
    ];
    
    public function is_email($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }
    
    public function behaviors()
    {
        return [
            [
                'class'   => ContentNegotiator::className(),
                'only'    => [
                    'update-attribute',
                    'fetch-currency-rate',
                    'update-quantity',
                    'update-stocked-at',
                    'update-payment-method',
                    'update-courier-status',
                    'update-courier-comment',
                    'count-orders'
                ],
                'formats' => ['application/json' => Response::FORMAT_JSON],
            ],
            
            [
                'class'   => VerbFilter::className(),
                'actions' => [
                    'update-attribute'      => ['post'],
                    'fetch-currency-rate'   => ['post'],
                    'update-quantity'       => ['post'],
                    'update-stocked-at'     => ['post'],
                    'update-payment-method' => ['post'],
                    'update-courier-status' => ['post'],
                    'update-courier-comment' => ['post'],
                    'count-orders'           => ['post'],
                ],
            ],
        ];
    }
    
    private function writeLog($id, $currentStatus, $previousStatus)
    {
        \Yii::$app->commandBus->handle(new \common\events\OrderStatusChangedLogCommand([
            'id' => $id,
            'currentStatus' => $currentStatus,
            'previousStatus' => $previousStatus,
        ]));
    }
    
    public function actionUpdateAttribute()
    {
        $id = Yii::$app->request->post('id');
        $name = Yii::$app->request->post('name');
        $value = Yii::$app->request->post('value');
        
        if (!isset($id, $name, $value)) {
            return [400, 'Не переданы обязательные параметры.'];
        }

        $model = Order::findOne($id);
        
        if (null === $model) {
            return [404, "Заказ под номером #{$id} не найден."];
        }
        
        if (!isset($this->allowedAttributes[$name])) {
            return [400, "Атрибут {$name} нельзя обновить."];
        }
        
        if (!empty($value)) {
            if ($name == 'delivery_cost_ru' || $name == 'delivery_cost_by' || $name == 'delivery_cost_us') {
                $value = (float)str_replace(',', '.', $value);
            }
            if ($name == 'payment_date' || $name == 'money_available') {
                $value = strtotime($value);
            }
            if (!call_user_func_array($this->allowedAttributes[$name], [$value])) {
                return [400, "Значение {$value} не прошло валидацию."];
            }
        }
        
        if ('address' == $name) {
            if (Country::RUSSIA == $model->delivery->country ?? null) {
                /** @todo Лучше не использовать getBalance() */
                if (\Yii::$app->dadata->getBalance() > 0) {
                    $address = \Yii::$app->dadata->cleanAddress($value);
                    
                    $model->updateAttributes([
                        'address' => $value,
                        'postal_code' => $address->postal_code,
                        'dadata_address_qc' => $address->qc,
                        'dadata_address_qc_complete' => $address->qc_complete,
                        'dadata_address_qc_house' => $address->qc_house,
                    ]);
                    
                    return [200, 'OK', 'reload'];
                }
            }
        }
        
        if ($name == 'delivery_cost_ru' || $name == 'delivery_cost_by' || $name == 'delivery_cost_us') {
            $exchangeRateBYN = ExchangeRate::findOne(['code' => 'BYN']);
            $exchangeRateRUB = ExchangeRate::findOne(['code' => 'RUB']);
            $model->updateAttributes(['delivery_cost_total' => ($model->delivery_cost_by / $exchangeRateBYN->value + $model->delivery_cost_ru / $exchangeRateRUB->value + $model->delivery_cost_us)]);
        }
        
        if ($name == 'order_status_id') {
            if ($value == OrderStatus::ARCHIVED) {
                return [200, 'OK', 'archived'];
            }

            if ($value == OrderStatus::SENT) {
                /** @var bool */
                $sentStatusExists = (new \yii\db\Query)
                    ->from('order_status_change_log')
                    ->where([
                        'current_order_status_id' => OrderStatus::SENT,
                        'order_id' => $model->id,
                    ])
                    ->exists()
                ;
                
                if ($sentStatusExists) {
                    return [400, "Статус «Отправлен клиенту» можно выбрать только один раз."];
                }
                
                if (!empty($model->track_code) && !empty($model->transport_company_id) || $model->transport_company_id == TransportCompany::POST_OF_RUSSIA && empty($model->track_code)) {
                    /*log*/$this->writeLog($model->id, $value, $model->order_status_id);
                    /*log*/OrderStatusChangeLog::logRaw($model->id, $value, $model->order_status_id);
                    $model->{$name} = $value;
                    
                    // обновим sent_at
                    if ($model->save()) {
                        $model->updateAttributes([
                            'sent_at' => time(),
                        ]);
                    }
                } else {
                    return [400, 'Проверьте поля Трек-номер и транспортная компания.'];
                }

                // если статус заказа Отправлен клинету - то у всех товаров обновляем статус на "отправлен клиенту
                $orderProducts = $model->getOrderProducts()->all();
                foreach ($orderProducts as $orderProduct) {
                    $orderProduct->updateAttributes([
                        'courier_status' => CourierStatus::SENT_TO_CLIENT,
                    ]);
                }

            } else {
                /*log*/$this->writeLog($model->id, $value, $model->order_status_id);
                /*log*/OrderStatusChangeLog::logRaw($model->id, $value, $model->order_status_id);
                $model->{$name} = $value;
                $model->save();
            }

            if ($value == OrderStatus::EQUIPMENT) {
                if (in_array($model->payment_id, Payment::getTypesPrepayment())) {
                    if ($model->payment_status == PaymentStatus::PAID) {
                        /*log*/$this->writeLog($model->id, OrderStatus::COULD_BE_COLLECTED, $model->order_status_id);
                        /*log*/OrderStatusChangeLog::logRaw($model->id, OrderStatus::COULD_BE_COLLECTED, $model->order_status_id);
                        $model->updateAttributes(['order_status_id' => OrderStatus::COULD_BE_COLLECTED]);
                        return [200, 'OK', 'order_status_change_could_be_collected'];
                    } else {
                        /*log*/$this->writeLog($model->id, $value, $model->order_status_id);
                        /*log*/OrderStatusChangeLog::logRaw($model->id, $value, $model->order_status_id);
                        $model->updateAttributes([$name => $value]);
                    }
                } else {
                    /*log*/$this->writeLog($model->id, OrderStatus::COULD_BE_COLLECTED, $model->order_status_id);
                    /*log*/OrderStatusChangeLog::logRaw($model->id, OrderStatus::COULD_BE_COLLECTED, $model->order_status_id);
                    $model->updateAttributes(['order_status_id' => OrderStatus::COULD_BE_COLLECTED]);
                    return [200, 'OK', 'order_status_change_could_be_collected'];
                }
            }
        } else {
            if ($name == 'payment_status') {
                $model->{$name} = $value;
                $model->save();
            } else {
                $model->updateAttributes([$name => $value]);
            }
        }
        

        if ($name == 'payment_status' && $value == PaymentStatus::PAID) {
            if (in_array($model->payment_id, Payment::getTypesPrepayment())) {
                if ($model->order_status_id == OrderStatus::EQUIPMENT) {
                    /*log*/$this->writeLog($model->id, OrderStatus::COULD_BE_COLLECTED, $model->order_status_id);
                    /*log*/OrderStatusChangeLog::logRaw($model->id, OrderStatus::COULD_BE_COLLECTED, $model->order_status_id);
                    $model->updateAttributes(['order_status_id' => OrderStatus::COULD_BE_COLLECTED]);
                    return [200, 'OK', 'reload'];
                }
            }
        }

        // временно
        // ↑↓ нет ничего более постоянного, чем временное (28.05.2018)
        if ($name == 'order_status_id') {
            return [200, 'OK', 'reload'];
        }

        /**
         * @var $orderProducts OrderProduct[]
         * @var $model Order
         */
        if ($name == 'sale') {
            $orderProducts = $model->getOrderProducts()->all();

            foreach ($orderProducts as $orderProduct) {
                if ($orderProduct->product->brand->id == 89) { // если бренд товара - РАСПРОДАЖА
                    $orderProduct->updateAttributes([
                        'sale' => 0,
                    ]);
                    continue;
                }
                $orderProduct->updateAttributes([
                    'sale' => $model->sale,
                    'price_retail_final' => $orderProduct->safe_price_retail_final * (100 - $model->sale) / 100, // расчёт цены со скидкой
                    'price_wholesale_final' => $orderProduct->safe_price_wholesale_final * (100 - $model->sale) / 100, // расчёт цены со скидкой
                ]);
            }
        }

        return [200, 'OK'];
    }
    
    public function actionFetchCurrencyRate()
    {
        $currencyCode = Yii::$app->request->post('currency_code');
        
        if (!isset($currencyCode)) {
            return [400, 'Не переданы обязательные параметры.'];
        }
        
        $exchangeRate = ExchangeRate::findOne([
            'code' => $currencyCode,
        ]);
        
        if (null === $exchangeRate) {
            return [404, sprintf('Курс под кодом "%s" не найден', $currencyCode)];
        }
        
        return [200, 'OK', $exchangeRate->value];
    }
    
    public function actionUpdateQuantity()
    {
        $id = Yii::$app->request->post('id');
        $quantity = Yii::$app->request->post('quantity');
        
        if (!isset($id, $quantity)) {
            return [400, 'Не переданы обязательные параметры.'];
        }
        
        if (!ctype_digit($id) || !ctype_digit($quantity)) {
            return [400, "Запрос не прошёл валидацию."];
        }
        
        $orderProduct = OrderProduct::findOne($id);
        
        if (null === $orderProduct) {
            return [404, "Товар под номером #{$id} не найден."];
        }

        $newOrderProduct = clone $orderProduct;

        OrderProduct::deleteAll(['AND', 'order_id = ' . $orderProduct->order_id, 'product_id = ' . $orderProduct->product_id]);

        for ($i = 0; $i < $quantity; $i++)  {
            $newOrderProduct->isNewRecord = true;
            $newOrderProduct->id = null;
            $newOrderProduct->save();
        }
        
        return [200, 'OK'];
    }
    
    public function actionUpdateStockedAt()
    {
        $id = Yii::$app->request->post('id');
        $value = Yii::$app->request->post('value');
        
        if (!isset($id, $value)) {
            return [400, 'Не переданы обязательные параметры.'];
        }
        
        if (!ctype_digit($id) || !preg_match('~\d{4}\-\d{2}\-\d{2}~', $value)) {
            return [400, "Запрос не прошёл валидацию."];
        }
        
        $orderProduct = OrderProduct::findOne($id);
        
        if (null === $orderProduct) {
            return [404, "Товар под номером #{$id} не найден."];
        }
        
        $orderProduct->updateAttributes([
            'stocked_at' => strtotime($value),
        ]);
        
        return [200, 'OK'];
    }

    public function actionUpdatePaymentMethod()
    {
        $id = Yii::$app->request->post('id');
        $paymentMethod = Yii::$app->request->post('paymentMethod');

        if (!isset($id, $paymentMethod)) {
            return [400, 'Не переданы обязательные параметры.'];
        }

        if (!ctype_digit($id) || !ctype_digit($paymentMethod)) {
            return [400, "Запрос не прошёл валидацию."];
        }

        $orderProduct = OrderProduct::findOne($id);

        if (null === $orderProduct) {
            return [404, "Товарная позиция под номером #{$id} не найдена."];
        }

        $orderProduct->updateAttributes([
            'payment_method' => $paymentMethod,
        ]);

        return [200, 'OK'];
    }

    // метод для push-уведомлений
    public function actionCountOrders()
    {
        $ordersTotalCount = Order::find()->count();

        if ((\Yii::$app->request->post('count') != null) && \Yii::$app->request->post('count') < $ordersTotalCount) {
            $count = \Yii::$app->request->post('count');
            $notification = true;
        } else {
            $count = $ordersTotalCount;
            $notification = false;
        }

        return [200, 'OK', (int)$count, $notification, $ordersTotalCount];
    }

    public function actionUpdateCourierComment()
    {
        $id = Yii::$app->request->post('id');
        $courierComment = Yii::$app->request->post('courierComment');

        if (!isset($id, $courierComment)) {
            return [400, 'Не переданы обязательные параметры.'];
        }

        if (!ctype_digit($id) || !is_string($courierComment)) {
            return [400, "Запрос не прошёл валидацию."];
        }

        $orderProduct = OrderProduct::findOne($id);

        if (null === $orderProduct) {
            return [404, "Товарная позиция под номером #{$id} не найдена."];
        }

        $orderProduct->updateAttributes([
            'courier_comment' => $courierComment,
        ]);

        return [200, 'OK'];
    }

    public function actionUpdateCourierStatus()
    {
        $id = Yii::$app->request->post('id');
        $courierStatus = Yii::$app->request->post('courierStatus');

        if (!isset($id, $courierStatus)) {
            return [400, 'Не переданы обязательные параметры.'];
        }

        if (!ctype_digit($id) || !ctype_digit($courierStatus)) {
            return [400, "Запрос не прошёл валидацию."];
        }

        $orderProduct = OrderProduct::findOne($id);

        if (null === $orderProduct) {
            return [404, "Товарная позиция под номером #{$id} не найдена."];
        }
        
        $orderProduct->courier_status = $courierStatus;
        
        if ($orderProduct->save()) {
            \common\models\Accounting::createRecordFromOrderProductWhenCourierStaffed($orderProduct);
        }
        
        if ($orderProduct->order->getOrderProducts()->count() == $orderProduct->order->getOrderProducts()->where(['courier_status' => [CourierStatus::RESERVE, CourierStatus::NOT_IN_STOCK], 'status' => OrderProductStatus::ACTIVE])->count()) {
            /*log*/$this->writeLog($orderProduct->order->id, OrderStatus::PROCESSING, $orderProduct->order->order_status_id);
            /*log*/OrderStatusChangeLog::logRaw($orderProduct->order->id, OrderStatus::PROCESSING, $orderProduct->order->order_status_id);
            $orderProduct->order->updateAttributes(['order_status_id' => OrderStatus::PROCESSING]);
            return [200, 'OK', 'reload'];
        }

        // если все статусы товаров Забираем 99%/Снять с резерва/(Отсутствует у поставщика) -> то заказу ставим статус Согласовано с клиентом
        $countProducts = $orderProduct->order->getOrderProducts()->count();

        $subQueryForExistCourierStatusTakeAway =
            $orderProduct->order->getOrderProducts()->where(['courier_status' => CourierStatus::TAKE_AWAY, 'status' => OrderProductStatus::ACTIVE]);

        $countProductsForEquipment =
            $orderProduct->order
                ->getOrderProducts()
                ->where([
                    'courier_status' => [
                        CourierStatus::TAKE_AWAY, CourierStatus::REMOVE_RESERVE, CourierStatus::NOT_IN_STOCK
                    ],
                    'status' => OrderProductStatus::ACTIVE
                ])->andWhere(['exists', $subQueryForExistCourierStatusTakeAway]) // проверка на товар с положительным статусом
                ->count();

        if ($countProducts == $countProductsForEquipment) {
            /*log*/$this->writeLog($orderProduct->order->id, OrderStatus::EQUIPMENT, $orderProduct->order->order_status_id);
            /*log*/OrderStatusChangeLog::logRaw($orderProduct->order->id, OrderStatus::EQUIPMENT, $orderProduct->order->order_status_id);
            $orderProduct->order->updateAttributes(['order_status_id' => OrderStatus::EQUIPMENT]);

            if (in_array($orderProduct->order->payment_id, Payment::getTypesPrepayment())) {  // если тип оплаты Предоплата
                if ($orderProduct->order->payment_status == PaymentStatus::PAID) {             // если статус оплаты заказа Оплачено
                    /*log*/$this->writeLog($orderProduct->order->id, OrderStatus::COULD_BE_COLLECTED, $orderProduct->order->order_status_id);
                    /*log*/OrderStatusChangeLog::logRaw($orderProduct->order->id, OrderStatus::COULD_BE_COLLECTED, $orderProduct->order->order_status_id);
                    $orderProduct->order->updateAttributes(['order_status_id' => OrderStatus::COULD_BE_COLLECTED]); // заказу ставим статус Можно собирать
                    return [200, 'OK', 'reload'];
                } else { // если статус оплаты заказа Не оплачено
                    return [200, 'OK', 'reload'];
                }
            } else { // если тип оплаты Наложенный платёж
                /*log*/$this->writeLog($orderProduct->order->id, OrderStatus::COULD_BE_COLLECTED, $orderProduct->order->order_status_id);
                /*log*/OrderStatusChangeLog::logRaw($orderProduct->order->id, OrderStatus::COULD_BE_COLLECTED, $orderProduct->order->order_status_id);
                $orderProduct->order->updateAttributes(['order_status_id' => OrderStatus::COULD_BE_COLLECTED]); // заказу ставим статус Можно собирать
                return [200, 'OK', 'reload'];
            }
        }

        // если все статусы товаров Забираем 100%/Снять с резерва/(Отсутствует у поставщика) -> то заказу ставим статус Можно собирать
        $countProducts = $orderProduct->order->getOrderProducts()->count();

        $subQueryForExistCourierStatusInProcessing =
            $orderProduct->order->getOrderProducts()->where(['courier_status' => CourierStatus::IN_PROCESSING, 'status' => OrderProductStatus::ACTIVE]);

        $countProductsForCouldBeCollected =
            $orderProduct->order
                ->getOrderProducts()
                ->where([
                    'courier_status' => [
                        CourierStatus::IN_PROCESSING, CourierStatus::REMOVE_RESERVE, CourierStatus::NOT_IN_STOCK
                    ],
                    'status' => OrderProductStatus::ACTIVE
                ])->andWhere(['exists', $subQueryForExistCourierStatusInProcessing])
                ->count();

        if ($countProducts == $countProductsForCouldBeCollected) {
            /*log*/$this->writeLog($orderProduct->order->id, OrderStatus::COULD_BE_COLLECTED, $orderProduct->order->order_status_id);
            /*log*/OrderStatusChangeLog::logRaw($orderProduct->order->id, OrderStatus::COULD_BE_COLLECTED, $orderProduct->order->order_status_id);
            $orderProduct->order->updateAttributes(['order_status_id' => OrderStatus::COULD_BE_COLLECTED]);
            return [200, 'OK', 'reload'];
        }

        if ($orderProduct->order->getOrderProducts()->count() == $orderProduct->order->getOrderProducts()->where(['courier_status' => [CourierStatus::STAFFED], 'status' => OrderProductStatus::ACTIVE])->count()) {
            return [200, 'OK', 'reload'];
        }

        return [200, 'OK'];
    }
}
