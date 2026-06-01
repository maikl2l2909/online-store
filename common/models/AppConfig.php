<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "app_config".
 *
 * @property int $id
 * @property int $number_last_check Номер последнего товарного чека
 */
class AppConfig extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'app_config';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['number_last_check', 'sms_template_for_delivered_status'], 'required'],
            [['number_last_check'], 'integer'],
            [['sms_template_for_delivered_status'], 'string'],
        ];
    }
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'number_last_check' => Yii::t('common', 'Number Last Check'),
            'sms_template_for_delivered_status' => Yii::t('common', 'SMS template for delivered status'),
        ];
    }
    
    public static function getInstance()
    {
        $config = self::findOne(1);
        
        if (!$config) {
            throw new \common\models\AppConfigException('App config not found.');
        }
        
        return $config;
    }
    
    public function getNumberLastCheck()
    {
        return $this->number_last_check;
    }
    
    /**
     * @param int $orderId
     * @param string $postalAddress
     * @param \DateTime $expiredDate
     * 
     * @return string
     */
    public function getSmsTextForDeliveredStatus($orderId, $postalAddress, \DateTime $expiredDate)
    {
        $args = [
            '{%ORDER_ID%}' => $orderId,
            '{%POSTAL_ADDRESS%}' => $postalAddress,
            '{%EXPIRED_DATE%}' => $expiredDate->format('d.m.Y'),
        ];
        
        return str_replace(
            array_keys($args),
            array_values($args),
            $this->sms_template_for_delivered_status
        );
    }
}
