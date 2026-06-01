<?php

namespace common\enums;

use yii2mod\enum\helpers\BaseEnum;

class RecordStatus extends BaseEnum
{
    const PAID = 1;
    const NOT_PAID = 2;
    const REFUND = 3;
    const CANCEL = 4;
    
    public static $messageCategory = 'backend';
    
    public static $list = [
        self::PAID => 'Paid',
        self::NOT_PAID => 'Not paid',
        self::REFUND => 'Refund',
        self::CANCEL => 'Cancel',
    ];
}
