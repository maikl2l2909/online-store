<?php

namespace backend\models;

class OrderBarcodeTracking extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%order}}';
    }
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'delivery_id', 'payment_id', 'transport_company_id', 'track_code_edit_at'], 'integer'],
            [['delivery_cost_ru', 'delivery_cost_by', 'delivery_cost_us'], 'number'],
            [['name', 'address', 'track_code'], 'string'],
            [['send_track_code_by_sms'], 'boolean'],
        ];
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrderProducts()
    {
        return $this->hasMany(\common\models\OrderProduct::class, ['order_id' => 'id']);
    }
}
