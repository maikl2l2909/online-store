<?php

namespace common\commands;

use yii\base\Object;
use trntv\bus\interfaces\SelfHandlingCommand;
use common\models\OrderStatusChangeLog;

class OrderStatusChangeLogCommand extends Object implements SelfHandlingCommand
{
    /** @var int */
    public $order_id;
    
    /** @var int */
    public $current_order_status_id;
    
    /** @var int */
    public $previous_order_status_id;
    
    /**
     * @param OrderStatusChangeLogCommand $command
     * 
     * @return bool
     */
    public function handle($command)
    {
        return OrderStatusChangeLog::create(
            $command->order_id,
            $command->current_order_status_id,
            $command->previous_order_status_id
        );
    }
}
