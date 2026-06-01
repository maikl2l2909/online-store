<?php

namespace console\helpers\accounting;

class DataImport
{
    public static function addProductinfo($csv)
    {
        foreach ($csv as $index => $fields) {
            $brandId = DataRepository::getBrandId($fields['productBrandName']);
            $productInfo = DataRepository::getProductInfo($brandId, $fields['productSku']);
            
            $orderProductId = OrderProduct::create(
                $fields['order_id'],
                $productInfo['id'],
                $fields['payment_method'],
                $productInfo['price_retail_final'],
                $productInfo['price_wholesale_final']
            );
            
            // convert to timestamp
            $csv[$index]['created_at'] = @strtotime($fields['created_at']);
            $csv[$index]['payed_at'] = @strtotime($fields['payed_at']);
            
            // add product info
            $csv[$index]['product_id'] = $productInfo['id'];
            $csv[$index]['order_product_id'] = $orderProductId;
            $csv[$index]['price_retail_final'] = $productInfo['price_retail_final'];
            $csv[$index]['price_wholesale_final'] = $productInfo['price_wholesale_final'];
        }
        
        return $csv;
    }
}
