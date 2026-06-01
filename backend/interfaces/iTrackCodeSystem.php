<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 17.09.2018
 * Time: 16:30
 */

namespace backend\interfaces;


interface iTrackCodeSystem
{
    public static function getSentOrders();
    public static function getDeliveredOrders();
}