<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "transport_company".
 *
 * @property integer $id
 * @property string $name
 * @property string $tracking_url
 */
class TransportCompany extends \yii\db\ActiveRecord
{
    const DPD = 1;              // ДПД           
    const SDEK = 2;             // СДЭК
    const POST_OF_BELARUS = 3;  // Белпочта
    const POST_OF_RUSSIA = 4;   // Почта России
    
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'transport_company';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['name', 'tracking_url'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'name' => Yii::t('common', 'Name'),
            'tracking_url' => "URL отслеживания",
        ];
    }
    
    public static function getAll()
    {
        return self::find()
            ->select(['name', 'id'])
            ->indexBy('id')
            ->column()
        ;
    }

    public static function getTransportCompanyColumn()
    {
        $query = self::find()
            ->select(['name', 'id'])
            ->indexBy('id')
        ;

        return $query->column();
    }
}
