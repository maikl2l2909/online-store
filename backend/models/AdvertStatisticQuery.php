<?php

namespace backend\models;

use yii\db\ActiveQuery;
use yii\db\Expression;
use Carbon\Carbon;

class AdvertStatisticQuery extends ActiveQuery
{
    /**
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @param string $groupBy
     * 
     * @return AdvertStatisticQuery
     */
    public function withPeriodColumns($startDate, $endDate, $groupBy)
    {
        $groupMode = [
            'day' => [
                'fromDate' => new Expression('@fromDate := [[date]]'),
                'toDate' => new Expression('@fromDate'),
            ],
            'week' => [
                'fromDate' => new Expression("IF('{$startDate}' > @fromDate := TIMESTAMPADD(DAY, -WEEKDAY([[date]]), [[date]]), '{$startDate}', @fromDate)"),
                'toDate' => new Expression("IF('{$endDate}' < @toDate := TIMESTAMPADD(DAY, 6 -WEEKDAY([[date]]), [[date]]), '{$endDate}', @toDate)"),
            ],
            'month' => [
                'fromDate' => new Expression("IF('{$startDate}' > @fromDate := DATE_FORMAT([[date]], '%Y-%m-01'), '{$startDate}', @fromDate)"),
                'toDate' => new Expression("IF('{$endDate}' < @toDate := LAST_DAY([[date]]), '{$endDate}', @toDate)"),
            ],
        ];
        
        return $this
            ->addSelect([
                'fromDate' => $groupMode[$groupBy]['fromDate'],
                'toDate' => $groupMode[$groupBy]['toDate'],
            ])
            ->groupBy('[[fromDate]]')
        ;
    }
    
    /**
     * @return AdvertStatisticQuery
     */
    public function withCustomColumns()
    {
        $yandexDirectCostAlias = '[[yandex_direct_cost]] / [[yandex_direct_rates]]';
        
        return $this->addSelect([
            'google_adwords_clicks' => new Expression('SUM([[google_adwords_clicks]])'),
            'google_adwords_cost' => new Expression('SUM([[google_adwords_cost]])'),
            'google_adwords_goals_ga' => new Expression('SUM([[google_adwords_goals_ga]])'),
            'google_adwords_goals_ym' => new Expression('SUM([[google_adwords_goals_ym]])'),
            'googleAdwordsCostGoal' => new Expression('IFNULL(SUM([[google_adwords_cost]]) / ((SUM([[google_adwords_goals_ga]]) + SUM([[google_adwords_goals_ym]])) / 2), 0)'),
            'yandex_direct_clicks' => new Expression('SUM([[yandex_direct_clicks]])'),
            'yandex_direct_cost' => new Expression("SUM({$yandexDirectCostAlias})"),
            'yandex_direct_goals_ga' => new Expression('SUM([[yandex_direct_goals_ga]])'),
            'yandex_direct_goals_ym' => new Expression('SUM([[yandex_direct_goals_ym]])'),
            'yandexDirectCostGoal' => new Expression("IFNULL(SUM({$yandexDirectCostAlias}) / ((SUM([[yandex_direct_goals_ga]]) + SUM([[yandex_direct_goals_ym]])) / 2), 0)"),
            'instagram_clicks' => new Expression('SUM([[instagram_clicks]])'),
            'instagram_cost' => new Expression("SUM([[instagram_cost]])"),
            'instagram_goals_ga' => new Expression('SUM([[instagram_goals_ga]])'),
            'instagram_goals_ym' => new Expression('SUM([[instagram_goals_ym]])'),
            'instagramCostGoal' => new Expression("IFNULL(SUM([[instagram_cost]]) / ((SUM([[instagram_goals_ga]]) + SUM([[instagram_goals_ym]])) / 2), 0)"),
            'summaryCost' => new Expression("SUM([[google_adwords_cost]] + {$yandexDirectCostAlias} + [[instagram_cost]])"),
        ]);
    }
    
    /**
     * @return AdvertStatisticQuery
     */
    public function earlier()
    {
        $today = date('Y-m-d');
        
        return $this->andWhere(['<=', 'date', $today]);
    }
    
    /**
     * @param Carbon $startDate
     * @param Carbon $endDate
     * 
     * @return AdvertStatisticQuery
     */
    public function byRange(Carbon $startDate, Carbon $endDate)
    {
        return $this
            ->andWhere(['>=', 'date', $startDate->format('Y-m-d')])
            ->andWhere(['<=', 'date', $endDate->format('Y-m-d')])
        ;
    }
}
