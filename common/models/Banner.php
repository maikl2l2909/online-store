<?php

namespace common\models;

use Yii;
use trntv\filekit\behaviors\UploadBehavior;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "banner".
 *
 * @property integer $id
 * @property string  $title
 * @property string  $link
 * @property string  $locale
 * @property integer  $version
 * @property integer $status
 * @property integer $order
 * @property integer $show
 * @property integer $updated_at
 *
 * @property BannerPhoto[] $bannerPhotos
 */
class Banner extends \yii\db\ActiveRecord
{
    /**
     * @var array
     */
    public $photos;

    const DESKTOP_VERSION = 1;
    const MOBILE_VERSION = 2;

    /**
     * @inheritdoc
     */

    public static function tableName()
    {
        return 'banner';
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class'            => UploadBehavior::className(),
                'attribute'        => 'photos',
                'multiple'         => true,
                'uploadRelation'   => 'bannerPhotos',
                'pathAttribute'    => 'path',
                'baseUrlAttribute' => 'base_url',
                'orderAttribute'   => 'order',
                'typeAttribute'    => 'type',
                'sizeAttribute'    => 'size',
                'nameAttribute'    => 'name',
            ],
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => false
            ]
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['status', 'order', 'show', 'version'], 'required'],
            [['status', 'order', 'show', 'version'], 'integer'],
            [['title', 'link', 'locale'], 'string', 'max' => 255],
            [['photos'], 'safe']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id'     => Yii::t('common', 'ID'),
            'title'  => Yii::t('common', 'Name'),
            'link'   => Yii::t('common', 'Link'),
            'status' => Yii::t('common', 'Status'),
            'order'  => Yii::t('common', 'Order'),
            'show'   => Yii::t('common', 'Show'),
            'updated_at' => Yii::t('common', 'Updated At'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBannerPhotos()
    {
        return $this->hasMany(BannerPhoto::className(), ['banner_id' => 'id'])->orderBy('order');
    }

    /**
     * @inheritdoc
     * @return \common\models\query\BannerQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\BannerQuery(get_called_class());
    }
}
