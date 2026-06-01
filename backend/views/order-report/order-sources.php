<?php
use kartik\grid\GridView;
use yii\helpers\Html;
use backend\assets\DateRangePickerAsset;
use backend\assets\UriJsAsset;

DateRangePickerAsset::register($this);
UriJsAsset::register($this);

$this->title = 'Отчёт по источникам заказов';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="advert-statistic-index">
    <p>
        <div class="btn-group">
            <div id="report-range" class="btn btn-default btn-sm">
                <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>&nbsp;
                <span><!-- ex.: 5 декабря 2017 г. — 3 января 2018 г. --></span>
            </div>

            <?= Html::a('<i class="fa fa-times"></i>', [
                    'order-report/source',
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

<?php

echo GridView::widget([
    'dataProvider' => $dataProvider,
    'showPageSummary' => true,
    'columns' => [
        [
            'attribute' => 'name',
            'label' => 'Источник',
        ],
        [
            'attribute' => 'orderCount',
            'label' => 'Кол-во заказов',
            'pageSummary' => function () use ($totals) {
                return $totals['orderCount'];
            },
        ],
        [
            'attribute' => 'orderCost',
            'label' => 'Сумма заказов',
            'value' => function ($model) {
                return Yii::$app->formatter->asCurrency($model->orderCost, 'USD');
            },
            'pageSummary' => function () use ($totals) {
                return Yii::$app->formatter->asCurrency($totals['orderCost'], 'USD');
            },
        ],
        [
            'attribute' => 'averageCheck',
            'label' => 'Средний чек',
            'value' => function ($model) {
                return Yii::$app->formatter->asCurrency($model->averageCheck, 'USD');
            },
            'pageSummary' => function () use ($totals) {
                return Yii::$app->formatter->asCurrency($totals['averageCheck'], 'USD');
            },
        ],
    ]
]); ?>
</div>