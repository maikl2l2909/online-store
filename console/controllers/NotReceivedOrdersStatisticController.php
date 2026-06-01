<?php

namespace console\controllers;

class NotReceivedOrdersStatisticController extends \yii\console\Controller
{
    public function actionUpdateCurrentDate()
    {
        \backend\models\NotReceivedOrdersStatistic::insertNextRows();
        \backend\models\NotReceivedOrdersStatistic::updateCurrentDate();
        
        \yii\helpers\Console::output('Затрачено времени: ' . round(microtime(true) - $_SERVER['REQUEST_TIME_FLOAT'], 2) . ' сек');
    }
    
    public function actionUpdatePreviousDates()
    {
        $dates = (new \yii\db\Query)
            ->from('not_received_orders_statistic')
            ->select('date')
            ->orderBy('date DESC')
            ->column()
        ;
        
        foreach ($dates as $date) {
            $sql = <<<SQL
SET
    @startDate = UNIX_TIMESTAMP(DATE_FORMAT(SUBDATE('{$date}', 30), '%Y-%m-%d 00:00:00')),
    @endDate = UNIX_TIMESTAMP(DATE_FORMAT('{$date}', '%Y-%m-%d 23:59:59'))
;

SELECT @dividend := COUNT(DISTINCT `order_id`)
FROM `order_status_change_log`
WHERE `current_order_status_id` IN (13, 14)
    AND (`changed_at` BETWEEN @startDate AND @endDate)
;

SELECT @divider := COUNT(DISTINCT `order_id`)
FROM `order_status_change_log`
WHERE `current_order_status_id` IN (12, 13, 14)
    AND (`changed_at` BETWEEN @startDate AND @endDate)
;

UPDATE `not_received_orders_statistic`
SET `coefficient` = IFNULL(@dividend / @divider, 0)
WHERE `date` = '{$date}';
SQL;
            
            \Yii::$app->db
                ->createCommand($sql)
                ->execute()
            ;
            
            \yii\helpers\Console::output('Коэффициент незабора в пункте выдачи обновлён за ' . $date);
        }
    }
}
