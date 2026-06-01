<?php

namespace console\controllers;

use yii\console\Controller;
use yii\db\Query;
use yii\helpers\{Console, Json};
use common\models\{Order, OrderStatus, Delivery, OrderStatusChangeLog};
use common\events\OrderStatusChangedLogCommand;
use common\jobs\SendSmsJob;

class TrackCodeController extends Controller
{
    /** @var string */
    public $apiKey;
    
    /** @var string */
    public $domain;
    
    /** @var int */
    public $processedTrackCodesCount = 0;
    
    /**
     * @inheritdoc
     */
    public function init()
    {
        $this->apiKey = env('TRACK24_API_KEY');
        $this->domain = env('TRACK24_DOMAIN');
        
        parent::init();
    }
    
    /**
     * @param int $orderStatusId
     * 
     * @return Query
     */
    private function getOrderQuery(int $orderStatusId)
    {
        return (new Query)
            ->from('{{%order}}')
            ->addSelect('[[id]] as [[orderId]]')
            ->addSelect('[[track_code]] as [[trackCode]]')
            ->andWhere(['order_status_id' => $orderStatusId])
            ->andWhere(['delivery_id' => Delivery::RU_POSTAL_TRANSFER])
            ->andWhere(['not', ['track_code' => null]])
            ->andWhere(['regexp', 'track_code', '^[[:digit:]]{14}$'])
        ;
    }
    
    /**
     * @param int $trackCode
     * 
     * @return array
     */
    private function getTrackCodeInfo(int $trackCode)
    {
        $data = file_get_contents("https://api.track24.ru/tracking.json.php"
            . "?apiKey={$this->apiKey}"
            . "&domain={$this->domain}"
            . "&code={$trackCode}"
            . "&selectedService=rupost"
            . "&destinationCountryCode=RU"
            . "&lng=ru");
        
        /**
         * Лимиты для бесплатного API: 10 запросов/сек, 60 запросов/мин,
         * 1000 запросов/сутки, 5000 запросов/месяц
         * 
         * @link https://track24.ru/?page=api#apiDocumentation
         */
        sleep(1);
        
        return Json::decode($data);
    }
    
    /**
     * @param array $trackCodeInfo
     * 
     * @return string|bool
     */
    private function hasTrackCodeError(array $trackCodeInfo)
    {
        if ('error' === $trackCodeInfo['status']) {
            return $trackCodeInfo['message'];
        }
        
        return false;
    }
    
    /**
     * @param array $trackCodeInfo
     * 
     * @return string
     */
    private function getTrackCodeLastStatus(array $trackCodeInfo)
    {
        if (!empty($lastPoint = $trackCodeInfo['data']['lastPoint'])) {
            return $lastPoint['operationAttribute'];
        } elseif (!empty($events = $trackCodeInfo['data']['events'])) {
            $lastEvent = end($events);
            return $lastEvent['operationAttribute'];
        }
        
        return null;
    }
    
    /**
     * @param array $trackCodeInfo
     * 
     * @return int
     */
    private function getTrackCodeLastTime(array $trackCodeInfo)
    {
        if (!empty($lastPoint = $trackCodeInfo['data']['lastPoint'])) {
            $operationDateTime = strtotime($lastPoint['operationDateTime']);
        } elseif (!empty($events = $trackCodeInfo['data']['events'])) {
            $lastEvent = end($events);
            $operationDateTime = strtotime($lastEvent['operationDateTime']);
        }
        
        return $operationDateTime ?: time();
    }
    
    /**
     * @param array $trackCodeInfo
     * 
     * @return string|bool
     */
    private function getTrackCodePostalAddress(array $trackCodeInfo)
    {
        return $trackCodeInfo['data']['destinationPostalAddress'] ?? false;
    }
    
    /**
     * @param array $trackCodeInfo
     * 
     * @return string
     */
    private function getTrackCodeDeliveredAt(array $trackCodeInfo)
    {
        return $trackCodeInfo['data']['trackDeliveredDateTime'] ?? false;
    }
    
    /**
     * @param int $orderId
     * @param int $currentStatus
     * @param int $previousStatus
     */
    private function writeLog($orderId, $currentStatus, $previousStatus)
    {
        ///////
        // 1 //
        ///////
        \Yii::$app->commandBus->handle(
            new OrderStatusChangedLogCommand([
                'id' => $orderId,
                'currentStatus' => $currentStatus,
                'previousStatus' => $previousStatus,
            ])
        );
        
        ///////
        // 2 //
        ///////
        OrderStatusChangeLog::logRaw($orderId, $currentStatus, $previousStatus);
    }
    
