<?php

namespace frontend\models;

use Yii;
use yii\base\Model;

/**
 * OrderForm is the model behind the contact form.
 */
class OrderForm extends Model
{
    // Order
    public $name;
    public $phone;
    public $address;
    public $email;
    public $comment;
    public $deliveryId;
    public $paymentId;
    public $size;

    // OrderProducts
    public $variants;
    public $price;
    public $quantity;

    public $mailingStatus;

    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [['phone'], \common\validators\PhoneRequiredValidator::class],
            [['name'], 'required'],
            [['name', 'phone', 'address', 'email', 'variants', 'size'], 'string'],
            [['deliveryId', 'paymentId', 'quantity', 'mailingStatus'], 'integer'],
            [['price'], 'double'],
            [['email'], 'email'],
        ];
    }
    
    public function attributeLabels()
    {
        return [
            'name' => Yii::t('frontend', 'Name'),
            'phone' => Yii::t('common', 'Phone'),
            'address' => Yii::t('common', 'Address'),
            'email' => Yii::t('common', 'Email'),
        ];
    }
}
