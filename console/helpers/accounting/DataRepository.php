<?php

namespace console\helpers\accounting;

use yii\db\Query;

class DataRepository
{
    public static function getBrandId($brandName)
    {
        $brandData = (new Query)
            ->from('brand')
            ->select(['id'])
            ->where(['name' => $brandName])
            ->one()
        ;
        
        if (!$brandData) {
            throw new \RuntimeException(
                sprintf('Имя бренда "%s" не найдено.', $brandName)
            );
        }
        
        return $brandData['id'];
    }
    
    public static function getProductInfo($brandId, $productSku)
    {
        $productData = (new Query)
            ->from('product')
            ->select(['id', 'price_retail_final', 'price_wholesale_final'])
            ->where(['brand_id' => $brandId, 'sku' => $productSku])
            ->one()
        ;
        
        if (!$productData) {
            throw new \RuntimeException(
                sprintf('Товар с характеристиками brand_id = %d, '
                    . 'sku = %s не найден.', $brandId, $productSku)
            );
        }
        
        return $productData;
    }
}
