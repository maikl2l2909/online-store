<?php

namespace console\controllers;

class OrderStatusChangeLogController extends \yii\console\Controller
{
    public function actionRewriteBeginStatus()
    {
        $start = microtime(true);
        
        ///////
        // 1 //
        ///////
        \Yii::$app->db
            ->createCommand()
            ->delete('order_status_change_log', [
                'current_order_status_id' => 1,
                'previous_order_status_id' => null,
            ])
            ->execute()
        ;
        
        ///////
        // 2 //
        ///////
        $orders = (new \yii\db\Query)
            ->from('{{%order}}')
            ->addSelect([
                'order_id' => '{{%order}}.id',
                'current_order_status_id' => '(SELECT 1)',
                'changed_at' => '{{%order}}.created_at',
            ])
            ->all()
        ;
        
        \Yii::$app->db->transaction(function ($db) use ($orders) {
            $db
                ->createCommand()
                ->batchInsert(
                    'order_status_change_log',
                    ['order_id', 'current_order_status_id', 'changed_at'],
                    $orders
                )
                ->execute()
            ;
        });
        
        ///////
        // 3 //
        ///////
        $sentOrders = (new \yii\db\Query)
            ->from('{{%order}}')
            ->addSelect([
                'order_id' => '{{%order}}.id',
                'current_order_status_id' => '(SELECT 5)',
                'previous_order_status_id' => '(SELECT 1)',
                'changed_at' => '{{%order}}.sent_at',
            ])
            ->where(new \yii\db\Expression('[[sent_at]] IS NOT NULL'))
            ->indexBy('order_id')
            ->all()
        ;
        
        $sentOrdersInLog = (new \yii\db\Query)
            ->from('{{%order_status_change_log}}')
            ->select('id')
            ->where(['current_order_status_id' => 5])
            ->indexBy('id')
            ->all()
        ;
        
        foreach ($sentOrdersInLog as $id => $data) {
            unset($sentOrders[$id]);
        }
        
        \Yii::$app->db->transaction(function ($db) use ($sentOrders) {
            $db
                ->createCommand()
                ->batchInsert(
                    'order_status_change_log',
                    ['order_id', 'current_order_status_id', 'previous_order_status_id', 'changed_at'],
                    $sentOrders
                )
                ->execute()
            ;
        });
        
        \yii\helpers\Console::output(
            round(microtime(true) - $start, 2) . ' сек'
        );
    }
}
