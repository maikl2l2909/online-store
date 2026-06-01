<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use backend\assets\DateRangePickerAsset;
use backend\assets\UriJsAsset;

DateRangePickerAsset::register($this);
UriJsAsset::register($this);

$this->title = Yii::t('backend', 'Order statistic');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="order-statistic">
    
    <h1><?= Html::encode($this->title) ?></h1>
    
    <p>
        <div class="btn-group">
            <?php foreach (['day' => 'По дням', 'week' => 'По неделям', 'month' => 'По месяцам'] as $groupName => $groupText) {
                $buttonClass = 'btn btn-default btn-sm';
                
                if ($groupBy === $groupName) {
                    $buttonClass .= ' active';
                }
                
                echo Html::a(
                    $groupText,
                    [
                        'order-statistic/index',
                        'groupBy' => $groupName,
                        'startDate' => $startDate,
                        'endDate' => $endDate,
                    ],
                    [
                        'class' => $buttonClass,
                    ]
                );
            } ?>
        </div>
        
        <div class="btn-group">
            <div id="report-range" class="btn btn-default btn-sm">
                <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>&nbsp;
                <span><!-- ex.: 5 декабря 2017 г. — 3 января 2018 г. --></span>
            </div>
            
            <?= Html::a('<i class="fa fa-times"></i>', [
                'order-statistic/index',
                'startDate' => '2017-09-09',
                'endDate' => date('Y-m-d'),
            ] + Yii::$app->request->queryParams, [
                'id' => 'report-range-reset',
                'class' => 'btn btn-default btn-sm',
                'data-toggle' => 'tooltip',
                'title' => 'Сбросить период',
            ]) ?>
        </div>
    </p>
    
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'summary' => false,
        'showPageSummary' => true,
        'showHeader' => true,
        'afterHeader' => [
                [
                    'columns' => [

                        [
                            'content' => Yii::$app->formatter->asDecimal($totalMap['visits'], ' '),
                            'options' => ['style' => 'text-align:right;', 'colspan' => '2'],
                        ],
                        [
                            'content' => $totalMap['orders_count'],
                            'options' => ['style' => 'text-align:right;'],
                        ],
                        [
                            'content' => $totalMap['orders_sent_count'],
                            'options' => ['style' => 'text-align:right;'],
                        ],
                        [
                            'content' => Yii::$app->formatter->asCurrency($totalMap['cost_price_products'], 'USD'),
                            'options' => ['style' => 'text-align:right;'],
                        ],
                        [
                            'content' => Yii::$app->formatter->asCurrency($totalMap['cost_orders'], 'USD'),
                            'options' => ['style' => 'text-align:right;'],
                        ],
                        [
                            'content' => Yii::$app->formatter->asCurrency($totalMap['cost_difference'], 'USD'),
                            'options' => ['style' => 'text-align:right;'],
                        ],
                        [
                            'content' => Yii::$app->formatter->asCurrency($totalMap['margin_from_order'], 'USD'),
                            'options' => ['style' => 'text-align:right;'],
                        ],
                        [
                            'content' => Yii::$app->formatter->asCurrency($totalMap['margin_from_sent_order'], 'USD'),
                            'options' => ['style' => 'text-align:right;'],
                        ],
                        [
                            'content' => Yii::$app->formatter->asPercent($totalMap['visits_to_orders'], 2),
                            'options' => ['style' => 'text-align:right;'],
                        ],
                        [
                            'content' => Yii::$app->formatter->asPercent($totalMap['orders_to_sent_orders'], 2),
                            'options' => ['style' => 'text-align:right;'],
                        ],
                        [
                            'content' => Yii::$app->formatter->asPercent($totalMap['visits_to_sent_orders'], 2),
                            'options' => ['style' => 'text-align:right;'],
                        ],
                    ],
                    'options' => [
                            'style' => 'background-color:#FCF8E3',
                    ],
                ],

        ],
        'columns' => [
            [
                'label' => Yii::t('backend', 'Period'),
                'attribute' => 'id',
                'value' => function ($row) use ($groupBy) {
                    // for day
                    if ($groupBy === 'day') {
                        return Yii::$app->formatter->asDate($row['from'], 'dd.MM.y');
                    }
                    
                    // for week, month
                    return Yii::$app->formatter->asDate($row['from'], 'dd.MM.y') . ' — '
                        . Yii::$app->formatter->asDate($row['to'], 'dd.MM.y');
                },
            ],
            [
                'label' => Yii::t('backend', 'Visits'),
                'attribute' => 'visits',
                'format' => ['decimal', ' '],
                'hAlign' => GridView::ALIGN_RIGHT,
                'pageSummary' => true,
                'pageSummary' => function () use ($totalMap) {
                    return Yii::$app->formatter->asDecimal($totalMap['visits'], ' ');
                },
            ],
            [
                'label' => Yii::t('backend', 'Orders count') . ' (Lead)',
                'attribute' => 'orders_count',
                'hAlign' => GridView::ALIGN_RIGHT,
                'pageSummary' => function () use ($totalMap) {
                    return $totalMap['orders_count'];
                },
            ],
            [
                'label' => Yii::t('backend', 'Orders sent count'),
                'attribute' => 'orders_sent_count',
                'hAlign' => GridView::ALIGN_RIGHT,
                'pageSummary' => function () use ($totalMap) {
                    return $totalMap['orders_sent_count'];
                },
            ],
            [
                'label' => Yii::t('backend', 'Cost price products'),
                'attribute' => 'cost_price_products',
                'format' => ['currency', 'USD'],
                'hAlign' => GridView::ALIGN_RIGHT,
                'pageSummary' => function () use ($totalMap) {
                    return Yii::$app->formatter->asCurrency($totalMap['cost_price_products'], 'USD');
                },
            ],
            [
                'label' => Yii::t('backend', 'Cost orders'),
                'attribute' => 'cost_orders',
                'format' => ['currency', 'USD'],
                'hAlign' => GridView::ALIGN_RIGHT,
                'pageSummary' => function () use ($totalMap) {
                    return Yii::$app->formatter->asCurrency($totalMap['cost_orders'], 'USD');
                },
            ],
            [
                'label' => Yii::t('backend', 'Cost difference'),
                'attribute' => 'cost_difference',
                'format' => ['currency', 'USD'],
                'hAlign' => GridView::ALIGN_RIGHT,
                'pageSummary' => function () use ($totalMap) {
                    return Yii::$app->formatter->asCurrency($totalMap['cost_difference'], 'USD');
                },
            ],
            [
                'label' => Yii::t('backend', 'Margin from order'),
                'attribute' => 'margin_from_order',
                'format' => ['currency', 'USD'],
                'hAlign' => GridView::ALIGN_RIGHT,
                'pageSummary' => function () use ($totalMap) {
                    return Yii::$app->formatter->asCurrency($totalMap['margin_from_order'], 'USD');
                },
            ],
            [
                'label' => Yii::t('backend', 'Margin from sent order'),
                'attribute' => 'margin_from_sent_order',
                'format' => ['currency', 'USD'],
                'hAlign' => GridView::ALIGN_RIGHT,
                'pageSummary' => function () use ($totalMap) {
                    return Yii::$app->formatter->asCurrency($totalMap['margin_from_sent_order'], 'USD');
                },
            ],
            [
                'label' => Yii::t('backend', 'Visits to orders'),
                'attribute' => 'visits_to_orders',
                'format' => ['percent', 2],
                'hAlign' => GridView::ALIGN_RIGHT,
                'pageSummary' => function () use ($totalMap) {
                    return Yii::$app->formatter->asPercent($totalMap['visits_to_orders'], 2);
                },
            ],     
            [
                'label' => Yii::t('backend', 'Orders to sent orders'),
                'attribute' => 'orders_to_sent_orders',
                'format' => ['percent', 2],
                'hAlign' => GridView::ALIGN_RIGHT,
                'pageSummary' => function () use ($totalMap) {
                    return Yii::$app->formatter->asPercent($totalMap['orders_to_sent_orders'], 2);
                },
            ],
            [
                'label' => Yii::t('backend', 'Visits to sent orders'),
                'attribute' => 'visits_to_sent_orders',
                'format' => ['percent', 2],
                'hAlign' => GridView::ALIGN_RIGHT,
                'pageSummary' => function () use ($totalMap) {
                    return Yii::$app->formatter->asPercent($totalMap['visits_to_sent_orders'], 2);
                },
            ],
        ],
    ]); ?>
</div>
