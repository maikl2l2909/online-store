<?php

namespace common\models;

use Yii;

use yii\db\ActiveRecord;
use yii\behaviors\SluggableBehavior;

class Attribute extends ActiveRecord
{
    const HEIGHT = 2; // id роста в таблице

    public static function tableName()
    {
        return '{{%attribute}}';
    }
    
    public function behaviors()
    {
        return [
            [
                'class' => SluggableBehavior::class,
                'attribute' => 'name',
                'ensureUnique' => true,
                'immutable' => true,
            ],
        ];
    }
    
    public function rules()
    {
        return [
            [['attribute_type_id', 'name'], 'required'],
            [['attribute_type_id', 'required'], 'integer'],
            [['description'], 'string'],
            [['name'], 'string', 'max' => 255],
            [['slug'], 'string', 'max' => 150],
            [['unit'], 'string', 'max' => 30],
            [['attribute_type_id'], 'exist', 'skipOnError' => true, 'targetClass' => AttributeType::className(), 'targetAttribute' => ['attribute_type_id' => 'id']],
        ];
    }
    
    public function attributeLabels()
    {
        return [
            'id'                => Yii::t('common', 'ID'),
            'attribute_type_id' => Yii::t('common', 'Attribute Type'),
            'name'              => Yii::t('common', 'Attribute Name'),
            'slug'              => Yii::t('common', 'Slug'),
            'unit'              => Yii::t('common', 'Unit'),
            'required'          => Yii::t('common', 'Required'),
            'description'       => Yii::t('common', 'Description'),
        ];
    }
    
    public function getAttributeType()
    {
        return $this->hasOne(AttributeType::className(), ['id' => 'attribute_type_id']);
    }
    
    public function getAttributeOptions()
    {
        return $this->hasMany(AttributeOptions::className(), ['attribute_id' => 'id']);
    }
    
    public function getProductTypeAttributes()
    {
        return $this->hasMany(ProductTypeAttribute::className(), ['attribute_id' => 'id']);
    }
    
    public function getProductType()
    {
        return $this->hasMany(ProductType::className(), ['id' => 'product_type_id'])
                    ->viaTable('{{%product_type_attribute}}', ['attribute_id' => 'id']);
    }
    
    public function getAttributeTypeList()
    {
        $attributeList = AttributeType::find()
            ->select(['name', 'id'])
            ->indexBy('id')
            ->column()
        ;
        
        // Переведём название типов атрибутов. Ключи, после
        // выполнения array_map(), сохраняются.
        $attributeList = array_map(function ($name) {
            return Yii::t('backend', $name);
        }, $attributeList);
        
        return $attributeList;
    }
}
