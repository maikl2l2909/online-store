<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 17.10.2018
 * Time: 9:44
 */

namespace frontend\models;

class FilterSetData
{
    public static function getPriceRanges($currencyCode)
    {
        $filterPriceArray = [];
        if ($currencyCode == 'BYN') {
            $filterPriceArray = [
                '0;50' => 'До 50 BYN',
                '50;100' => '50-100 BYN',
                '100;200' => '100-200 BYN',
                '200;400' => '200-400 BYN',
                '400;max' => '400 BYN и выше'
            ];
        }

        if ($currencyCode == 'RUB') {
            $filterPriceArray = [
                '0;1500' => 'До 1500 ₽',
                '1500;3000' => '1500-3000 ₽',
                '3000;6000' => '3000-6000 ₽',
                '6000;12000' => '6000-12000 ₽',
                '12000;max' => '12000 ₽ и выше'
            ];
        }
        return $filterPriceArray;
    }

    public static function getDiscountRanges()
    {
        return [
            -10 => 'Меньше чем 10%',
            10 => '10% или больше',
            20 => '20% или больше',
            30 => '30% или больше',
            40 => '40% или больше',
            50 => '50% или больше'
        ];
    }

    public static function getHeightRanges()
    {
        return [
            '164' => '164',
            '170' => '170',
            '164-170' => '164-170'
        ];
    }

    public static function getSizeStatusList($activeSizeList, $allSizes)
    {
        // ключи - size_id, значения по умолчанию равны 0 (не активно)
        foreach ($allSizes as $key => $size) {
            $allSizes[$key] = 0;
        }

        // ключи - size_id, значения равны 1 (активно)
        foreach ($activeSizeList as $key => $activeSize) {
            $activeSizeList[$key] = 1;
        }

        // массив, где ключи - size_id, значения - статус размера (активен или нет)
        return array_replace($allSizes, $activeSizeList);
    }
}