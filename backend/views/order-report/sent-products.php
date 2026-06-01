<?php

use backend\assets\BackendAsset;
use kartik\grid\GridView;
use kartik\date\DatePicker;

/* @var $this yii\web\View */
/* @var $searchModel \backend\models\search\ProductsSentSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Отправленные товары';
$this->params['breadcrumbs'][] = $this->title;

?>

<!-- /Search -->
<div class="city-report-search">
    <?php $form = \yii\widgets\ActiveForm::begin(['action' => ['sent-products'], 'method' => 'get']); ?>
    <div class="container-fluid" style="margin: 0 -15px;">
        <div class="row">
            <div class="col-md-3">
                <?= $form
                    ->field($searchModel, 'groupBy')
                    ->label('Режим группировки')
                    ->dropDownList(['day' => 'По дням', 'week' => 'По неделям', 'month' => 'По месяцам'])
                ?>
            </div>
            <div class="col-md-3">
                <?= $form
                    ->field($searchModel, 'startDate')
                    ->label('Начало периода')
                    ->widget(DatePicker::class, [
                        'type' => DatePicker::TYPE_INPUT,
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'yyyy-mm-dd',
                            'todayHighlight' => true,
                        ],
                    ])
                ?>
            </div>
            <div class="col-md-3">
                <?= $form
                    ->field($searchModel, 'endDate')
                    ->label('Конец периода')
                    ->widget(DatePicker::class, [
                        'type' => DatePicker::TYPE_INPUT,
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'yyyy-mm-dd',
                            'todayHighlight' => true,
                        ],
                    ])
                ?>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <?= \yii\helpers\Html::submitButton('Показать', ['class' => 'btn btn-primary']) ?>
                </div>
            </div>
        </div>
    </div>
    <?php \yii\widgets\ActiveForm::end(); ?>
</div>
<!-- ./Search -->

<div class="invoice-index">

    <?php
    echo GridView::widget([
        'dataProvider' => $dataProvider,
        'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => 0],
        'showHeader' => true,
        'showPageSummary' => true,
        'afterHeader' => [
            [
                'columns' => [
                    ['content' => '', 'tag' => 'td'],
                    ['content' => $totals['countSentProductsSale'], 'tag' => 'td'],
                    ['content' => $totals['sumPriceFinalSale'], 'tag' => 'td'],
                    ['content' => $totals['sumManufacturerPriceSale'], 'tag' => 'td'],
                    ['content' => $totals['countSentProductsNotSale'], 'tag' => 'td'],
                    ['content' => $totals['sumPriceFinalNotSale'], 'tag' => 'td'],
                    ['content' => $totals['sumManufacturerPriceNotSale'], 'tag' => 'td'],
                ],
                'options' => [
                    'style' => 'background-color:#FCF8E3; font-weight: bold;',
                ],
            ],
        ],
        'columns' => [
            [
                'label' => ($searchModel->groupBy === 'day') ? 'Дата' : 'Период',
                'attribute' => 'startDate',
                'value' => function ($model) use ($searchModel) {
                    // for day
                    if ($searchModel->groupBy === 'day') {
                        return Yii::$app->formatter->asDate($model['startDate'], 'dd.MM.y');
                    }

                    // for week, month
                    return Yii::$app->formatter->asDate($model['startDate'], 'dd.MM.y') . ' — '
                        . Yii::$app->formatter->asDate($model['endDate'], 'dd.MM.y');
                },
            ],
            [
                'label' => 'Кол-во отпр. по распродаже',
                'attribute' => 'countSentProductsSale',
                'pageSummary' => function () use ($totals) {
                    return $totals['countSentProductsSale'];
                },
            ],
            [
                'label' => 'Закуп. стоим. тов. по распродаже, $',
                'attribute' => 'sumManufacturerPriceSale',
                'pageSummary' => function () use ($totals) {
                    return $totals['sumManufacturerPriceSale'];
                },
            ],
            [
                'label' => 'Стоимость тов. по распродаже, $',
                'attribute' => 'sumPriceFinalSale',
                'pageSummary' => function () use ($totals) {
                    return $totals['sumPriceFinalSale'];
                },
            ],
            [
                'label' => 'Кол-во остальных товаров',
                'attribute' => 'countSentProductsNotSale',
                'pageSummary' => function () use ($totals) {
                    return $totals['countSentProductsNotSale'];
                },
            ],
            [
                'label' => 'Закуп. стоим. остльнх. товаров, $',
                'attribute' => 'sumManufacturerPriceNotSale',
                'pageSummary' => function () use ($totals) {
                    return $totals['sumManufacturerPriceNotSale'];
                },
            ],
            [
                'label' => 'Стоимость остльнх. товаров, $',
                'attribute' => 'sumPriceFinalNotSale',
                'pageSummary' => function () use ($totals) {
                    return $totals['sumPriceFinalNotSale'];
                },
            ],
        ],
    ]);
    ?>

</div>
