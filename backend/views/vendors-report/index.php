<?php

/** @var $this \yii\web\View */

use backend\assets\BackendAsset;
use backend\assets\DateRangePickerAsset;
use backend\assets\UriJsAsset;
use common\models\Order;
use kartik\grid\GridView;
use yii\helpers\Html;

/** @var $searchModel \backend\models\search\VendorsReportSearch */
/** @var $dataProvider \yii\data\ActiveDataProvider */
/** @var $totals array */

DateRangePickerAsset::register($this);
UriJsAsset::register($this);

$this->title = 'Отчёт по наличию у поставщика';
$this->params['breadcrumbs'][] = $this->title;

$this->registerCssFile(appendTimestamp('/css/vendors-report-index.css'), [
    'depends' => BackendAsset::class
]);
?>
<div class="VendorsReportIndex">
    <p>
        <div class="btn-group">
            <div id="report-range" class="btn btn-default btn-sm">
                <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>&nbsp;
                <span><!-- ex.: 5 декабря 2017 г. — 3 января 2018 г. --></span>
            </div>
            
            <?= Html::a('<i class="fa fa-times"></i>', [
                'vendors-report/index',
                'startDate' => '2017-01-01',
                'endDate' => date('Y-m-d'),
            ] + \Yii::$app->request->queryParams, [
                'id' => 'vendors-report',
                'class' => 'btn btn-default btn-sm',
                'data-toggle' => 'tooltip',
                'title' => 'Сбросить период',
            ]) ?>
        </div>
    </p>
    
    <?php try {
        echo GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'showPageSummary' => true,
            'striped' => false,
            'afterHeader' => [
                [
                    'columns' => [
                        ['content' => '', 'tag' => 'td'],
                        ['content' => '', 'tag' => 'td'],
                        ['content' => '', 'tag' => 'td'],
                        ['content' => $totals['sumOrderedProductsCount'], 'tag' => 'td', 'options' => ['class' => 'text-right']],
                        ['content' => $totals['sumNotAvailableProductsCount'], 'tag' => 'td', 'options' => ['class' => 'text-right']],
                        ['content' => Yii::$app->formatter->asPercent($totals['aroundNotAvailableSupplierCoefficient']), 'tag' => 'td', 'options' => ['class' => 'text-right']],
                        ['content' => $totals['sumSentOrderProductsCount'], 'tag' => 'td', 'options' => ['class' => 'text-right']],
                        [
                            'content' => Yii::$app->formatter->asCurrency($totals['sumCostOrderedProducts'], 'USD'),
                            'tag' => 'td',
                            'options' => ['class' => 'text-right']
                        ],
                        [
                            'content' => Yii::$app->formatter->asCurrency($totals['sumPurchasePrice'], 'USD'),
                            'tag' => 'td',
                            'options' => ['class' => 'text-right']
                        ],
                        ['content' => Yii::$app->formatter->asCurrency($totals['sumMargin'], 'USD'), 'tag' => 'td', 'options' => ['class' => 'text-right']],
                        ['content' => Yii::$app->formatter->asPercent($totals['sumMarginality'], 1), 'tag' => 'td', 'options' => ['class' => 'text-right']],
                        ['content' => Yii::$app->formatter->asCurrency($totals['sumAdvertisingCosts'], 'USD'), 'tag' => 'td', 'options' => ['class' => 'text-right']],
                        ['content' => Yii::$app->formatter->asCurrency($totals['sumMarginWithoutAdvertingCost'], 'USD'), 'tag' => 'td', 'options' => ['class' => 'text-right']],
                    ],
                    'options' => [
                        'class' => 'table-summary-row',
                    ],
                ],
            ],
            'rowOptions' => function ($model) {
                if ($model->status == 0) {
                    return [
                        'style' => 'color: rgba(0,0,0,.38);',
                    ];
                }
            },
            'columns' => [
                [
                    'class' => '\kartik\grid\SerialColumn'
                ],
                [
                    'label' => 'Id поставщика',
                    'attribute' => 'vendorId',
                ],
                [
                    'label' => 'Название',
                    'attribute' => 'name',
                    'format' => 'raw',
                    'value' => function ($model) {
                        return Html::a($model->name, ['vendor/view', 'id' => $model->vendorId])
                            . Html::a(' <i class="fa fa-pencil"></i>', ['vendor/update', 'id' => $model->vendorId]);
                    },
                ],
                [
                    'label' => 'Заказано товаров',
                    'attribute' => 'orderedProductsCount',
                    'pageSummary' => function () use ($totals) {
                        return $totals['sumOrderedProductsCount'];
                    },
                    'hAlign' => 'right'
                ],
                [
                    'label' => 'Отсутствует у поставщика',
                    'attribute' => 'notAvailableProductsCount',
                    'pageSummary' => function () use ($totals) {
                        return $totals['sumNotAvailableProductsCount'];
                    },
                    'hAlign' => 'right'
                ],
                [
                    'label' => 'Коэффициент отсутствия у поставщика',
                    'attribute' => 'notAvailableSupplierCoefficient',
                    'format' => ['percent', 1],
                    'pageSummary' => function () use ($totals) {
                        return Yii::$app->formatter->asPercent($totals['aroundNotAvailableSupplierCoefficient']);
                    },
                    'hAlign' => 'right'
                ],
                [
                    'label' => 'Отправлено товаров',
                    'attribute' => 'sentOrderProductsCount',
                    'pageSummary' => function () use ($totals) {
                        return $totals['sumSentOrderProductsCount'];
                    },
                    'hAlign' => 'right'
                ],
                [
                    'label' => 'Сумма отправленных товаров',
                    'attribute' => 'costOrderedProducts',
                    'format' => ['currency', 'USD'],
                    'pageSummary' => function () use ($totals) {
                        return Yii::$app->formatter->asCurrency($totals['sumCostOrderedProducts'], 'USD');
                    },
                    'hAlign' => 'right'
                ],
                [
                    'label' => 'Закупочная цена',
                    'attribute' => 'purchasePrice',
                    'format' => ['currency', 'USD'],
                    'pageSummary' => function () use ($totals) {
                        return Yii::$app->formatter->asCurrency($totals['sumPurchasePrice'], 'USD');
                    },
                    'hAlign' => 'right'
                ],
                [
                    'label' => 'Маржа',
                    'attribute' => 'margin',
                    'format' => ['currency', 'USD'],
                    'pageSummary' => function () use ($totals) {
                        return Yii::$app->formatter->asCurrency($totals['sumMargin'], 'USD');
                    },
                    'hAlign' => 'right'
                ],
                [
                    'label' => 'Маржинальность',
                    'attribute' => 'marginality',
                    'format' => ['percent', 1],
                    'pageSummary' => function () use ($totals) {
                        return Yii::$app->formatter->asPercent($totals['sumMarginality'], 1);
                    },
                    'hAlign' => 'right'
                ],
                [
                    'label' => 'Затраты на рекламу',
                    'attribute' => 'advertisingCosts',
                    'format' => ['currency', 'USD'],
                    'pageSummary' => function () use ($totals) {
                        return Yii::$app->formatter->asCurrency($totals['sumAdvertisingCosts'], 'USD');
                    },
                    'hAlign' => 'right'
                ],
                [
                    'label' => 'Маржа за вычетом рекламы',
                    'attribute' => 'marginWithoutAdvertingCost',
                    'format' => ['currency', 'USD'],
                    'pageSummary' => function () use ($totals) {
                        return Yii::$app->formatter->asCurrency($totals['sumMarginWithoutAdvertingCost'], 'USD');
                    },
                    'hAlign' => 'right'
                ],
            ],
        ]);
    } catch (\yii\base\InvalidConfigException $e) {
    } ?>
</div>
