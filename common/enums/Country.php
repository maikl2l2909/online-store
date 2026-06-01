<?php

namespace common\enums;

use Yii;

class Country
{
    const BELARUS    = 1;
    const RUSSIA     = 2;
    const UKRAINE    = 3;
    const KAZAKHSTAN = 4;
    
    public static function getAll()
    {
        return [
            self::BELARUS    => Yii::t('common', 'Belarus'),
            self::RUSSIA     => Yii::t('common', 'Russia'),
            self::UKRAINE    => Yii::t('common', 'Ukraine'),
            self::KAZAKHSTAN => Yii::t('common', 'Kazakhstan'),
        ];
    }

    public static function getActive()
    {
        return [
            self::RUSSIA     => Yii::t('common', 'Russia'),
            self::BELARUS    => Yii::t('common', 'Belarus'),
            self::UKRAINE    => Yii::t('common', 'Ukraine'),
            self::KAZAKHSTAN => Yii::t('common', 'Kazakhstan'),
        ];
    }
    
    public static function getNameById($id)
    {
        $country = self::getAll();
        return $country[$id] ?? null;
    }
    
    public static function findByIsoCode($isoCode)
    {
        $country = [
            'BY' => self::BELARUS,
            'RU' => self::RUSSIA,
            'UA' => self::UKRAINE,
            'KZ' => self::KAZAKHSTAN,
        ];
        
        return $country[$isoCode] ?? null;
    }
}
