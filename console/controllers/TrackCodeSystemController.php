<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 21.09.2018
 * Time: 9:54
 */

namespace console\controllers;

use yii\console\Controller;
use backend\models\TrackCodeSystem;
use backend\models\BelpostTrackCode;
use yii\helpers\Console;

class TrackCodeSystemController extends Controller
{
    public function actionCheckingSentOrdersBelpost()
    {
        $start = microtime(true);

        set_time_limit(0);
        \Yii::$app->db->createCommand('SET SESSION wait_timeout = 28800;')->execute();
        $trackCodeSystem = new TrackCodeSystem(new BelpostTrackCode());

        $trackCodeSystem->checkingSentOrders();

        Console::output('Время проверки отправленных заказов Белпочты: ' . round(microtime(true) - $start, 2) . ' сек');
    }

    public function actionCheckingDeliveredOrdersBelpost()
    {
        $start = microtime(true);

        set_time_limit(0);
        \Yii::$app->db->createCommand('SET SESSION wait_timeout = 28800;')->execute();
        $trackCodeSystem = new TrackCodeSystem(new BelpostTrackCode());

        $trackCodeSystem->checkingDeliveredOrders();

        Console::output('Время проверки доставленных заказов Белпочты: ' . round(microtime(true) - $start, 2) . ' сек');
    }
}