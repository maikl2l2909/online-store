<?php

namespace console\controllers;

use common\models\Order;
use common\models\OrderStatus;
use yii\console\Controller;
use yii\helpers\Console;

class OrderController extends Controller
{
    public function actionUpdateDataFromCsvFile()
    {
        $start = microtime(true);
        
        $transaction = \Yii::$app->db->beginTransaction();
        
        try {
            $filename = __DIR__ . '/../../excel_orders.csv';
            $csv = \console\helpers\CsvParser::parseWithHeaders($filename);
            
            foreach ($csv as $row) {
                $order = \console\helpers\order\Order::findOne($row['id']);
                $order->load($row, '');
                $order->save();
            }
            
            $transaction->commit();
        } catch (\Throwable $e) {
            $transaction->rollBack();
            
            throw $e;
        }
        
        Console::output('Время парсинга CSV-файла и добавление данных в {{%order}}: ' . round(microtime(true) - $start, 2) . ' сек');
    }

    public function actionChangeStatus()
    {
        $start = microtime(true);

        $orders = Order::find()->where(['order_status_id' => OrderStatus::EQUIPMENT])->all();

        foreach ($orders as $order) {
            $order->updateAttributes(['order_status_id' => OrderStatus::COULD_BE_COLLECTED]);
        }

        $orders = Order::find()->where(['order_status_id' => OrderStatus::READY])->all();

        foreach ($orders as $order) {
            $order->updateAttributes(['order_status_id' => OrderStatus::EQUIPMENT]);
        }


        Console::output('Время замены статусов : ' . round(microtime(true) - $start, 2) . ' сек');
    }
    
    public function actionNormalizeAddresses()
    {
        $query = (new \yii\db\Query)
            ->from('{{%order}}')
            ->addSelect(['[[id]] as [[orderId]]', '[[address]]'])
            ->andWhere(['not', ['address' => null]])
            ->andWhere(['not', ['order_status_id' => \common\models\OrderStatus::ARCHIVED]])
            ->andWhere(['delivery_id' => [
                \common\models\Delivery::RU_POSTAL_TRANSFER,
                \common\models\Delivery::RU_TRANSPORT_COMPANY,
                \common\models\Delivery::RU_COURIER_DELIVERY,
            ]])
            ->andWhere(['>', 'created_at', (new \DateTime('2018-05-01'))->format('U')])
        ;
        
        \yii\helpers\Console::output('Всего адресов для нормализации: ' . $query->count());
        
        foreach ($query->all() as $item) {
            $address = \Yii::$app->dadata->cleanAddress($item['address']);
            
            $order = \common\models\Order::findOne($item['orderId']);
            
            $order->updateAttributes([
                'address' => $address->result,
                'postal_code' => $address->postal_code,
                'address_normalized' => $address->qc_complete == 0,
            ]);
            
            $message = $item['address'] . ' -> ' . $address->result;
            
            if ($address->postal_code) {
                $message .= '; Индекс: ' . $address->postal_code;
                $message .= '; Пригоден для почтовой рассылки: ' . ($address->qc_complete == 0 ? 'да' : 'нет');
            }
            
            \yii\helpers\Console::output($message);
        }
    }
}
