<?php

namespace common\jobs;

class SendSmsJob extends \yii\base\BaseObject implements \yii\queue\JobInterface
{
    public
        $orderId,
        $postalAddress,
        $deliveredAt
    ;
    
    public function execute($queue)
    {
        if (
            !$this->orderId
            || !$this->postalAddress
            || !$this->deliveredAt
        ) {
            return false;
        }
        
        $order = \common\models\Order::findOne($this->orderId);
        $appConfig = \common\models\AppConfig::getInstance();
        
        $phoneNumber = preg_replace('~[^0-9]~', null, $order->phone);
        $deliveredAt = \DateTime::createFromFormat('d.m.Y H:i:s', $this->deliveredAt);
        $smsText = $appConfig->getSmsTextForDeliveredStatus($this->orderId, $this->postalAddress, $deliveredAt);
        
        // composer require giggsey/libphonenumber-for-php
        
//        $phoneNumber = "+375292836158";
//        $phoneUtil = \libphonenumber\PhoneNumberUtil::getInstance();
//
//        $v = $phoneUtil->parse($phoneNumber, \libphonenumber\RegionCode::RU);
//
//        d(
//            $phoneUtil->isValidNumber($v),
//            $phoneUtil->format($v, \libphonenumber\PhoneNumberFormat::E164)
//        );
        
        \Yii::$app->sms->sendMessage($phoneNumber, $smsText);
    }
}
