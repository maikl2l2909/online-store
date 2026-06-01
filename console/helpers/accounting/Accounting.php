<?php

namespace console\helpers\accounting;

use yii\db\ActiveRecord;

class Accounting extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%accounting}}';
    }
    
    public function rules()
    {
        return [
            [[
                'order_id',
                'product_id',
                'order_product_id',
                'payment_method',
                'delivery_method',
                'status_record',
                'status_invoice', 
                'price_product',
                'price_invoice_byn',
                'price_invoice_usd',
                'created_at',
                'payed_at',
            ], 'safe'],
        ];
    }
}
