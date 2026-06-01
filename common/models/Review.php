<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "review".
 *
 * @property integer $id
 * @property integer $product_id
 * @property integer $user_id
 * @property string $review
 * @property string $reviewer_name
 * @property string $city_name
 * @property boolean $status
 * @property integer $rating
 * @property integer $created_at
 *
 * @property User $user
 * @property Product $product
 */
class Review extends \yii\db\ActiveRecord
{
    public $reCaptcha;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'review';
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::className(),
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
            [['product_id', 'user_id', 'review'], 'required'],
            [['product_id', 'user_id', 'rating'], 'integer'],
            [['status'], 'boolean'],
            [['review', 'reviewer_name', 'city_name'], 'string'],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::className(), 'targetAttribute' => ['product_id' => 'id']],
            [['reCaptcha'], \himiklab\yii2\recaptcha\ReCaptchaValidator::class, 'uncheckedMessage' => 'Докажите, что вы не робот.'],
            
            /** @see https://trello.com/c/b1A1NUDr */
            //[['phone', 'ip'], 'required'],
            [['phone'], 'string', 'min' => 5, 'max' => 20],
            [['ip'], 'string'/*varbinary(16)*/, 'min' => 4, 'max' => 16], // IPv6 support
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'product_id' => Yii::t('common', 'Product ID'),
            'user_id' => Yii::t('common', 'User ID'),
            'review' => Yii::t('common', 'Review'),
            'status' => Yii::t('common', 'Status'),
            'rating' => Yii::t('common', 'Rating'),
            'created_at' => Yii::t('common', 'Created At'),
            'phone' => Yii::t('common', 'Phone'),
            'reviewer_name' => Yii::t('common', 'Reviewer name'),
            'city_name' => Yii::t('common', 'City name'),
            'reCaptcha' => Yii::t('frontend', 'Verification Code'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProduct()
    {
        return $this->hasOne(Product::className(), ['id' => 'product_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\ReviewQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\ReviewQuery(get_called_class());
    }
}
