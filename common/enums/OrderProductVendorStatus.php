<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 27.02.2018
 * Time: 10:38
 */

namespace common\enums;

use yii2mod\enum\helpers\BaseEnum;

class OrderProductVendorStatus extends BaseEnum
{
    const DEFERRED = 1; // отложено
    const ANOTHER_COLOR = 2; // есть в другом цвете
    const NOT_AVAILABLE = 3; // нет в наличии
    const WAITING = 4; // ожидается

    public static $messageCategory = 'backend';

    public static $list = [
        self::DEFERRED => 'Deferred',
        self::ANOTHER_COLOR => 'There is another color',
        self::NOT_AVAILABLE => 'Not available',
        self::WAITING => 'Waiting',
    ];
}