<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "shipment_report".
 *
 * @property int $id
 * @property int $shipment_id
 * @property string $data
 *
 * @property Shipment $shipment
 */
class ShipmentReport extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'shipment_report';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['shipment_id'], 'integer'],
            [['data'], 'string'],
            [['shipment_id'], 'exist', 'skipOnError' => true, 'targetClass' => Shipment::class, 'targetAttribute' => ['shipment_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'shipment_id' => Yii::t('common', 'Shipment ID'),
            'data' => Yii::t('common', 'Data'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getShipment()
    {
        return $this->hasOne(Shipment::class, ['id' => 'shipment_id']);
    }
}
