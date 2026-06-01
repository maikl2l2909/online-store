<?php

namespace console\helpers\accounting;

use yii\db\ActiveRecord;
use common\enums\CourierStatus;

class OrderProduct extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%order_product}}';
    }
    
    public function rules()
    {
        return [
            [['order_id', 'product_id', 'quantity', 'size', 'courier_status', 'payment_method', 'staffed', 'price_retail_final', 'price_wholesale_final'], 'safe'],
        ];
    }
    
    public static function create($orderId, $productId, $paymentMethod, $priceRetailFinal, $priceWholesaleFinal)
    {
        $orderProduct = new self;
        
        $orderProduct->order_id = $orderId;
        $orderProduct->product_id = $productId;
        $orderProduct->quantity = 1;
        $orderProduct->size = 'n/a';
        $orderProduct->courier_status = CourierStatus::STAFFED;
        $orderProduct->payment_method = $paymentMethod;
        $orderProduct->staffed = true;
        $orderProduct->price_retail_final = $priceRetailFinal;
        $orderProduct->price_wholesale_final = $priceWholesaleFinal;
        
        if (!$orderProduct->save()) {
            throw new \RuntimeException(
                sprintf('Ошибка при сохранении в БД order_product с характеристиками '
                    . 'order_id = %d, product_id = %d', $orderId, $productId)
            );
        }
        
        return $orderProduct->id;
    }
}
