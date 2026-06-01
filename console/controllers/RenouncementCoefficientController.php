<?php

namespace console\controllers;

class RenouncementCoefficientController extends \yii\console\Controller
{
    public function recalculateProducts()
    {
        $sql = <<<SQL
UPDATE `product`
SET `product`.`renouncement_coefficient` = 0;

UPDATE `product`
INNER JOIN (
    SELECT
        -- id товара
        `product`.`id` as `productId`,
        
        -- количество товаров во всех отправленных заказах за последние 90 дней
        COUNT(`order_product`.`id`) as `sentProductsCount`,
        
        -- общее количество товаров с отрицательными статусами за последние 90 дней
        (
            SELECT COUNT(*)
            FROM `order_product`
            LEFT JOIN `order` ON `order`.`id` = `order_product`.`order_id`
            WHERE `courier_status` IN (1, 11)
                AND `product_id` = `productId`
                AND (
                    `order`.`created_at` BETWEEN UNIX_TIMESTAMP(SUBDATE(CURDATE(), INTERVAL 90 DAY))
                        AND UNIX_TIMESTAMP(SUBDATE(CURDATE(), INTERVAL 1 DAY))
                )
        ) as `refusedProductsCount`
        
    FROM `product`
    
    LEFT JOIN `order_product` ON `order_product`.`product_id` = `product`.`id`
    LEFT JOIN `order_status_change_log` ON `order_status_change_log`.`order_id` = `order_product`.`order_id`
    LEFT JOIN `order` ON `order`.`id` = `order_product`.`order_id`
    
    WHERE `order_status_change_log`.`current_order_status_id` = 5
        AND (
            `order`.`created_at` BETWEEN UNIX_TIMESTAMP(SUBDATE(CURDATE(), INTERVAL 90 DAY))
                AND UNIX_TIMESTAMP(SUBDATE(CURDATE(), INTERVAL 1 DAY))
        )
    
    GROUP BY `productId`
) as `productsStatistic` ON `productsStatistic`.`productId` = `product`.`id`
SET `product`.`renouncement_coefficient` = IFNULL(`productsStatistic`.`refusedProductsCount` / `productsStatistic`.`sentProductsCount`, 0);
SQL;
        
        \Yii::$app->db
            ->createCommand($sql)
            ->execute()
        ;
    }
    
    public function recalculateVendors()
    {
        $sql = <<<SQL
UPDATE `vendor`
SET `vendor`.`renouncement_coefficient` = 0;

UPDATE `vendor`
INNER JOIN (
    SELECT
        -- id поставщика
        `product`.`vendor_id` as `vendorId`,
        
        -- количество товаров во всех отправленных заказах за последние 90 дней
        COUNT(`order_product`.`id`) as `sentProductsCount`,
        
        -- общее количество товаров с отрицательными статусами за последние 90 дней
        (
            SELECT COUNT(*)
            FROM `order_product`
            LEFT JOIN `product` ON `product`.`id` = `order_product`.`product_id`
            LEFT JOIN `order` ON `order`.`id` = `order_product`.`order_id`
            WHERE `courier_status` IN (1, 11)
                AND `vendor_id` = `vendorId`
                AND (
                    `order`.`created_at` BETWEEN UNIX_TIMESTAMP(SUBDATE(CURDATE(), INTERVAL 90 DAY))
                        AND UNIX_TIMESTAMP(SUBDATE(CURDATE(), INTERVAL 1 DAY))
                )
        ) as `refusedProductsCount`
        
    FROM `product`

    LEFT JOIN `order_product` ON `order_product`.`product_id` = `product`.`id`
    LEFT JOIN `order_status_change_log` ON `order_status_change_log`.`order_id` = `order_product`.`order_id`
    LEFT JOIN `order` ON `order`.`id` = `order_product`.`order_id`

    WHERE `order_status_change_log`.`current_order_status_id` = 5
        AND (
            `order`.`created_at` BETWEEN UNIX_TIMESTAMP(SUBDATE(CURDATE(), INTERVAL 90 DAY))
                AND UNIX_TIMESTAMP(SUBDATE(CURDATE(), INTERVAL 1 DAY))
        )
        
    GROUP BY `vendorId`
) as `vendorsStatistic` ON `vendorsStatistic`.`vendorId` = `vendor`.`id`
SET `vendor`.`renouncement_coefficient` = IFNULL(`vendorsStatistic`.`refusedProductsCount` / `vendorsStatistic`.`sentProductsCount`, 0);
SQL;
        
        \Yii::$app->db
            ->createCommand($sql)
            ->execute()
        ;
    }
    
    public function actionRecalculate()
    {
        $start = microtime(true);
        
        $this->recalculateProducts();
        $this->recalculateVendors();
        
        \yii\helpers\Console::output(
            round(microtime(true) - $start, 2) . ' сек'
        );
    }
}
