<?php

namespace backend\queries;

use DateTime;

class OrderStatisticReportQuery
{
    /**
     * @var $startDate DateTime Дата начала периода
     * @var $endDate DateTime Дата окончания периода
     * @var $groupBy string Режим группировки отчёта (day, week, month)
     */
    public $startDate,
           $endDate,
           $groupBy;
    
    /**
     * Внедряем зависимости через конструктов
     * 
     * @param DateTime $startDate
     * @param DateTime $endDate
     * @param string $groupBy
     * 
     * @return void
     */
    public function __construct(DateTime $startDate, DateTime $endDate, $groupBy)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->groupBy = $groupBy;
    }
    
    /**
     * Запросы в SQL для начала и окончания периода по группам
     * 
     * @param string $startDate Начало даты в формате Y-m-d
     * @param string $endDate Конец даты в формате Y-m-d
     * 
     * @return array
     */
    public function getPeriodColumns($startDate, $endDate)
    {
        return [
            'day' => [
                'from' => "@fromDate := DATE(FROM_UNIXTIME(`order`.`created_at`))",
                'to' => "@fromDate",
            ],
            'week' => [
                'from' => "IF ('{$startDate}' > @fromDate := TIMESTAMPADD(DAY, -WEEKDAY(FROM_UNIXTIME(`order`.`created_at`)), DATE(FROM_UNIXTIME(`order`.`created_at`))), '{$startDate}', @fromDate)",
                'to' => "IF ('{$endDate}' < @toDate := TIMESTAMPADD(DAY, 6 -WEEKDAY(FROM_UNIXTIME(`order`.`created_at`)), DATE(FROM_UNIXTIME(`order`.`created_at`))), '{$endDate}', @toDate)",
            ],
            'month' => [
                'from' => "IF ('{$startDate}' > @fromDate := CAST(DATE_FORMAT(FROM_UNIXTIME(`order`.`created_at`), '%Y-%m-01') as DATE), '{$startDate}', @fromDate)",
                'to' => "IF ('{$endDate}' < @toDate := LAST_DAY(FROM_UNIXTIME(`order`.`created_at`)), '{$endDate}', @toDate)",
            ],
        ];
    }
    
    /**
     * Возвращаем SQL-запрос для построения отчёта
     * 
     * @return string
     */
    public function __toString()
    {
        $startDate = $this->startDate->format('Y-m-d');
        $endDate = $this->endDate->format('Y-m-d');
        
        $periodColumn = $this->getPeriodColumns($startDate, $endDate);
        
        $fromDate = $periodColumn[$this->groupBy]['from'];
        $toDate = $periodColumn[$this->groupBy]['to'];
        
        return <<<SQL
SELECT
    -- from (Дата начала периода)
    {$fromDate} as `from`,
    
    -- to (Дата окончания периода)
    {$toDate} as `to`,
    
    -- orders_count (Количество заказов)
    COUNT(DISTINCT `order`.`id`) as `orders_count`,
    
    -- orders_sent_count (Количество отправленных заказов)
    COUNT(
        DISTINCT CASE
            WHEN `order`.`sent_at` IS NOT NULL
                THEN `order`.`id`
        END
    ) AS `orders_sent_count`,
    
    -- cost_price_products (Себестоимость отправленных товаров)
    SUM(
        @costPriceProducts := CASE
            WHEN `order`.`sent_at` IS NOT NULL
                THEN IF(
                    `product`.`price_discount_active` = 1, /* 0 (false) — цена без скидки, 1 (true) — цена со скидкой */
                    `product`.`price_discount`,
                    `product`.`price`
                ) ELSE 0.00
        END
    ) as `cost_price_products`,
    
    -- cost_orders (Стоимость отправленных заказов)
    SUM(
        @costOrders := CASE
            WHEN `order`.`sent_at` IS NOT NULL
                THEN IF(
                    `order`.`price_type` = 1, /* 1 — розничные цены, 2 — оптовые цены */
                    `order_product`.`price_retail_final`,
                    `order_product`.`price_wholesale_final`
                ) ELSE 0.00
        END
    ) as `cost_orders`,
    
    -- 'price_created_orders' (Стоимость созданных заказов)
    SUM(
        @priceCreatedOrders := IF(order.price_type = 1, order_product.price_retail_final, order_product.price_wholesale_final)
        ) as 'price_created_orders',
    
    -- price_created_orders_cost_price (Себестоимость созданных  заказов)
    SUM( 
        @priceCreatedOrdersCostPrice := IF(order_product.price_discount_active = 1, order_product.price_discount, order_product.price)
        ) as 'price_created_orders_cost_price',
    
    -- price_created_orders_difference (Маржа созданных заказов) 
    -- SUM(@priceCreatedOrders) - SUM(@priceCreatedOrdersCostPrice) as 'price_created_orders_difference',
    
    CAST(SUM(IF(order.price_type = 1, order_product.price_retail_final, order_product.price_wholesale_final)) - SUM(IF(order_product.price_discount_active = 1, order_product.price_discount, order_product.price)) as DECIMAL (8, 2)) as 'price_created_orders_difference',
    
    -- cost_difference (Стоимостная разница)
    CAST(SUM(@costOrders) - SUM(@costPriceProducts) AS DECIMAL(8, 2)) as `cost_difference`
    
FROM `order`
    LEFT JOIN `order_product` ON `order`.`id` = `order_product`.`order_id`
    LEFT JOIN `product` ON `order_product`.`product_id` = `product`.`id`
    
WHERE (
        `order`.`created_at` BETWEEN UNIX_TIMESTAMP('{$startDate}')
            AND UNIX_TIMESTAMP('{$endDate}' + INTERVAL '23:59:59' HOUR_SECOND)
    ) AND (
        `order_product`.`status` = 1 -- активные товары в заказе (не отменённые)
            OR `order_product`.`status` IS NULL -- включая заказы без товаров (когда товары удалены из заказа)
    )
    
GROUP BY `from`;
SQL;
    }
}
