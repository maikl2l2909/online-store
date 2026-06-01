<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "exchange_rates".
 *
 * @property integer $id
 * @property string $code
 * @property string $name
 * @property string $value
 */
class ExchangeRate extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'exchange_rates';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['code', 'name', 'value'], 'required'],
            [['value'], 'number'],
            [['code'], 'string', 'max' => 3],
            [['name'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'code' => Yii::t('common', 'Code Char'),
            'name' => Yii::t('common', 'Currency Name'),
            'value' => Yii::t('common', 'Rate to USD'),
        ];
    }
    
    public static function getCurrencyCodeList()
    {
        return self::find()
            ->select(['code'])
            ->indexBy('code')
            ->column()
        ;
    }
}
