<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 18.05.2018
 * Time: 9:56
 */

namespace common\enums;

use yii2mod\enum\helpers\BaseEnum;

class ReturnPolicy extends BaseEnum
{
    const DO_NOT_ACCEPT = 1;
    const ACCEPT_WITH_EXCHANGE = 2;
    const ACCEPT_ACTUAL_MODELS = 3;
    const ALWAYS_ACCEPT = 4;

    public static $messageCategory = 'backend';

    public static $list = [
        self::DO_NOT_ACCEPT => 'Не принимают вовсе',
        self::ACCEPT_WITH_EXCHANGE => 'Принимают, с обменом на ту же модель другого размера',
        self::ACCEPT_ACTUAL_MODELS => 'Принимают только актуальные модели',
        self::ALWAYS_ACCEPT => 'Принимают всегда',
    ];
}