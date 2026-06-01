<?php

namespace frontend\models;

use Yii;
use yii\base\Model;

/**
 * SPOrganizationForm is the model behind the contact form.
 */
class SPOrganizationForm extends Model
{
    public $fio;
    public $city;
    public $phone;
    public $email;
    public $job;
    public $ordersCount;

    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [['fio', 'city', 'phone', 'email', 'job', 'ordersCount'], 'required'],
            [['fio', 'city', 'phone', 'email'], 'filter', 'filter' => 'strip_tags'],
            [['email'], 'email'],
            [['fio', 'city', 'phone'], 'string'],
            [['ordersCount'], 'integer'],
            [['job'], 'safe'],

        ];
    }

    /**
     * @return array customized attribute labels
     */
    public function attributeLabels()
    {
        return [
            'fio' => Yii::t('frontend', 'Full Name'),
            'city' => Yii::t('frontend', 'City'),
            'phone' => Yii::t('frontend', 'Phone'),
            'email' => Yii::t('frontend', 'Email'),
            'job' => Yii::t('frontend', 'Job'),
            'ordersCount' => Yii::t('frontend', 'Orders Count'),
        ];
    }

    public function sendEmail()
    {
        if ($this->validate()) {
            return Yii::$app->mailer->compose(['html' => 'SPOForm.php'], [
                'form' => $this
            ])
                ->setTo(env('SPO_FORM_EMAIL'))
                ->setFrom($this->email)
                ->setSubject('Организаторам СП')
                ->send();
        } else {
            return false;
        }
    }
}
