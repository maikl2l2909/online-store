<?php

namespace common\models;

use yii\db\ActiveRecord;

class ProductTypeAttribute extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%product_type_attribute}}';
    }
    
    public function rules()
    {
        return [
            [['product_type_id', 'attribute_id'], 'required'],
            [['product_type_id', 'attribute_id'], 'integer'],
            [['attribute_id'], 'exist', 'skipOnError' => true, 'targetClass' => Attribute::className(), 'targetAttribute' => ['attribute_id' => 'id']],
            [['product_type_id'], 'exist', 'skipOnError' => true, 'targetClass' => ProductType::className(), 'targetAttribute' => ['product_type_id' => 'id']],
        ];
    }
    
    public function getAttributeRelation()
    {
        return $this->hasOne(Attribute::className(), ['id' => 'attribute_id']);
    }
    
    public function getProductType()
    {
        return $this->hasOne(ProductType::className(), ['id' => 'product_type_id']);
    }
}
