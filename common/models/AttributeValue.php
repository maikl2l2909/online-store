<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "attribute_value".
 *
 * @property integer $id
 * @property integer $product_id
 * @property integer $attribute_id
 * @property string $value
 */
class AttributeValue extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'attribute_value';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['product_id', 'attribute_id'], 'required'],
            [['product_id', 'attribute_id'], 'integer'],
            [['value'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('backend', 'ID'),
            'product_id' => Yii::t('backend', 'Product ID'),
            'attribute_id' => Yii::t('backend', 'Attribute ID'),
            'value' => Yii::t('backend', 'Value'),
        ];
    }
    
    public function getAttributeRelation()
    {
        return $this->hasOne(Attribute::className(), ['id' => 'attribute_id']);
    }

    // используем для получения продуктов по атрибуту - рост
    public function getAttributeOptions()
    {
        return $this->hasMany(AttributeOptions::className(), ['id' => 'value']);
    }
}
