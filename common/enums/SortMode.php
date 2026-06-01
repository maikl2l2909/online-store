<?php

namespace common\enums;

use Yii;

class SortMode
{
    const PROMPT  = '';
    const PRICE_ASC  = 'price_asc';
    const PRICE_DESC = 'price_desc';
    // const VIEWED     = 'viewed';
    const CREATED    = 'created';
    const SCORE      = 'score';
    const CTR        = 'ctr';
    const CONVERSION_ASC   = 'conversion_asc';
    const CONVERSION_DESC  = 'conversion_desc';
    const IMPRESSIONS_ASC  = 'impressions_asc';
    const IMPRESSIONS_DESC = 'impressions_desc';

    public static function getDefault()
    {
        return self::PROMPT;
    }
    
    public static function getAll()
    {
        return [
            self::PROMPT        => 'Сортировать',
            self::SCORE      => 'популярности', // По релевантности
            self::PRICE_ASC  => 'возрастанию цены', // По возрастанию цены
            self::PRICE_DESC => 'убыванию цены', // По убыванию цены
            // self::VIEWED     => 'По популярности',
            self::CREATED    => 'обновлению', // По новинкам
        ];
    }
}
