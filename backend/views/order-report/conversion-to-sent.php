<?php
use kartik\grid\GridView;
use backend\assets\DateRangePickerAsset;
use backend\assets\UriJsAsset;

/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $searchModel \backend\models\search\OrderReportByDeliverySearch */
/* @var $deliveryMethods array*/

DateRangePickerAsset::register($this);
UriJsAsset::register($this);

$this->title = 'Конверсия в отправленные';
?>

    <h1>Отчёт «Конверсия в отправленные»</h1>

    <p>
        <div class="btn-group">
            <div id="report-range" class="btn btn-default btn-sm">
                <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>&nbsp;
                <span><!-- ex.: 5 декабря 2017 г. — 3 января 2018 г. --></span>
            </div>

            <?= \yii\helpers\Html::a('<i class="fa fa-times"></i>', [
                    'order-report/conversion-to-sent',
                    'startDate' => $startDate,
                    'endDate' => $endDate,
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
    //'filterModel' => $searchModel,
    'showPageSummary' => true,
    'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => 0],
    'afterHeader' => [
        [
            'columns' => [
                ['content' => '', 'tag' => 'td'],
                ['content' => $totals['madeOrders'], 'tag' => 'td'],
                ['content' => $totals['notSentOrders'], 'tag' => 'td'],
                ['content' => $totals['archiveOrders'], 'tag' => 'td'],
                ['content' => Yii::$app->formatter->asPercent($totals['CV1']), 'tag' => 'td'],
                ['content' => $totals['sentOrders'], 'tag' => 'td'],
            ],
            'options' => [
                'style' => 'font-weight: bold;',
                'class' => 'warning',
            ],
        ],
    ],
    'columns' => [
        [
            'attribute' => 'created_at',
            'label' => 'Дата',
            'format' => 'date'
        ],
        [
            'attribute' => 'madeOrders',
            'label' => 'Оформлены',
            'pageSummary' => function () use ($totals) {
                return $totals['madeOrders'];
            },
        ],
        [
            'attribute' => 'notSentOrders',
            'label' => 'Не отправлены',
            'pageSummary' => function () use ($totals) {
                return $totals['notSentOrders'];
            },
        ],
        [
            'attribute' => 'archiveOrders',
            'label' => 'Архив',
            'pageSummary' => function () use ($totals) {
                return $totals['archiveOrders'];
            },
        ],
        [
            'attribute' => 'CV1',
            'value' => function ($model) {
                return  $model->CV1 ? Yii::$app->formatter->asPercent($model->CV1) : null;
            },
            'pageSummary' => function () use ($totals) {
                return Yii::$app->formatter->asPercent($totals['CV1']);
            },
        ],
        [
            'attribute' => 'sentOrders',
            'label' => 'Отправлены',
            'pageSummary' => function () use ($totals) {
                return $totals['sentOrders'];
            },
        ],
    ]
]);