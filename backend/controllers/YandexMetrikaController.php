<?php

namespace backend\controllers;

use Yii;
use yii\web\Controller;

class YandexMetrikaController extends Controller
{
    public function actionIndex()
    {
        $groupBy = Yii::$app->request->get('groupBy', 'day');
        
        /** @var \AXP\YaMetrika\YaMetrika Запрос к Яндекс.Метрике */
        $traffic = Yii::$app->yaMetrika->customQuery([
            'preset' => 'traffic',
            'date1' => Yii::$app->request->get('startDate') ?: (new \DateTime)->modify('-29 days')->format('Y-m-d'),
            'date2' => Yii::$app->request->get('endDate') ?: (new \DateTime)->format('Y-m-d'),
            'sort' => "ym:s:datePeriod{$groupBy}",
            'group' => $groupBy,
        ])->data;
        
        /** @var array Список категорий для графика */
        $categories = [];
        
        /** @var array Временные данные с метриками */
        $tmpdata = [];
        
        foreach ($traffic['data'] as $item) {
            $categories[] = $item['dimensions'][0]['name'];
            
            $tmpdata['visits'][] = $item['metrics'][0];
            $tmpdata['users'][] = $item['metrics'][1];
            $tmpdata['pageviews'][] = $item['metrics'][2];
            $tmpdata['percent_new_visitors'][] = round($item['metrics'][3], 1);
            $tmpdata['bounce_rate'][] = round($item['metrics'][4], 1);
            $tmpdata['page_depth'][] = round($item['metrics'][5], 2);
            $tmpdata['avg_visit_duration_seconds'][] = round($item['metrics'][6]);
        }
        
        /** @var array Данные со структурой для графиков */
        $series = [
            // Посещаемость
            'attendance' => [
                ['name' => 'Визиты', 'data' => $tmpdata['visits']],
                ['name' => 'Посетители', 'data' => $tmpdata['users']],
                ['name' => 'Просмотры', 'data' => $tmpdata['pageviews']],
            ],
            // Статистика посетителей
            'user_statistic' => [
                ['name' => 'Доля новых посетителей, %', 'data' => $tmpdata['percent_new_visitors']],
                ['name' => 'Отказы, %', 'data' => $tmpdata['bounce_rate']],
                ['name' => 'Глубина просмотра', 'data' => $tmpdata['page_depth']],
                ['name' => 'Время на сайте, сек', 'data' => $tmpdata['avg_visit_duration_seconds']],
            ],
        ];
        
        return $this->render('index', [
            'categories' => $categories,
            'series' => $series,
            'groupBy' => $groupBy,
        ]);
    }
}
