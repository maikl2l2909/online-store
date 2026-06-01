<?php

namespace common\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "archived_order".
 *
 * @property int $id
 * @property int $order_id
 * @property int $order_archive_reason_id
 * @property int $created_at
 * @property int $created_by
 *
 * @property OrderArchiveReason $orderArchiveReason
 * @property Order $order
 */
class ArchivedOrder extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'archived_order';
    }

    public function behaviors()
    {
        return [
            [
                'class' => BlameableBehavior::class,
                'updatedByAttribute' => false,
            ],
            'timestamp'  => [
                'class' => TimestampBehavior::class,
                'updatedAtAttribute' => false,
            ],

        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['order_id', 'order_archive_reason_id', 'created_at', 'created_by'], 'integer'],
            [['order_archive_reason_id'], 'exist', 'skipOnError' => true, 'targetClass' => OrderArchiveReason::className(), 'targetAttribute' => ['order_archive_reason_id' => 'id']],
            [['order_id'], 'exist', 'skipOnError' => true, 'targetClass' => Order::className(), 'targetAttribute' => ['order_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'order_id' => 'Order ID',
            'order_archive_reason_id' => 'Order Archive Reason ID',
            'created_at' => 'Created At',
            'created_by' => 'Created By',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrderArchiveReason()
    {
        return $this->hasOne(OrderArchiveReason::className(), ['id' => 'order_archive_reason_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrder()
    {
        return $this->hasOne(Order::className(), ['id' => 'order_id']);
    }
}
