<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 17.09.2018
 * Time: 16:32
 */

namespace backend\models;

use backend\interfaces\iTrackCodeSystem;
use common\models\Order;

class TrackCodeSystem
{
    public $trackCodeSystem;

    function __construct(iTrackCodeSystem $trackCodeSystem)
    {
        $this->trackCodeSystem = $trackCodeSystem;
    }

    public function checkingSentOrders()
    {
        $sentOrders = $this->trackCodeSystem::getSentOrders();
        foreach ($sentOrders as $id => $sentOrderStatus) {
            $order = Order::findOne($id);
            $order->updateAttributes(['order_status_id' => $sentOrderStatus]);
        }
    }

    public function checkingDeliveredOrders()
    {
        $deliveredOrders = $this->trackCodeSystem::getDeliveredOrders();
        foreach ($deliveredOrders as $id => $deliveredOrderStatus) {
            $order = Order::findOne($id);
            $order->updateAttributes(['order_status_id' => $deliveredOrderStatus]);
        }
    }
}