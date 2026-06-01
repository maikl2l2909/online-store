<?php

namespace common\enums;

use yii2mod\enum\helpers\BaseEnum;

class DeliveryMethod extends BaseEnum
{
    const UNOFFICIAL = 1;
    const OFFICIAL = 2;
    
    public static $messageCategory = 'backend';
    
    public static $list = [
        self::UNOFFICIAL => 'Unofficial',
        self::OFFICIAL => 'Official',
    ];
}
