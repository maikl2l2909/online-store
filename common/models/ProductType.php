<?php

namespace common\models;

use Yii;

use yii\db\ActiveRecord;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\helpers\ArrayHelper;

class ProductType extends ActiveRecord
{
    private $attributesArray;
    
    public static function tableName()
    {
        return '{{%product_type}}';
    }
    
    public function afterSave($insert, $changedAttributes)
    {    
        $this->updateAttributesList();
        $this->updateSizeArray();
        
        parent::afterSave($insert, $changedAttributes);
    }
    
    public function behaviors()
    {
        return [
            BlameableBehavior::class,
            TimestampBehavior::class,
        ];
    }
    
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['created_at', 'updated_at', 'created_by', 'updated_by'], 'integer'],
            [['name'], 'string', 'max' => 255],
            [['attributesArray', 'sizeArray'], 'safe'],
        ];
    }
    
    public function attributeLabels()
    {
        return [
            'id'              => Yii::t('common', 'ID'),
            'name'            => Yii::t('common', 'Product Type Name'),
            'created_at'      => Yii::t('common', 'Created At'),
            'updated_at'      => Yii::t('common', 'Updated At'),
            'created_by'      => Yii::t('common', 'Created By'),
            'updated_by'      => Yii::t('common', 'Updated By'),
            'attributesArray' => Yii::t('common', 'Attributes List'),
            'sizeArray'       => Yii::t('common', 'Size List'),
        ];
    }
    
    public function getProductTypeAttributes()
    {
        return $this->hasMany(ProductTypeAttribute::className(), ['product_type_id' => 'id']);
    }
    
    public function getAttributeRelation()
    {
        return $this->hasMany(Attribute::className(), ['id' => 'attribute_id'])
                    ->viaTable('product_type_attribute', ['product_type_id' => 'id']);
    }
    
    public function getAttributesArray()
    {
        if (null === $this->attributesArray) {
            $this->attributesArray = $this->getAttributeRelation()->select('id')->column();
        }
        
        return $this->attributesArray;
    }
    
    public function setAttributesArray($data)
    {
        $this->attributesArray = (array) $data;
    }
    
    private function updateAttributesList()
    {
        $currentAttributesIds = $this->getAttributeRelation()->select('id')->column();
        $newAttributesIds = $this->getAttributesArray();
        
        foreach (array_filter(array_diff($newAttributesIds, $currentAttributesIds)) as $attributesId) {
            if ($attribute = Attribute::findOne($attributesId)) {
                $this->link('attributeRelation', $attribute);
            }
        }
        
        foreach (array_filter(array_diff($currentAttributesIds, $newAttributesIds)) as $attributesId) {
            if ($attribute = Attribute::findOne($attributesId)) {
                $this->unlink('attributeRelation', $attribute, true);
            }
        }
    }
    
    public function getAttributesList()
    {
        return ArrayHelper::map($this->attributeRelation, 'id', 'name');
    }
    
    public function getAllAttributes()
    {
        return Attribute::find()->select(['name', 'id'])->indexBy('id')->column();
    }

    public function getSizeList()
    {
        return ArrayHelper::map($this->sizeRelation, 'id', 'value');
    }

    public function getAllSizes()
    {
        return Size::find()->select(['value', 'id'])->indexBy('id')->column();
    }

    public function getProductTypeSizes()
    {
        return $this->hasMany(ProductTypeSize::className(), ['product_type_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSizeRelation()
    {
        return $this->hasMany(Size::className(), ['id' => 'size_id'])
            ->viaTable('product_type_size', ['product_type_id' => 'id']);
    }

    private $_sizeArray;

    public function getSizeArray()
    {
        if ($this->_sizeArray === null) {
            $this->_sizeArray = $this->getSizeRelation()->select(['id'])->column();
        }

        return $this->_sizeArray;
    }

    public function setSizeArray($data)
    {
        $this->_sizeArray = (array) $data;
    }

    private function updateSizeArray()
    {
        $currentSizeIds = $this->getSizeRelation()->select('id')->column();
        $newSizeIds = $this->getSizeArray();

        foreach (array_filter(array_diff($newSizeIds, $currentSizeIds)) as $sizeId) {
            if ($size = Size::findOne($sizeId)) {
                $this->link('sizeRelation', $size);
            }
        }

        foreach (array_filter(array_diff($currentSizeIds, $newSizeIds)) as $sizeId) {
            if ($sizeId = Size::findOne($sizeId)) {
                $this->unlink('sizeRelation', $sizeId, true);
            }
        }
    }

    public static function getNotClothesTypes()
    {
        return self::find()->joinWith('productTypeSizes')->where(['size_id' => null])->groupBy('product_type.id')->column();
    }
}
