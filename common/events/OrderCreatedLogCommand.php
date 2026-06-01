<?php

namespace common\events;

use yii\base\Object;
use trntv\bus\interfaces\SelfHandlingCommand;
use common\events\EventModel;

class OrderCreatedLogCommand extends Object implements SelfHandlingCommand
{
    /** @var int */
    public $id;
    
    /**
     * В любой части приложения, где нужно зафиксировать создание заказа:
     * 
     * ```php
     * \Yii::$app->commandBus->handle(new \common\events\OrderCreatedLogCommand([
     *     'id' => 1234,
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
        
        $model->element_id = $command->id;
        $model->element_type = ElementType::ORDER;
        $model->event_type = EventType::ORDER_CREATED;
        $model->message = \Yii::t('common', 'Создан заказ');
        
        return $model->save();
    }
}
