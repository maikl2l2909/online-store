<?php

namespace common\events;

use yii\base\Object;
use trntv\bus\interfaces\SelfHandlingCommand;
use common\events\EventModel;

class OrderNoteAddCommand extends Object implements SelfHandlingCommand
{
    /** @var int */
    public $id;
    
    /** @var string */
    public $message;
    
    /**
     * В любой части приложения, где нужно создать примечание заказу:
     * 
     * ```php
     * \Yii::$app->commandBus->handle(new \common\events\OrderNoteAddCommand([
     *     'id' => 1234,
     *     'message' => 'foo bar',
     * ]));
     * ```
     * 
     * @param OrderNoteAddLog $command
     * 
     * @return bool
     */
    public function handle($command)
    {
        $model = new EventModel;
        
        $model->element_id = $command->id;
        $model->element_type = ElementType::ORDER;
        $model->event_type = EventType::ORDER_NOTE_ADD;
        $model->message = $command->message;
        
        return $model->save();
    }
}
