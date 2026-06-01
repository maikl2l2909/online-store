<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "mailing_list".
 *
 * @property int $id
 * @property int $created_at
 * @property string $email
 * @property string $token
 * @property boolean $confirmed_subscribe
 */
class MailingList extends \yii\db\ActiveRecord
{
    const TOKEN_LENGTH = 40;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'mailing_list';
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'updatedAtAttribute' => false
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['email'], 'string', 'max' => 255],
            [['created_at'], 'integer'],
            [['confirmed_subscribe'], 'boolean'],
            [['token'], 'string', 'max' => self::TOKEN_LENGTH]
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'email' => Yii::t('common', 'Email'),
            'created_at' => Yii::t('common', 'Created At'),
        ];
    }
}
