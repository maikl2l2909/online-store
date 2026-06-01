<?php

namespace common\models;

use Yii;
use common\models\Product;
use yii\db\Query;
use yii\db\Expression;

class ProductMetric
{
    /**
     * Инкрементирует количество показов для нескольких товаров
     * 
     * @param array $ids
     * 
     * @return int|false
     */
    public static function updateImpressions(array $ids)
    {
        if (self::canUpdateMetric()) {
            return Yii::$app->db
                ->createCommand()
                ->update(
                    '{{%product}}',
                    ['impressions' => new Expression('[[impressions]] + 1')],
                    ['id' => $ids]
                )
                ->execute()
            ;
        }
        
        return false;
    }
    
    /**
     * Инкрементирует количество переходов для одного товара
     * 
     * @param Product $product
     * 
     * @return bool
     */
    public static function updateTransitions(Product $product)
    {
        if (self::canUpdateMetric()) {
            return $product->updateCounters([
                'transitions' => 1,
            ]);
        }
        
        return false;
    }
    
    /**
     * Проверяет, можно ли обновить метрику в зависимости от роли пользователя
     * 
     * @return bool
     */
    public static function canUpdateMetric()
    {
        return Yii::$app->user->isGuest || !Yii::$app->user->can('manager');
    }


    // получаем сумму показов за последние 2 недели
    public static function impressionsTwoWeeks($product_id) {
        $result = (new Query)
            ->from('{{%product_metric}}')
            ->select([
                'product_id',
                'date',
                'impressions'
            ])
            ->where(['product_id' => $product_id])
            ->andWhere(['>=','date', date((new \DateTime())->modify('-14 day')->format('Y-m-d'))])
            ->sum('impressions');
        ;
        return $result;
    }

    /**
     * Переносит значения показов и переходов из таблицы {{%product}} в {{%product_metric}}
     * 
     * @return int
     */
    public static function moveMetrics()
    {
        $columns = [
            'date',
            'product_id',
            'impressions',
            'transitions',
        ];
        
        $rows = (new Query)
            ->from('{{%product}}')
            ->select([
                'date' => new Expression('SUBDATE(CURDATE(), 1)'),
                'product_id' => '[[id]]',
                '[[impressions]]',
                '[[transitions]]',
            ])
            ->where(['>', '[[impressions]]', 0])
            ->all()
        ;
        
        return Yii::$app->db
            ->createCommand()
            ->batchInsert('{{%product_metric}}', $columns, $rows)
            ->execute()
        ;
    }
    
    /**
     * Сбросит значения метрик в таблице {{%product}}
     * 
     * @return int
     */
    public static function resetMetrics()
    {
        return Yii::$app->db
            ->createCommand()
            ->update(
                '{{%product}}',
                [
                    'impressions' => 0,
                    'transitions' => 0,
                    'ctr' => 0,
                    'conversion' => 0,
                    'orders_count' => 0,
                ],
                new Expression('[[impressions]] > 0'
                    . ' OR [[transitions]] > 0'
                    . ' OR [[ctr]] > 0'
                    . ' OR [[conversion]] > 0'
                    . ' OR [[orders_count]] > 0')
            )
            ->execute()
        ;
    }
    
    /**
     * Пересчитывает CTR за последние 2 недели
     * 
     * @return int
     */
    public static function recalculateCtr()
    {
        $sql = <<<SQL
UPDATE `product`

INNER JOIN
(
    SELECT
        `product_id`,
        SUM(`impressions`) as `impressions`,
        SUM(`transitions`) as `transitions`
    FROM `product_metric`
    WHERE `date` BETWEEN SUBDATE(CURDATE(), INTERVAL 1 MONTH) /* было 2 недели, изменили для ранжирования товаров */
        AND SUBDATE(CURDATE(), INTERVAL 1 DAY)
    GROUP BY `product_id`
) as `product_metric` ON `product_metric`.`product_id` = `product`.`id`

SET `product`.`ctr` = `product_metric`.`transitions` / `product_metric`.`impressions`;
SQL;
        
        return Yii::$app->db
            ->createCommand($sql)
            ->execute()
        ;
    }
    
    /**
     * Пересчитывет конверсию за последние 2 недели
     * 
     * @return int
     */
    public static function recalculateConversion()
    {
        $sql = <<<SQL
UPDATE `product`

INNER JOIN
(
    SELECT
        `product`.`id` as `product_id`,
        `product_metric`.`impressions`,
        COUNT(DISTINCT `order_product`.order_id) AS `orders_count`
    FROM `product`
    LEFT JOIN `order_product` ON `product`.id = `order_product`.product_id
    LEFT JOIN `order` ON `order`.id = `order_product`.order_id
    INNER JOIN (
        SELECT
            `product_id`,
            SUM(`impressions`) as `impressions`
        FROM `product_metric`
        GROUP BY `product_id`
    ) as `product_metric` ON `product_metric`.`product_id` = `product`.`id`
    WHERE `order`.`order_status_id` != 6 /* только не архивные */
        AND `order`.`created_at` BETWEEN UNIX_TIMESTAMP(SUBDATE(CURDATE(), INTERVAL 1 MONTH)) /* было 2 недели, изменили для ранжирования товаров */
            AND UNIX_TIMESTAMP(SUBDATE(CURDATE(), INTERVAL 1 DAY))
    GROUP BY `product`.`id`
) as `product_metric` ON `product_metric`.`product_id` = `product`.`id`

SET `product`.`conversion` = `product_metric`.`orders_count` / `product_metric`.`impressions`;
SQL;
        
        return Yii::$app->db
            ->createCommand($sql)
            ->execute()
        ;
    }
    
    /**
     * Пересчитывет конверсию за последние 2 недели
     * 
     * @return int
     */
    public static function recalculateOrdersCount()
    {
        $sql = <<<SQL
UPDATE `product`

INNER JOIN
(
    SELECT
        `product`.`id` as `product_id`,
        COUNT(DISTINCT `order_product`.order_id) AS `orders_count`
    FROM `product`
    LEFT JOIN `order_product` ON `product`.id = `order_product`.product_id
    LEFT JOIN `order` ON `order`.id = `order_product`.order_id
    WHERE `order`.`order_status_id` != 6 /* только не архивные */
        AND `order`.`created_at` BETWEEN UNIX_TIMESTAMP(SUBDATE(CURDATE(), INTERVAL 1 MONTH)) /* было 2 недели, изменили для ранжирования товаров */
            AND UNIX_TIMESTAMP(SUBDATE(CURDATE(), INTERVAL 1 DAY))
    GROUP BY `product`.`id`
) as `product_metric` ON `product_metric`.`product_id` = `product`.`id`

SET `product`.`orders_count` = `product_metric`.`orders_count`;
SQL;
        
        return Yii::$app->db
            ->createCommand($sql)
            ->execute()
        ;
    }
}
