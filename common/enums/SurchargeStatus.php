<?php

namespace common\enums;

use Yii;
use yii2mod\enum\helpers\BaseEnum;

class SurchargeStatus extends BaseEnum
{
    const INACTIVE = 0;
    const ABSOLUTE = 1;
    const RELATIVE = 2;

    public static $messageCategory = 'common';
    /**
     * Получает список всех наценок
     * 
     * @return array
     */
    public static function getAll()
    {
        return [
            self::INACTIVE => Yii::t('common', 'Surcharge Inactive'),
            self::ABSOLUTE => Yii::t('common', 'Surcharge Absolute'),
            self::RELATIVE => Yii::t('common', 'Surcharge Relative'),
        ];
    }

    public static $list = [
        self::INACTIVE => 'Surcharge Inactive',
        self::ABSOLUTE =>'Surcharge Absolute',
        self::RELATIVE => 'Surcharge Relative',
    ];
}
