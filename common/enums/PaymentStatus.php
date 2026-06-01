<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 27.04.2018
 * Time: 17:02
 */

namespace common\enums;

use yii2mod\enum\helpers\BaseEnum;

class PaymentStatus extends BaseEnum
{
    const UNPAID = 0;
    const PAID = 1;

    public static $messageCategory = 'backend';

    public static $list = [
        self::UNPAID => 'Unpaid',
        self::PAID => 'Paid',
    ];
}