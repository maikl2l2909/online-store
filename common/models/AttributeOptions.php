<?php

namespace common\models;

use Yii;

use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;

class AttributeOptions extends ActiveRecord
{
    public $values;  // для MultipleInput в форме

    public static function tableName()
    {
        return '{{%attribute_options}}';
    }
    
    public function rules()
    {
        return [
            [['attribute_id', 'values'], 'required'],
            [['attribute_id'], 'integer'],
            [['value'], 'string', 'max' => 255],
            [['attribute_id'], 'exist', 'skipOnError' => true, 'targetClass' => Attribute::className(), 'targetAttribute' => ['attribute_id' => 'id']],
        ];
    }
    
    public function attributeLabels()
    {
        return [
            'id'           => Yii::t('common', 'ID'),
            'attribute_id' => Yii::t('common', 'Attribute Name'),
            'value'        => Yii::t('common', 'Value'),
        ];
    }
    
    public function getAttributeRelation()
    {
        return $this->hasOne(Attribute::className(), ['id' => 'attribute_id']);
    }
    
    public function getAttributeList()
    {
        $attributeAllTypes = AttributeType::getAllTypes();
        $attributeMultipleTypes = AttributeType::getMultipleTypes();
        
        /**
         * Извлечение айдишников типов атрибутов, которые имеют множественные
         * значения. В дальнейшем по ним выбираются атрибуты по attribute.attribute_type_id и
         * отображаются в выпадающем списке "Название атрибута" при добавлении "Опции
         * атрибута". Если не добавлены атрибуты с множественными значениями, то
         * вернётся пустой массив. 
         * 
         * @return array
         */
        $attributeIds = array_keys(
            array_intersect(
                $attributeAllTypes,
                $attributeMultipleTypes
            )
        );
        
        $attributes = Attribute::findAll(['attribute_type_id' => $attributeIds]);
        
        return ArrayHelper::map($attributes, 'id', function (Attribute $attribute) {
            return empty($attribute->unit) ? $attribute->name : $attribute->name.' ('.$attribute->unit.')';
        });
    }
}
