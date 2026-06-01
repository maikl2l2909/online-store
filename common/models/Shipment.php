<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "shipment".
 *
 * @property int $id
 * @property int $transporter_id
 * @property int $created_at
 *
 * @property Transporter $transporter
 */
class Shipment extends \yii\db\ActiveRecord
{
    /** @var int */
    public $transportCompanyId;
    
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'shipment';
    }

    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => false,

            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['transporter_id'], 'required'],
            [['transporter_id', 'created_at'], 'integer'],
            [['transporter_id'], 'exist', 'skipOnError' => true, 'targetClass' => Transporter::class, 'targetAttribute' => ['transporter_id' => 'id']],
            ['transportCompanyId', 'required', 'message' => 'Выберите транспортную компанию'],
            ['transportCompanyId', 'integer'],
        ];
    }
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'transporter_id' => Yii::t('common', 'Transporter'),
            'created_at' => Yii::t('common', 'Created At'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTransporter()
    {
        return $this->hasOne(Transporter::class, ['id' => 'transporter_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrders()
    {
        return $this->hasMany(Order::class, ['shipment_id' => 'id']);
    }
}
