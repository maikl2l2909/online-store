<?php

use kartik\grid\GridView;
use yii\helpers\Html;
use backend\assets\AdvertStatisticAsset;
use backend\assets\DateRangePickerAsset;
use backend\assets\UriJsAsset;
use backend\models\search\AdvertStatisticSearch;
use backend\models\AdvertStatistic;

AdvertStatisticAsset::register($this);
DateRangePickerAsset::register($this);
UriJsAsset::register($this);

$yandexDirectUpdateButton = Html::a('<i class="fa fa-repeat"></i>', ['yd-refresh'], ['class' => 'btn btn-default btn-sm', 'data-toggle' => 'tooltip', 'title' => 'Обновить']);
$googleAdwordsUpdateButton = Html::a('<i class="fa fa-repeat"></i>', ['ga-refresh'], ['class' => 'btn btn-default btn-sm', 'data-toggle' => 'tooltip', 'title' => 'Обновить']);
$instagramUpdateButton = Html::a('<i class="fa fa-repeat"></i>', ['instagram-refresh'], ['class' => 'btn btn-default btn-sm', 'data-toggle' => 'tooltip', 'title' => 'Обновить']);

if ($yandexDirectLastUpdateTime) {
    $yandexDirectUpdateButton .= "<br><span style=\"font: normal 12px Tahoma, Verdana, Segoe, sans-serif;\">(обновлено ";
    $yandexDirectUpdateButton .= Yii::$app->formatter->asDatetime($yandexDirectLastUpdateTime, "d MMMM 'в' HH:mm:ss");
    $yandexDirectUpdateButton .= ")</span>";
}

if ($googleAdwordsLastUpdateTime) {
    $googleAdwordsUpdateButton .= "<br><span style=\"font: normal 12px Tahoma, Verdana, Segoe, sans-serif;\">(обновлено ";
    $googleAdwordsUpdateButton .= Yii::$app->formatter->asDatetime($googleAdwordsLastUpdateTime, "d MMMM 'в' HH:mm:ss");
    $googleAdwordsUpdateButton .= ")</span>";
}
if ($instagramLastUpdateTime) {
    $instagramUpdateButton .= "<br><span style=\"font: normal 12px Tahoma, Verdana, Segoe, sans-serif;\">(обновлено ";
    $instagramUpdateButton .= Yii::$app->formatter->asDatetime($instagramLastUpdateTime, "d MMMM 'в' HH:mm:ss");
    $instagramUpdateButton .= ")</span>";
}

$beforeHeader = <<<HTML
<tr>
    <th class="EmptyThead"></th>
    <th colspan="5" class="GroupLabel">Google AdWords {$googleAdwordsUpdateButton}</th>
    <th colspan="5" class="GroupLabel">Яндекс.Директ {$yandexDirectUpdateButton}</th>
    <th colspan="5" class="GroupLabel">Instagram {$instagramUpdateButton}</th>
    <th class="EmptyThead"></th>
</tr>
HTML;

