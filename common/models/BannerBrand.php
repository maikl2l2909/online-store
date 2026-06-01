<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "banner_brand".
 *
 * @property integer $id
 * @property string $brandJson
 * @property boolean $status
 */
class BannerBrand extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'banner_brand';
    }

    public function beforeSave($insert)
    {
        $post = Yii::$app->request->post()['BannerBrand'];
        $this->brandJson = json_encode($post);

        return parent::beforeSave($insert);
    }

    public function afterFind()
    {
        $this->brandJson = json_decode($this->brandJson);
        parent::afterFind();
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['status'], 'required'],
            [['status'], 'boolean'],
            [['brandJson'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id'        => Yii::t('common', 'ID'),
            'brandJson' => Yii::t('common', 'Brand Json'),
            'status'    => Yii::t('common', 'Status'),
        ];
    }

    /**
     * @inheritdoc
     * @return \common\models\query\BannerBrandQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\BannerBrandQuery(get_called_class());
    }
}
