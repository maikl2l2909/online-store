<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 18.05.2018
 * Time: 9:56
 */

namespace common\enums;

use yii2mod\enum\helpers\BaseEnum;

class VendorContactMethod extends BaseEnum
{
    const SKYPE = 1;
    const VIBER = 2;

    public static $messageCategory = 'backend';

    public static $list = [
        self::SKYPE => 'Skype',
        self::VIBER => 'Viber',
    ];
}