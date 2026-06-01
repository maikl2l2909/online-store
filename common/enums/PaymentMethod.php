<?php

namespace common\enums;

use yii2mod\enum\helpers\BaseEnum;

class PaymentMethod extends BaseEnum
{
    const CASHLESS_PAYMENT = 1;
    const CASH_PAYMENT = 2;
    
    public static $messageCategory = 'backend';
    
    public static $list = [
        self::CASHLESS_PAYMENT => 'Cashless payment',
        self::CASH_PAYMENT => 'Cash payment',
    ];
}