$this->title = Yii::t('backend', 'Advert statistics');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="advert-statistic-index">
    <p>
        <div id="group-mode" class="btn-group">
            <?php foreach (['day' => 'По дням', 'week' => 'По неделям', 'month' => 'По месяцам'] as $groupName => $groupText) {
                $buttonClass = 'btn btn-default btn-sm';
                
                if ($groupBy === $groupName) {
                    $buttonClass .= ' active';
                }
                
                echo Html::a($groupText, [
                    'advert-statistic/index',
                    'groupBy' => $groupName,
                    'startDate' => $startDate,
                    'endDate' => $endDate,
                ], [
                    'class' => $buttonClass,
                ]);
            } ?>
        </div>
        
        <div class="btn-group">
            <div id="report-range" class="btn btn-default btn-sm">
                <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>&nbsp;
                <span><!-- ex.: 5 декабря 2017 г. — 3 января 2018 г. --></span>
            </div>
            
            <?= Html::a('<i class="fa fa-times"></i>', [
                'advert-statistic/index',
                'startDate' => '2017-09-01',
                'endDate' => date('Y-m-d'),
            ] + Yii::$app->request->queryParams, [
                'id' => 'report-range-reset',
                'class' => 'btn btn-default btn-sm',
                'data-toggle' => 'tooltip',
                'title' => 'Сбросить период',
            ]) ?>
        </div>
    </p>
    
    <?php echo GridView::widget([
        'id' => 'AdvertStatisticGrid',
        'dataProvider' => $dataProvider,
        // 'filterModel' => $filterModel,
        'beforeHeader' => $beforeHeader,
        'resizableColumns' => false,
        'showPageSummary' => true,
        'showHeader' => true,
        'afterHeader' => [
            [
                'columns' => [
                    ['content' => '', 'tag' => 'td'],
                    ['content' => $totals['googleAdwordsClicks'], 'options' => ['style' => 'text-align:right;'], 'tag' => 'td'],
                    ['content' => Yii::$app->formatter->asCommaSeparatedFloat($totals['googleAdwordsCost']), 'options' => ['style' => 'text-align:right;'], 'tag' => 'td'],
                    ['content' => $totals['googleAdwordsGoalsGa'], 'options' => ['style' => 'text-align:right;'], 'tag' => 'td'],
                    ['content' => $totals['googleAdwordsGoalsYm'], 'options' => ['style' => 'text-align:right;'], 'tag' => 'td'],
                    ['content' => Yii::$app->formatter->asCommaSeparatedFloat($totals['googleAdwordsCostGoal']), 'options' => ['style' => 'text-align:right;'], 'tag' => 'td'],
                    ['content' => $totals['yandexDirectClicks'], 'options' => ['style' => 'text-align:right;'], 'tag' => 'td'],
                    ['content' => Yii::$app->formatter->asCommaSeparatedFloat($totals['yandexDirectCost']), 'options' => ['style' => 'text-align:right;'], 'tag' => 'td'],
                    ['content' => $totals['yandexDirectGoalsGa'], 'options' => ['style' => 'text-align:right;'], 'tag' => 'td'],
                    ['content' => $totals['yandexDirectGoalsYm'], 'options' => ['style' => 'text-align:right;'], 'tag' => 'td'],
                    ['content' => Yii::$app->formatter->asCommaSeparatedFloat($totals['yandexDirectCostGoal']), 'options' => ['style' => 'text-align:right;'], 'tag' => 'td'],
                    ['content' => $totals['instagramClicks'], 'options' => ['style' => 'text-align:right;'], 'tag' => 'td'],
                    ['content' => Yii::$app->formatter->asCommaSeparatedFloat($totals['instagramCost']), 'options' => ['style' => 'text-align:right;'], 'tag' => 'td'],
                    ['content' => $totals['instagramGoalsGa'], 'options' => ['style' => 'text-align:right;'], 'tag' => 'td'],
                    ['content' => $totals['instagramGoalsYm'], 'options' => ['style' => 'text-align:right;'], 'tag' => 'td'],
                    ['content' => Yii::$app->formatter->asCommaSeparatedFloat($totals['instagramCostGoal']), 'options' => ['style' => 'text-align:right;'], 'tag' => 'td'],
                    ['content' => Yii::$app->formatter->asCommaSeparatedFloat($totals['summaryCost']), 'options' => ['style' => 'text-align:right;'], 'tag' => 'td'],
                ],
                'options' => [
                    'style' => 'background-color:#FCF8E3; font-weight: bold;',
                ],
            ],
        ],
        'columns' => [
            [
                'label' => Yii::t('backend', ($groupBy === 'day') ? 'Date' : 'Period'),
                'attribute' => 'fromDate',
                'vAlign' => GridView::ALIGN_MIDDLE,
                'value' => function (AdvertStatisticSearch $advertStatisticSearch) use ($groupBy) {
                    // for day
                    if ($groupBy === 'day') {
                        return Yii::$app->formatter->asDate($advertStatisticSearch->fromDate, 'dd.MM.y');
                    }
                    
                    // for week, month
                    return Yii::$app->formatter->asDate($advertStatisticSearch->fromDate, 'dd.MM.y') . ' — '
                        . Yii::$app->formatter->asDate($advertStatisticSearch->toDate, 'dd.MM.y');
                },
            ],
            [
                'label' => Yii::t('backend', 'Clicks'),
                'attribute' => 'google_adwords_clicks',
                'hAlign' => GridView::ALIGN_RIGHT,
                'vAlign' => GridView::ALIGN_MIDDLE,
                'pageSummary' => function () use ($totals) {
                    return $totals['googleAdwordsClicks'];
                },
            ],
            [
                'label' => Yii::t('backend', 'Cost in USD'),
                'attribute' => 'google_adwords_cost',
                'format' => ['decimal', 2],
                'hAlign' => GridView::ALIGN_RIGHT,
                'vAlign' => GridView::ALIGN_MIDDLE,
                'contentOptions' => [
                    'class' => 'googleAdwordsCost',
                ],
                'pageSummary' => function () use ($totals) {
                    return Yii::$app->formatter->asCommaSeparatedFloat($totals['googleAdwordsCost']);
                },
            ],
            [
                'label' => Yii::t('backend', 'Goals Google Analytics'),
                'attribute' => 'google_adwords_goals_ga',
                'hAlign' => GridView::ALIGN_RIGHT,
                'vAlign' => GridView::ALIGN_MIDDLE,
                'pageSummary' => function () use ($totals) {
                    return $totals['googleAdwordsGoalsGa'];
                },
            ],
            [
                'label' => Yii::t('backend', 'Goals Yandex Metrika'),
                'attribute' => 'google_adwords_goals_ym',
                'hAlign' => GridView::ALIGN_RIGHT,
                'vAlign' => GridView::ALIGN_MIDDLE,
                'pageSummary' => function () use ($totals) {
                    return $totals['googleAdwordsGoalsYm'];
                },
            ],
            [
                'label' => Yii::t('backend', 'Cost goal in USD'),
                'attribute' => 'googleAdwordsCostGoal',
                'format' => ['decimal', 2],
                'hAlign' => GridView::ALIGN_RIGHT,
                'vAlign' => GridView::ALIGN_MIDDLE,
                'pageSummary' => function () use ($totals) {
                    return Yii::$app->formatter->asCommaSeparatedFloat($totals['googleAdwordsCostGoal']);
                },
            ],
            [
                'label' => Yii::t('backend', 'Clicks'),
                'attribute' => 'yandex_direct_clicks',
                'hAlign' => GridView::ALIGN_RIGHT,
                'vAlign' => GridView::ALIGN_MIDDLE,
                'pageSummary' => function () use ($totals) {
                    return $totals['yandexDirectClicks'];
                },
            ],
            [
                'label' => Yii::t('backend', 'Cost in USD'),
                'attribute' => 'yandex_direct_cost',
                'format' => ['decimal', 2],
                'hAlign' => GridView::ALIGN_RIGHT,
                'vAlign' => GridView::ALIGN_MIDDLE,
                'contentOptions' => [
                    'class' => 'yandexDirectCost',
                ],
                'pageSummary' => function () use ($totals) {
                    return Yii::$app->formatter->asCommaSeparatedFloat($totals['yandexDirectCost']);
                },
            ],
            [
                'label' => Yii::t('backend', 'Goals Google Analytics'),
                'attribute' => 'yandex_direct_goals_ga',
                'hAlign' => GridView::ALIGN_RIGHT,
                'vAlign' => GridView::ALIGN_MIDDLE,
                'pageSummary' => function () use ($totals) {
                    return $totals['yandexDirectGoalsGa'];
                },
            ],
            [
                'label' => Yii::t('backend', 'Goals Yandex Metrika'),
                'attribute' => 'yandex_direct_goals_ym',
                'hAlign' => GridView::ALIGN_RIGHT,
                'vAlign' => GridView::ALIGN_MIDDLE,
                'pageSummary' => function () use ($totals) {
                    return $totals['yandexDirectGoalsYm'];
                },
            ],
            [
                'label' => Yii::t('backend', 'Cost goal in USD'),
                'attribute' => 'yandexDirectCostGoal',
                'format' => ['decimal', 2],
                'hAlign' => GridView::ALIGN_RIGHT,
                'vAlign' => GridView::ALIGN_MIDDLE,
                'pageSummary' => function () use ($totals) {
                    return Yii::$app->formatter->asCommaSeparatedFloat($totals['yandexDirectCostGoal']);
                },
            ],
            [
                'label' => Yii::t('backend', 'Clicks'),
                'attribute' => 'instagram_clicks',
                'format' => 'raw',
                'hAlign' => GridView::ALIGN_RIGHT,
                'value' => function (AdvertStatistic $advertStatistic) {
                    return Html::textInput('instagram_clicks', $advertStatistic->instagram_clicks, [
                        'class' => 'form-control text-right',
                        'type' => 'number',
                        'min' => 0,
                        'data-id' => $advertStatistic->id,
                        'data-name' => 'instagram_clicks',
                    ]);
                },
                'pageSummary' => function () use ($totals) {
                    return $totals['instagramClicks'];
                },
            ],
            [
                'label' => Yii::t('backend', 'Cost in USD'),
                'attribute' => 'instagram_cost',
                'format' => ['decimal', 2],
                'format' => 'raw',
                'hAlign' => GridView::ALIGN_RIGHT,
                'value' => function (AdvertStatistic $advertStatistic) {
                    return Html::textInput('instagram_cost', $advertStatistic->instagram_cost, [
                        'class' => 'form-control text-right',
                        'type' => 'number',
                        'step' => 0.01,
                        'min' => 0,
                        'data-id' => $advertStatistic->id,
                        'data-name' => 'instagram_cost',
                    ]);
                },
                'pageSummary' => function () use ($totals) {
                    return Yii::$app->formatter->asCommaSeparatedFloat($totals['instagramCost']);
                },
            ],
            [
                'label' => Yii::t('backend', 'Goals Google Analytics'),
                'attribute' => 'instagram_goals_ga',
                'hAlign' => GridView::ALIGN_RIGHT,
                'vAlign' => GridView::ALIGN_MIDDLE,
                'pageSummary' => function () use ($totals) {
                    return $totals['instagramGoalsGa'];
                },
            ],
            [
                'label' => Yii::t('backend', 'Goals Yandex Metrika'),
                'attribute' => 'instagram_goals_ym',
                'hAlign' => GridView::ALIGN_RIGHT,
                'vAlign' => GridView::ALIGN_MIDDLE,
                'pageSummary' => function () use ($totals) {
                    return $totals['instagramGoalsYm'];
                },
            ],
            [
                'label' => Yii::t('backend', 'Cost goal in USD'),
                'attribute' => 'instagramCostGoal',
                'format' => ['decimal', 2],
                'hAlign' => GridView::ALIGN_RIGHT,
                'vAlign' => GridView::ALIGN_MIDDLE,
                'contentOptions' => [
                    'class' => 'instagramCostGoal',
                ],
                'pageSummary' => function () use ($totals) {
                    return Yii::$app->formatter->asCommaSeparatedFloat($totals['instagramCostGoal']);
                },
            ],
            [
                'label' => Yii::t('backend', 'Summary cost in USD'),
                'attribute' => 'summaryCost',
                'format' => ['decimal', 2],
                'hAlign' => GridView::ALIGN_RIGHT,
                'vAlign' => GridView::ALIGN_MIDDLE,
                'contentOptions' => [
                    'class' => 'summaryCost',
                ],
                'pageSummary' => function () use ($totals) {
                    return Yii::$app->formatter->asCommaSeparatedFloat($totals['summaryCost']);
                },
            ],
        ],
    ]); ?>
</div>
