<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "vendor".
 *
 * @property integer $id
 * @property string $name
 * @property string $email
 * @property string $phone
 * @property string $skype
 * @property string $viber
 * @property integer $contact_method
 * @property integer $return_policy
 * @property boolean $status
 */
class Vendor extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%vendor}}';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['country_id', 'city_id', 'neighbourhood_id', 'contact_method', 'return_policy', 'status'], 'integer'],
            [['name', 'address'], 'string', 'max' => 255],
            [['email', 'phone', 'skype', 'viber'], 'string', 'max' => 50],
            [['lat', 'lon'], 'number'], // @todo перейти на тип POINT, если нужна точность
            [['comment'], 'string'],
            [['renouncement_coefficient'], 'number'],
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
            'email' => Yii::t('common', 'Email'),
            'phone' => Yii::t('common', 'Phone'),
            'skype' => Yii::t('common', 'Skype'),
            'viber' => Yii::t('common', 'Viber'),
            'contact_method' => Yii::t('common', 'Contact Method'),
            'country' => Yii::t('common', 'Country'),
            'city' => Yii::t('common', 'City'),
            'neighbourhood' => Yii::t('common', 'Neighbourhood'),
            'address' => Yii::t('common', 'Address'),
            'lat' => Yii::t('common', 'Latitude'),
            'lon' => Yii::t('common', 'Longitude'),
            'comment' => Yii::t('common', 'Comment'),
            'return_policy' => 'Политика возврата',
            'status' => 'Статус',
        ];
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCountry()
    {
        return $this->hasOne(Country::className(), ['id' => 'country_id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCity()
    {
        return $this->hasOne(City::className(), ['id' => 'city_id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getNeighbourhood()
    {
        return $this->hasOne(Neighbourhood::className(), ['id' => 'neighbourhood_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProducts()
    {
        return $this->hasMany(Product::className(), ['vendor_id' => 'id']);
    }
    
    public static function getAll()
    {
        return self::find()
            ->select(['name', 'id'])
            ->indexBy('id')
            ->column()
        ;
    }
}
