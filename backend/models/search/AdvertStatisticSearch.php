<?php

namespace backend\models\search;

use yii\data\ActiveDataProvider;
use backend\models\AdvertStatistic;
use backend\models\AdvertStatisticRows;

class AdvertStatisticSearch extends AdvertStatistic
{
    /** @var string Дата начала периода в формате Y-m-d */
    public $fromDate;
    
    /** @var string Дата окончания периода в формате Y-m-d */
    public $toDate;
    
    /** @var float Стоимость цели для Google AdWords */
    public $googleAdwordsCostGoal;
    
    /** @var float Стоимость цели для Яндекс.Директ */
    public $yandexDirectCostGoal;
    
    /** @var float Стоимость цели для Instagram */
    public $instagramCostGoal;
    
    /** @var float Общая стоимость кликов для GA и YD на дату */
    public $summaryCost;
    
    /**
     * Creates data provider instance with search query applied
     *
     * @param \Carbon\Carbon $startDate
     * @param \Carbon\Carbon $endDate
     * @param string $groupBy
     *
     * @return ActiveDataProvider
     */
    public function search($startDate, $endDate, $groupBy)
    {
        $query = self::find()
            ->select(['id', 'date']) // default
            ->withPeriodColumns($startDate, $endDate, $groupBy) // fromDate, toDate + GROUP BY
            ->withCustomColumns() // SUM() по всем статистическим полям
            ->earlier() // не позже текущего дня
            ->byRange($startDate, $endDate)
        ;
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => false,
            'sort' => [
                'defaultOrder' => [
                    'fromDate' => SORT_DESC,
                ],
                'attributes' => [
                    'fromDate',
                    'google_adwords_clicks',
                    'google_adwords_cost',
                    'google_adwords_goals_ga',
                    'google_adwords_goals_ym',
                    'yandex_direct_clicks',
                    'yandex_direct_cost',
                    'yandex_direct_goals_ga',
                    'yandex_direct_goals_ym',
                    'googleAdwordsCostGoal',
                    'yandexDirectCostGoal',
                    'instagram_clicks',
                    'instagram_cost',
                    'instagram_goals_ga',
                    'instagram_goals_ym',
                    'instagramCostGoal',
                    'summaryCost',
                ],
            ],
        ]);
        
        // проверим последнюю дату и по необходимости добавим новые даты
        AdvertStatisticRows::checkLastDate();
        
        // проверим курс на сегодняшнюю дату, если его нет, то обновим
        AdvertStatisticRows::checkLastRate();
        
        return $dataProvider;
    }
}
