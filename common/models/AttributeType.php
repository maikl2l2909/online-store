<?php

namespace common\models;

use yii\db\ActiveRecord;

class AttributeType extends ActiveRecord
{
    const INPUT        = 'input';
    const TEXTAREA     = 'textarea';
    const CHECKBOX     = 'checkbox';
    const RADIO        = 'radio';
    const SELECT       = 'select';
    const CHECKBOXLIST = 'checkboxlist';
    
    public static function tableName()
    {
        return '{{%attribute_type}}';
    }
    
    /**
     * Возвращает список всех типов атрибутов, которые имеют множественные значения.
     * 
     * @return array
     */
    public static function getMultipleTypes()
    {
        return [
            self::RADIO,
            self::SELECT,
            self::CHECKBOXLIST,
        ];
    }
    
    /**
     * Возвращает список всех типов атрибутов.
     * 
     * @return array
     */
    public static function getAllTypes()
    {
        return self::find()
            ->select(['name', 'id'])
            ->indexBy('id')
            ->column();
    }
}
