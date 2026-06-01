<?php

namespace console\controllers;

use yii\console\Controller;
use yii\helpers\Console;
use common\models\OrderStatus;

class OrderStatusController extends Controller
{
    public function actionRename()
    {
        $start = microtime(true);
        
        $orderStatus = OrderStatus::findOne(OrderStatus::SENT);
        
        $orderStatus->updateAttributes([
            'name' => 'Товар отправлен клиенту',
        ]);
        
        Console::output('Время переименования статусов {{%order_status}}.name: ' . round(microtime(true) - $start, 2) . ' сек');
    }
}
