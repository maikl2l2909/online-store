<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "print_condition".
 *
 * @property int $id
 * @property int $shipment_id
 * @property int $order_id
 * @property boolean $print_status
 *
 * @property Order $order
 * @property Shipment $shipment
 */
class PrintCondition extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'print_condition';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['shipment_id', 'order_id'], 'integer'],
            [['print_status'], 'boolean'],
            [['order_id'], 'exist', 'skipOnError' => true, 'targetClass' => Order::class, 'targetAttribute' => ['order_id' => 'id']],
            [['shipment_id'], 'exist', 'skipOnError' => true, 'targetClass' => Shipment::class, 'targetAttribute' => ['shipment_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'shipment_id' => Yii::t('common', 'Shipment ID'),
            'order_id' => Yii::t('common', 'Order ID'),
            'print_status' => Yii::t('common', 'Print Status'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrder()
    {
        return $this->hasOne(Order::class, ['id' => 'order_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getShipment()
    {
        return $this->hasOne(Shipment::class, ['id' => 'shipment_id']);
    }
}