    /**
     * @param int $orderStatusId
     * @param int|null $offsetOrderId
     * 
     * @return mixed
     */
    private function checkOrders(int $orderStatusId, int $offsetOrderId = null)
    {
        $orderQuery = $this->getOrderQuery($orderStatusId);
        
        if ($offsetOrderId) {
            $orderQuery->andWhere(['>', '{{%order}}.id', $offsetOrderId]);
        }
        
        $queryBatch = $orderQuery->batch(25);
        $sentedOrdersCount = $orderQuery->count();
        
        Console::output('Всего трек-номеров для обработки: ' . $sentedOrdersCount);
        
        /**
         * @var \yii\db\BatchQueryResult $queryBatch
         * @var array $sentedOrders
         */
        foreach ($queryBatch as $sentedOrders) {
            /** @var array $sentedOrder */
            foreach ($sentedOrders as $sentedOrder) {
                /**
                 * @var int $orderId
                 * @var int $trackCode
                 */
                extract($sentedOrder);
                
                $trackCodeInfo = $this->getTrackCodeInfo($trackCode);
                
                if (false !== $trackCodeErrorMessage = $this->hasTrackCodeError($trackCodeInfo)) {
                    throw new \console\controllers\TrackCodeException($trackCodeErrorMessage);
                }
                
                /** @var string Последний текстовый статус Track24 */
                $trackCodeLastStatus = $this->getTrackCodeLastStatus($trackCodeInfo);
                
                /** @var int Время последнего статуса в UNIX Timestamp */
                $trackCodeLastTime = $this->getTrackCodeLastTime($trackCodeInfo);
                
                // Доставлен клиенту
                if (in_array($trackCodeLastStatus, ['Прибыло в место вручения']) && $orderStatusId === OrderStatus::SENT) {
                    $currentOrderStatusId = OrderStatus::DELIVERED_TO_THE_CLIENT;
                    $currentOrderStatusName = 'Доставлен клиенту';
                    
                    // Создадим задачу на отправку SMS заказу,
                    // который прибыл в место вручения (задача будет создана
                    // один раз)
                    \Yii::$app->queue->push(new SendSmsJob([
                        'orderId' => $orderId,
                        'postalAddress' => $this->getTrackCodePostalAddress($trackCodeInfo),
                        'deliveredAt' => $this->getTrackCodeDeliveredAt($trackCodeInfo),
                    ]));
                    
                // Получен клиентом
                } elseif (in_array($trackCodeLastStatus, ['Вручение адресату', 'Вручение получателю'])) {
                    $currentOrderStatusId = OrderStatus::RECEIVED_BY_THE_CLIENT;
                    $currentOrderStatusName = 'Получен клиентом';
                    
                // Отправлен нам
                } elseif (in_array($trackCodeLastStatus, ['Вручение отправителю'])) {
                    $currentOrderStatusId = OrderStatus::SENTED_TO_US;
                    $currentOrderStatusName = 'Отправлен нам';
                } else {
                    $currentOrderStatusName = $orderStatusId === OrderStatus::SENT ? 'Доставляется' : 'Ожидает вручения';
                    Console::output("orderId={$orderId}, trackCode={$trackCode}: {$currentOrderStatusName}");
                    
                    // to next $sentedOrder
                    continue;
                }
                
                $order = Order::findOne($orderId);
                $this->writeLog($order->id, $currentOrderStatusId, $order->order_status_id);
                $order->updateAttributes(['order_status_id' => $currentOrderStatusId]);
                
                /**
                 * @see https://trello.com/c/elJILrEr
                 * 
                 * @todo Вынести подобную логику хотя бы в beforeSave() класса
                 *       Order и не использовать метод updateAttributes() там,
                 *       где можно без него обойтись
                 */
                if (OrderStatus::RECEIVED_BY_THE_CLIENT === $currentOrderStatusId) {
                    $order->updateAttributes([
                        'payment_date' => $trackCodeLastTime,
                    ]);
                }
                
                $this->processedTrackCodesCount++;
                Console::output("orderId={$orderId}, trackCode={$trackCode}: {$currentOrderStatusName}");
            }
        }
        
        Console::output('Всего изменено статусов: ' . $this->processedTrackCodesCount);
        Console::output('Затрачено времени: ' . round(microtime(true) - $_SERVER['REQUEST_TIME_FLOAT'], 2) . ' сек');
    }
    
    /**
     * @param int|null $offsetOrderId
     * 
     * @return mixed
     */
    public function actionCheckSentedOrders(int $offsetOrderId = null)
    {
        $this->checkOrders(OrderStatus::SENT, $offsetOrderId);
    }
    
    /**
     * @param int|null $offsetOrderId
     * 
     * @return mixed
     */
    public function actionCheckDeliveredOrders(int $offsetOrderId = null)
    {
        $this->checkOrders(OrderStatus::DELIVERED_TO_THE_CLIENT, $offsetOrderId);
    }
}
