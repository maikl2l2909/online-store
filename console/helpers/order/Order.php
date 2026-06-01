<?php

namespace console\helpers\order;

use yii\db\ActiveRecord;

class Order extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%order}}';
    }
    
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            $this->sent_at = ($this->sent_at) ? strtotime($this->sent_at) : null;
            $this->payment_date = ($this->payment_date) ? strtotime($this->payment_date) : null;
            $this->money_available = ($this->money_available) ? strtotime($this->money_available) : null;
            
            return true;
        }
        
        return false;
    }
    
    public function rules()
    {
        return [
            [['id', 'sent_at', 'delivery_cost_ru', 'delivery_cost_by', 'payment_date', 'money_available'], 'safe'],
        ];
    }
}
