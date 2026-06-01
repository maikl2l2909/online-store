<?php

namespace common\events;

use yii\base\Object;
use trntv\bus\interfaces\SelfHandlingCommand;
use common\events\EventModel;
use common\models\OrderStatus;

class OrderStatusChangedLogCommand extends Object implements SelfHandlingCommand
{
    /** @var int */
    public $id;
    
    /** @vat int */
    public $previousStatus;
    
    /** @var int */
    public $currentStatus;
    
    /**
     * В любой части приложения, где нужно зафиксировать изменения статуса заказа:
     * 
     * ```php
     * \Yii::$app->commandBus->handle(new \common\events\OrderStatusChangedLogCommand([
     *     'id' => 1234,
     *     'previousStatus' => \common\enums\OrderStatus::ADOPTED,
     *     'currentStatus' => \common\enums\OrderStatus::PROCESSING,
     * ]));
     * ```
     * 
     * @param OrderCreatedCommand $command
     * 
     * @return bool
     */
    public function handle($command)
    {
        $model = new EventModel;
        
        $previousStatusName = OrderStatus::getLabel($this->previousStatus);
        $currentStatusName = OrderStatus::getLabel($this->currentStatus);
        
        $message = \Yii::t('common', 'Изменён статус: {previousStatus}→{currentStatus}', [
            'previousStatus' => $previousStatusName,
            'currentStatus' => $currentStatusName,
        ]);
        
        $model->element_id = $command->id;
        $model->element_type = ElementType::ORDER;
        $model->event_type = EventType::ORDER_STATUS_CHANGED;
        $model->message = $message;
        $model->details = [
            'currentStatus' => $command->currentStatus,
            'previousStatus' => $command->previousStatus,
        ];
        
        return $model->save();
    }
}
