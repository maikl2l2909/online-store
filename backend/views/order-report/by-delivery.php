<?php
use kartik\grid\GridView;
use backend\assets\DateRangePickerAsset;
use backend\assets\UriJsAsset;

/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $searchModel \backend\models\search\OrderReportByDeliverySearch */
/* @var $deliveryMethods array*/

DateRangePickerAsset::register($this);
UriJsAsset::register($this);
?>

<h1>По способам доставки</h1>

    <p>
        <div class="btn-group">
            <div id="report-range" class="btn btn-default btn-sm">
                <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>&nbsp;
                <span><!-- ex.: 5 декабря 2017 г. — 3 января 2018 г. --></span>
            </div>

            <?= \yii\helpers\Html::a('<i class="fa fa-times"></i>', [
                    'order-report/by-delivery',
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
    'filterModel' => $searchModel,
    'showPageSummary' => true,
    'columns' => [
        [
            'attribute' => 'delivery_id',
            'label' => 'Способ доставки',
            'value' => function (\common\models\Order $model) {
                return $model->delivery ? $model->delivery->name : null;
            },
            'filter' => $deliveryMethods,
        ],
        [
            'label' => 'Страна',
            'attribute' => 'deliveryCountry',
            'value' => function (\common\models\Order $model) {
                return ($model->delivery ? \common\enums\Country::getNameById($model->delivery->country) : null);
            },
            'filter' => \common\enums\Country::getAll(),
        ],
        [
            'attribute' => 'orderCount',
            'label' => 'Заказы',
            'headerOptions' => ['style' => 'text-align: right'],
            'contentOptions' => ['style' => 'text-align: right'],
            'pageSummary' => function () use ($totals) {
                return $totals['orderCount'];
            },
            'pageSummaryOptions' => ['style' => 'text-align: right'],
        ],
        [
            'attribute' => 'orderCost',
            'label' => 'Стоимость заказов',
            'headerOptions' => ['style' => 'text-align: right'],
            'contentOptions' => ['style' => 'text-align: right'],
            'value' => function ($model) {
                return Yii::$app->formatter->asCurrency($model->orderCost, 'USD');
            },
            'pageSummary' => function () use ($totals) {
                return Yii::$app->formatter->asCurrency($totals['orderCost'], 'USD');
            },
            'pageSummaryOptions' => ['style' => 'text-align: right'],
        ],
        [
            'attribute' => 'averageCheck',
            'label' => 'Средний чек',
            'headerOptions' => ['style' => 'text-align: right'],
            'contentOptions' => ['style' => 'text-align: right'],
            'value' => function ($model) {
                return Yii::$app->formatter->asCurrency($model->averageCheck, 'USD');
            },
        ],
        [
            'attribute' => 'averageOrderProduct',
            'label' => 'Среднее кол-во ед. в заказе',
            'headerOptions' => ['style' => 'text-align: right'],
            'contentOptions' => ['style' => 'text-align: right'],
            'value' => function (\common\models\Order $model) {
                return Yii::$app->formatter->asDecimal($model->averageOrderProduct, 2);
            }
        ],
    ]
]);