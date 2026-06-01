<?php

namespace common\models;

use Yii;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "payment".
 *
 * @property integer $id
 * @property integer $type
 * @property string $name
 *
 * @property Order[] $orders
 */
class Payment extends \yii\db\ActiveRecord
{
    // BY
    const BY_IMPOSED_PAYMENT = 1;             // Наложенный платёж
    const BY_ADVANCE_PAYMENT_ONLINE_CARD = 2; // Предоплата (картой онлайн)
    const BY_ADVANCE_PAYMENT_ERIP = 3;        // Предоплата (ЕРИП)
    
    // RU
    const RU_IMPOSED_PAYMENT = 4;             // Наложенный платёж
    const RU_ADVANCE_PAYMENT_ONLINE_CARD = 5; // Предоплата (картой онлайн)
    const RU_BANK_TRANSFER = 6;               // Банковский перевод
    const RU_POSTAL_TRANSFER = 7;             // Почтовый перевод
    
    // KZ
    const KZ_ADVANCE_PAYMENT_ONLINE_CARD = 8; // Предоплата (картой онлайн)
    
    const TYPE_PREPAYMENT = 1; // тип предоплата
    const TYPE_IMPOSED = 2; // тип наложенный
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'payment';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['country', 'type'], 'integer'],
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
            'type' => Yii::t('common', 'Payment type'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrders()
    {
        return $this->hasMany(Order::className(), ['payment_id' => 'id']);
    }

    public static function getPaymentColumn($countryId = null)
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


    public static function getPaymentsForCountryColumn($countryId)
    {
        return self::getPaymentColumn($countryId);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\PaymentQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\PaymentQuery(get_called_class());
    }

    /**
     * @return array
     */
    public static function getTypesPrepayment()
    {
        $query = self::find()
            ->select(['id'])
            ->where(['active' => true, 'type' => self::TYPE_PREPAYMENT])
        ;

        return $query->column();
    }

    /**
     * @return array
     */
    public static function getPaymentTypes()
    {
        $paymentTypes = [
            self::TYPE_PREPAYMENT => 'предоплата',
            self::TYPE_IMPOSED => 'оплата по факту',
        ];

        return $paymentTypes;
    }
}
