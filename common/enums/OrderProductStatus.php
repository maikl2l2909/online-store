<?php

namespace common\enums;

use yii2mod\enum\helpers\BaseEnum;

class OrderProductStatus extends BaseEnum
{
    const ACTIVE = 1;
    const CANCELED = 2;
    const DELETED = 3;
    
    public static $messageCategory = 'backend';
    
    public static $list = [
        self::ACTIVE => 'In order',
        self::CANCELED => 'Canceled',
        self::DELETED => 'Removed from order',
    ];
}
