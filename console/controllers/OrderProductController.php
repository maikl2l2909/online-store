<?php

namespace console\controllers;

use common\enums\PriceType;
use common\models\Order;
use common\models\OrderStatus;
use Yii;
use yii\console\Controller;
use yii\helpers\Console;
use common\models\OrderProduct;
use common\enums\CourierStatus;

class OrderProductController extends Controller
{
    /*public function actionFillStaffed()
    {
        $start = microtime(true);
        
        $orderProducts = OrderProduct::findAll([
            'courier_status' => CourierStatus::STAFFED, 
        ]);
        
        foreach ($orderProducts as $orderProduct) {
            $orderProduct->updateAttributes([
                'staffed' => true,
            ]);
        }
        
        Console::output('Время заполнения поля {{%order_product}}.staffed: ' . round(microtime(true) - $start, 2) . ' сек');
    }*/
    
    /*public function actionRemovePrices()
    {
        $startTime = microtime(true);
        
        $transaction = Yii::$app->db->beginTransaction();
        
        try {
            $transaction->commit();
            
            $orderProductsWithNotAvailableSize = \common\models\OrderProduct::find()
                ->where(['like', 'size', 'n/a'])
                ->all()
            ;

            foreach ($orderProductsWithNotAvailableSize as $orderProductWithNotAvailableSize) {
                $orderProductWithAvailableSize = \common\models\OrderProduct::find()
                    ->where([
                        'order_id' => $orderProductWithNotAvailableSize->order_id,
                        'product_id' => $orderProductWithNotAvailableSize->product_id,
                    ])
                    ->andWhere(['not like', 'size', 'n/a'])
                    ->all()
                ;

                if (count($orderProductWithAvailableSize) <> 1) {
                    continue;
                }

                $orderProductWithNotAvailableSize->size = $orderProductWithAvailableSize[0]->size;
                $orderProductWithNotAvailableSize->price_retail_final = $orderProductWithAvailableSize[0]->price_retail_final;
                $orderProductWithNotAvailableSize->price_wholesale_final = $orderProductWithAvailableSize[0]->price_wholesale_final;
                $orderProductWithNotAvailableSize->save();
                
                $orderProductWithAvailableSize[0]->status = \common\enums\OrderProductStatus::DELETED;
                $orderProductWithAvailableSize[0]->save();
            }
            
            $endTime = round(microtime(true) - $startTime, 2);
            Console::output("Время переноса цен для товаров заказа: {$endTime} сек");
        } catch (\Throwable $e) {
            $transaction->rollBack();
            
            throw $e;
        }
    }*/

    public function actionChangeCourierStatus()
    {
        $start = microtime(true);

        $orderProducts = OrderProduct::find()->where(['courier_status' => CourierStatus::TAKE_AWAY])->all();

        foreach ($orderProducts  as $orderProduct) {
            $orderProduct->updateAttributes(['courier_status' => CourierStatus::IN_PROCESSING]);
        }

        Console::output('Время замены статусов : ' . round(microtime(true) - $start, 2) . ' сек');
    }
    
    public function actionFillPrices()
    {
        $start = microtime(true);
        
        $sql = <<<SQL
UPDATE `order_product`
SET
    `price` = (
        SELECT `price`
        FROM `product`
        WHERE `order_product`.`product_id` = `product`.`id`
    ), 
    `price_discount` = (
        SELECT `price_discount`
        FROM `product`
        WHERE `order_product`.`product_id` = `product`.`id`
    ),
    `price_discount_active` = (
        SELECT `price_discount_active`
        FROM `product`
        WHERE `order_product`.`product_id` = `product`.`id`
    )
WHERE `price` IS NULL
    AND `price_discount` IS NULL
;
SQL;
        
        $rowsCount = \Yii::$app->db
            ->createCommand($sql)
            ->execute()
        ;
        
        Console::output('Затронуто строк: ' . $rowsCount);
        Console::output('Затрачено времени: ' . round(microtime(true) - $start, 2) . ' сек');
    }
    
    public function actionCheckAccountingReady()
    {
        $orderProducts = OrderProduct::find()
            ->where([
                'courier_status' => CourierStatus::STAFFED,
                'staffed' => false,
            ])
            ->all()
        ;

        foreach ($orderProducts  as $orderProduct) {
            \common\models\Accounting::createRecordFromOrderProductWhenCourierStaffed($orderProduct);
        }
        
        Console::output('Перенесено товаров в учёт: ' . count($orderProducts));
    }

    public function actionFillSafeFinalePrice()
    {
        $start = microtime(true);

        $orders = Order::find()->all();

        foreach ($orders as $order) {
            $orderProducts = $order->getOrderProducts()->all();
            foreach ($orderProducts as $orderProduct) {
                $orderProduct->updateAttributes(['safe_price_retail_final' => $orderProduct->price_retail_final]);
                $orderProduct->updateAttributes(['safe_price_wholesale_final' => $orderProduct->price_wholesale_final]);
            }
        }

        Console::output('Время заполнения поля safe_finale_price: ' . round(microtime(true) - $start, 2) . ' сек');
    }

    public function actionFillSafeFinalePriceWithoutSale()
    {
        $start = microtime(true);

        $orderProducts = OrderProduct::find()->where(['sale' => null])->all();

        foreach ($orderProducts as $orderProduct) {
            $orderProduct->updateAttributes(['safe_price_retail_final' => $orderProduct->price_retail_final]);
            $orderProduct->updateAttributes(['safe_price_wholesale_final' => $orderProduct->price_wholesale_final]);
        }

        Console::output('Время заполнения поля safe_finale_price: ' . round(microtime(true) - $start, 2) . ' сек');
    }
}
