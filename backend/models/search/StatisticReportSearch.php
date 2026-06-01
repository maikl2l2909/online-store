<?php

namespace backend\models\search;

class StatisticReportSearch extends \yii\base\Model
{
    public function searchAll(\backend\models\form\StatisticReportForm $searchForm)
    {
        $ordersStatistic = (new \yii\db\Query)
            ->from('order')
            ->leftJoin('order_product', 'order_product.order_id = order.id')
            ->select([
                'date' => new \yii\db\Expression("FROM_UNIXTIME(order.created_at, '%Y-%m-%d')"),
                'ordersCount' => new \yii\db\Expression('COUNT(DISTINCT order.id)'),
                'ordersPrimeCost' => new \yii\db\Expression('SUM(IF(order_product.price_discount_active = 1, order_product.price_discount, order_product.price))'),
                'ordersCost' => new \yii\db\Expression('SUM(IF(order.price_type = 1, order_product.price_retail_final, order_product.price_wholesale_final))'),
            ])
            ->where(['or',
                ['order_product.status' => 1],
                ['order_product.status' => null],
            ])
            ->having(['between', 'date', $searchForm->startDate, $searchForm->endDate])
            ->groupBy('date')
        ;
        
        $advertStatistic = (new \yii\db\Query)
            ->from('advert_statistic')
            ->leftJoin(['orders_statistic' => $ordersStatistic], 'orders_statistic.date = advert_statistic.date')
            ->select([
                'date' => new \yii\db\Expression('advert_statistic.date'),
                'clicks' => new \yii\db\Expression('SUM(google_adwords_clicks) + SUM(yandex_direct_clicks) + SUM(instagram_clicks)'),
                'conversion' => $conversion = new \yii\db\Expression('(SUM(google_adwords_goals_ga) + SUM(google_adwords_goals_ym)) / 2 + (SUM(yandex_direct_goals_ga) + SUM(yandex_direct_goals_ym)) / 2 + (SUM(instagram_goals_ga) + SUM(instagram_goals_ym)) / 2'),
                'advertCost' => $advertCost = new \yii\db\Expression('SUM(google_adwords_cost) + SUM((yandex_direct_cost / yandex_direct_rates)) + SUM(instagram_cost)'),
                'conversionCost' => new \yii\db\Expression("({$advertCost}) / ({$conversion})"),
                'ordersCount' => new \yii\db\Expression('orders_statistic.ordersCount'),
                'goalsCost' => new \yii\db\Expression("({$advertCost}) / orders_statistic.ordersCount"),
                'ordersPrimeCost' => new \yii\db\Expression('orders_statistic.ordersPrimeCost'),
                'ordersCost' => new \yii\db\Expression('orders_statistic.ordersCost'),
            ])
            ->where(['>=', 'advert_statistic.date', $searchForm->startDate])
            ->andWhere(['<=', 'advert_statistic.date', $searchForm->endDate])
            ->groupBy('advert_statistic.date')
        ;
        
        $groupMode = [
            'day' => [
                'startDate' => 'date',
                'endDate' => 'date',
            ],
            'week' => [
                'startDate' => "IF('{$searchForm->startDate}' > @startDate := TIMESTAMPADD(DAY, -WEEKDAY(date), date), '{$searchForm->startDate}', @startDate)",
                'endDate' => "IF('{$searchForm->endDate}' < @endDate := TIMESTAMPADD(DAY, 6 -WEEKDAY(date), date), '{$searchForm->endDate}', @endDate)",
            ],
            'month' => [
                'startDate' => "IF('{$searchForm->startDate}' > @startDate := DATE_FORMAT(date, '%Y-%m-01'), '{$searchForm->startDate}', @startDate)",
                'endDate' => "IF('{$searchForm->endDate}' < @endDate := LAST_DAY(date), '{$searchForm->endDate}', @endDate)",
            ],
        ];
        
        $query = (new \yii\db\Query)
            ->from([$advertStatistic])
            ->select([
                'startDate' => new \yii\db\Expression($groupMode[$searchForm->groupBy]['startDate']),
                'endDate' => new \yii\db\Expression($groupMode[$searchForm->groupBy]['endDate']),
                'clicks' => new \yii\db\Expression('IFNULL(SUM(clicks), 0)'),
                'conversion' => new \yii\db\Expression('IFNULL(SUM(conversion), 0)'),
                'advertCost' => new \yii\db\Expression('IFNULL(SUM(advertCost), 0)'),
                'conversionCost' => new \yii\db\Expression('IFNULL(SUM(advertCost) / SUM(conversion), 0)'),
                'ordersCount' => new \yii\db\Expression('IFNULL(SUM(ordersCount), 0)'),
                'goalsCost' => new \yii\db\Expression('IFNULL(SUM(advertCost) / SUM(ordersCount), 0)'),
                'ordersPrimeCost' => new \yii\db\Expression('IFNULL(SUM(ordersPrimeCost), 0)'),
                'ordersCost' => new \yii\db\Expression('IFNULL(SUM(ordersCost), 0)'),
            ])
            ->groupBy('startDate')
        ;
        
        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'startDate' => SORT_DESC,
                ],
                'attributes' => [
                    'startDate',
                    'clicks',
                    'conversion',
                    'advertCost',
                    'conversionCost',
                    'ordersCount',
                    'goalsCost',
                    'ordersPrimeCost',
                    'ordersCost',
                ],
            ],
            'pagination' => [
                'pageSize' => false,
            ],
        ]);
        
        return $dataProvider;
    }
    
    public function searchSent(\backend\models\form\StatisticReportForm $searchForm)
    {
        $ordersStatistic = (new \yii\db\Query)
            ->from('order')
            ->leftJoin('order_product', 'order_product.order_id = order.id')
            ->select([
                'date' => new \yii\db\Expression("FROM_UNIXTIME(order.created_at, '%Y-%m-%d')"),
                'ordersSentCount' => new \yii\db\Expression('COUNT(DISTINCT CASE WHEN order.sent_at IS NOT NULL THEN order.id END)'),
                'ordersSentPrimeCost' => new \yii\db\Expression('SUM(CASE WHEN order.sent_at IS NOT NULL THEN IF(order_product.price_discount_active = 1, order_product.price_discount, order_product.price) ELSE 0.00 END)'),
                'ordersSentCost' => new \yii\db\Expression('SUM(CASE WHEN order.sent_at IS NOT NULL THEN IF(order.price_type = 1, order_product.price_retail_final, order_product.price_wholesale_final) ELSE 0.00 END)'),
                'ordersCount' => new \yii\db\Expression('COUNT(DISTINCT order.id)'),
            ])
//            ->select([
//                'date' => new \yii\db\Expression("FROM_UNIXTIME(order.sent_at, '%Y-%m-%d')"),
//                'ordersSentCount' => new \yii\db\Expression('COUNT(DISTINCT order.id)'),
//                'ordersSentPrimeCost' => new \yii\db\Expression('SUM(IF(order_product.price_discount_active = 1, order_product.price_discount, order_product.price))'),
//                'ordersSentCost' => new \yii\db\Expression('SUM(IF(order.price_type = 1, order_product.price_retail_final, order_product.price_wholesale_final))'),
//            ])
            ->where(['or',
                ['order_product.status' => 1],
                ['order_product.status' => null],
            ])
            ->having(['between', 'date', $searchForm->startDate, $searchForm->endDate])
            ->groupBy('date')
        ;
        
        $advertStatistic = (new \yii\db\Query)
            ->from('advert_statistic')
            ->leftJoin(['orders_statistic' => $ordersStatistic], 'orders_statistic.date = advert_statistic.date')
            ->select([
                'date' => new \yii\db\Expression('advert_statistic.date'),
                'clicks' => new \yii\db\Expression('SUM(google_adwords_clicks) + SUM(yandex_direct_clicks) + SUM(instagram_clicks)'),
                'conversion' => $conversion = new \yii\db\Expression('(SUM(google_adwords_goals_ga) + SUM(google_adwords_goals_ym)) / 2 + (SUM(yandex_direct_goals_ga) + SUM(yandex_direct_goals_ym)) / 2 + (SUM(instagram_goals_ga) + SUM(instagram_goals_ym)) / 2'),
                'advertCost' => $advertCost = new \yii\db\Expression('SUM(google_adwords_cost) + SUM((yandex_direct_cost / yandex_direct_rates)) + SUM(instagram_cost)'),
                'conversionCost' => new \yii\db\Expression("({$advertCost}) / ({$conversion})"),
                'ordersSentCount' => new \yii\db\Expression('orders_statistic.ordersSentCount'),
                'goalsCost' => new \yii\db\Expression("({$advertCost}) / orders_statistic.ordersSentCount"),
                'ordersSentPrimeCost' => new \yii\db\Expression('orders_statistic.ordersSentPrimeCost'),
                'ordersSentCost' => new \yii\db\Expression('orders_statistic.ordersSentCost'),
                'margin' => new \yii\db\Expression("orders_statistic.ordersSentCost - orders_statistic.ordersSentPrimeCost - ({$advertCost})"),
                'ordersCount',
            ])
            ->where(['>=', 'advert_statistic.date', $searchForm->startDate])
            ->andWhere(['<=', 'advert_statistic.date', $searchForm->endDate])
            ->groupBy('advert_statistic.date')
        ;
        
        $groupMode = [
            'day' => [
                'startDate' => 'date',
                'endDate' => 'date',
            ],
            'week' => [
                'startDate' => "IF('{$searchForm->startDate}' > @startDate := TIMESTAMPADD(DAY, -WEEKDAY(date), date), '{$searchForm->startDate}', @startDate)",
                'endDate' => "IF('{$searchForm->endDate}' < @endDate := TIMESTAMPADD(DAY, 6 -WEEKDAY(date), date), '{$searchForm->endDate}', @endDate)",
            ],
            'month' => [
                'startDate' => "IF('{$searchForm->startDate}' > @startDate := DATE_FORMAT(date, '%Y-%m-01'), '{$searchForm->startDate}', @startDate)",
                'endDate' => "IF('{$searchForm->endDate}' < @endDate := LAST_DAY(date), '{$searchForm->endDate}', @endDate)",
            ],
        ];
        
        $query = (new \yii\db\Query)
            ->from([$advertStatistic])
            ->select([
                'startDate' => new \yii\db\Expression($groupMode[$searchForm->groupBy]['startDate']),
                'endDate' => new \yii\db\Expression($groupMode[$searchForm->groupBy]['endDate']),
                'clicks' => new \yii\db\Expression('IFNULL(SUM(clicks), 0)'),
                'conversion' => new \yii\db\Expression('IFNULL(SUM(conversion), 0)'),
                'advertCost' => new \yii\db\Expression('IFNULL(SUM(advertCost), 0)'),
                'conversionCost' => new \yii\db\Expression('IFNULL(SUM(advertCost) / SUM(conversion), 0)'),
                'ordersSentCount' => new \yii\db\Expression('IFNULL(SUM(ordersSentCount), 0)'),
                'goalsCost' => new \yii\db\Expression('IFNULL(SUM(advertCost) / SUM(ordersSentCount), 0)'),
                'ordersSentPrimeCost' => new \yii\db\Expression('IFNULL(SUM(ordersSentPrimeCost), 0)'),
                'ordersSentCost' => new \yii\db\Expression('IFNULL(SUM(ordersSentCost), 0)'),
                'margin' => new \yii\db\Expression('IFNULL(SUM(margin), 0)'),
                'ordersCount' => new \yii\db\Expression('IFNULL(SUM(ordersCount), 0)'),
            ])
            ->groupBy('startDate')
        ;
        
        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'startDate' => SORT_DESC,
                ],
                'attributes' => [
                    'startDate',
                    'clicks',
                    'conversion',
                    'advertCost',
                    'conversionCost',
                    'ordersSentCount',
                    'goalsCost',
                    'ordersSentPrimeCost',
                    'ordersSentCost',
                    'margin',
                    'ordersCount',
                ],
            ],
            'pagination' => [
                'pageSize' => false,
            ],
        ]);
        
        return $dataProvider;
    }
}
