<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "banner_photo".
 *
 * @property integer $id
 * @property integer $banner_id
 * @property string $path
 * @property string $base_url
 * @property string $type
 * @property integer $size
 * @property string $name
 * @property integer $order
 * @property integer $created_at
 *
 * @property Banner $banner
 */
class BannerPhoto extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'banner_photo';
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class'              => TimestampBehavior::className(),
                'updatedAtAttribute' => false
            ]
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['banner_id', 'path', 'base_url', 'type', 'size', 'name', 'order'], 'required'],
            [['banner_id', 'size', 'order', 'created_at'], 'integer'],
            [['path', 'base_url', 'type', 'name'], 'string', 'max' => 255],
            [['banner_id'], 'exist', 'skipOnError' => true, 'targetClass' => Banner::className(), 'targetAttribute' => ['banner_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id'         => Yii::t('common', 'ID'),
            'banner_id'  => Yii::t('common', 'Banner ID'),
            'path'       => Yii::t('common', 'Path'),
            'base_url'   => Yii::t('common', 'Base Url'),
            'type'       => Yii::t('common', 'Type'),
            'size'       => Yii::t('common', 'Size'),
            'name'       => Yii::t('common', 'Name'),
            'order'      => Yii::t('common', 'Order'),
            'created_at' => Yii::t('common', 'Created At'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBanner()
    {
        return $this->hasOne(Banner::className(), ['id' => 'banner_id']);
    }
}
