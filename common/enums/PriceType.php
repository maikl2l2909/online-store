<?php

namespace common\enums;

use Yii;

class PriceType
{
    const RETAIL = 1;
    const WHOLESALE = 2;
    
    /**
     * Получает список всех типов цен
     * 
     * @return array
     */
    public static function getAll()
    {
        return [
            self::RETAIL => Yii::t('common', 'Retail prices'),
            self::WHOLESALE => Yii::t('common', 'Wholesale prices'),
        ];
    }

    /**
     * Возвращает название типа цены по числовому значению
     * @param int $priceTypeId
     * @return string
     */
    public static function getPriceType(int $priceTypeId)
    {
        switch ($priceTypeId)
        {
            case self::RETAIL:
                return Yii::t('common', 'Retail prices');
                break;
            case self::WHOLESALE:
                return Yii::t('common', 'Wholesale prices (from 7 units)');
                break;
            default:
                throw new \LogicException('Тип цены может быть розничной или оптовой.');
        }
    }
}
