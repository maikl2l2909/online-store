<?php

namespace common\enums;

use yii2mod\enum\helpers\BaseEnum;

class InvoiceStatus extends BaseEnum
{
    const WITH_DOCUMENT = 1;
    const WITHOUT_DOCUMENT = 2;
    const ABSENCE_DOCUMENT = 3;
    
    public static $messageCategory = 'backend';
    
    public static $list = [
        self::WITH_DOCUMENT => 'With document',
        self::WITHOUT_DOCUMENT => 'Without document',
        self::ABSENCE_DOCUMENT => 'Absence document',
    ];
}
