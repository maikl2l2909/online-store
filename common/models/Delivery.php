<?php

namespace common\models;

use Yii;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "delivery".
 *
 * @property integer $id
 * @property string $name
 * @property integer $country
 *
 * @property Order[] $orders
 */
class Delivery extends \yii\db\ActiveRecord
{
    // BY
    const BY_POSTAL_TRANSFER = 1;  // Простая почтовая пересылка (РБ)
    const BY_EXPRESS_DELIVERY = 2; // Экспресс-доставка (РБ)
    
    // RU
    const RU_POSTAL_TRANSFER = 3;   // Простая почтовая пересылка (РФ)
    const RU_TRANSPORT_COMPANY = 4; // Транспортная компания (РФ)
    const RU_COURIER_DELIVERY = 5;  // Курьерская доставка (РФ)
    
    // KZ
    const KZ_FAST_POSTAL_TRANSFER_EMS = 6;       // Ускоренной почтой EMS
    const KZ_TRANSPORT_COMPANY_DPD = 7;          // Транспортной компанией DPD
    const KZ_TRANSPORT_COMPANY_ZHEL_DOR_EXP = 8; // Транспортной компанией ЖелДорЭкспедиция
    
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'delivery';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['country'], 'integer'],
            [['active'], 'boolean'],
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
            'name' => Yii::t('common', 'Name'),
            'country' => Yii::t('common', 'Country'),
            'active' => Yii::t('common', 'Active'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrders()
    {
        return $this->hasMany(Order::className(), ['delivery_id' => 'id']);
    }

    public static function getDeliveryColumn($countryId = null)
    {
        $query = self::find()
            ->select(['name', 'id'])
            ->where(['active' => true])
            ->indexBy('id')
        ;
        
        if ($countryId) {
            $query->andWhere(['country' => $countryId]);
        }
        
        return $query->column();
    }

    public static function getDeliveryForCountryColumn($countryId)
    {
        return self::getDeliveryColumn($countryId);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\DeliveryQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\DeliveryQuery(get_called_class());
    }
}
