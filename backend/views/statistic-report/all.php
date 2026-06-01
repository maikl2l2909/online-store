<?php
$this->title = 'Отчёт по заказам';
$this->params['breadcrumbs'][] = $this->title;

$totals = [];

foreach (array_keys($dataProvider->sort->attributes) as $key) {
    $totals[$key] = @array_sum(array_column($dataProvider->getModels(), $key));
}

$totals['conversionCost'] = $totals['advertCost'] / $totals['conversion'];
$totals['goalsCost'] = $totals['advertCost'] / $totals['ordersCount'];

$afterHeaderOrFooter = [
    [
        'columns' => [
            [/*...*/],
            ['content' => \Yii::$app->formatter->asInteger($totals['clicks']), 'options' => ['class' => 'text-right columnFixWidth']],
            ['content' => \Yii::$app->formatter->asInteger($totals['conversion']), 'options' => ['class' => 'text-right columnFixWidth']],
            ['content' => \Yii::$app->formatter->asDecimal($totals['advertCost'], 2), 'options' => ['class' => 'text-right columnFixWidth']],
            ['content' => \Yii::$app->formatter->asDecimal($totals['conversionCost'], 2), 'options' => ['class' => 'text-right columnFixWidth']],
            ['content' => \Yii::$app->formatter->asInteger($totals['ordersCount']), 'options' => ['class' => 'text-right columnFixWidth']],
            ['content' => \Yii::$app->formatter->asDecimal($totals['goalsCost'], 2), 'options' => ['class' => 'text-right columnFixWidth']],
            ['content' => \Yii::$app->formatter->asDecimal($totals['ordersPrimeCost'], 2), 'options' => ['class' => 'text-right columnFixWidth']],
            ['content' => \Yii::$app->formatter->asDecimal($totals['ordersCost'], 2), 'options' => ['class' => 'text-right columnFixWidth']],
        ],
        'options' => [
            'class' => 'warning',
        ],
    ],
];

$this->registerCss('.table-bordered > thead > tr > th { border-bottom-width: 0; }');
$this->registerCss('tr.kv-table-footer { display: none; ');
$this->registerCss('.columnFixWidth { width: 155px; ');
?>
<div class="StatisticReportAll">
    <!-- /Search -->
    <?= $this->render('_search', [
        'searchForm' => $searchForm,
        'formAction' => ['all'],
    ]); ?>
    <!-- ./Search -->
    
    <!-- /Table -->
    <?= \kartik\grid\GridView::widget([
        'dataProvider' => $dataProvider,
        'resizableColumns' => false,
        'summary' => false,
        'showFooter' => true,
        'afterHeader' => $afterHeaderOrFooter,
        'afterFooter' => $afterHeaderOrFooter,
        'columns' => [
            [
                'label' => ('day' === $searchForm->groupBy)
                    ? 'Дата'
                    : 'Период',
                'attribute' => 'startDate',
                'value' => function ($row) use ($searchForm) {
                    return (new \backend\helpers\StatisticReportHelper)
                        ->formatDateOrPeriod($searchForm, $row)
                    ;
                },
            ],
            [
                'label' => 'Клики',
                'format' => ['integer'],
                'attribute' => 'clicks',
                'hAlign' => \kartik\grid\GridView::ALIGN_RIGHT,
            ],
            [
                'label' => 'Конверсия, (Lead)',
                'format' => ['integer'],
                'attribute' => 'conversion',
                'hAlign' => \kartik\grid\GridView::ALIGN_RIGHT,
            ],
            [
                'label' => 'Стоимость рекламы',
                'format' => ['decimal', 2],
                'attribute' => 'advertCost',
                'hAlign' => \kartik\grid\GridView::ALIGN_RIGHT,
            ],
            [
                'label' => 'Стоимость конверсии, (CPL)',
                'format' => ['decimal', 2],
                'attribute' => 'conversionCost',
                'hAlign' => \kartik\grid\GridView::ALIGN_RIGHT,
            ],
            [
                'label' => 'Заказы',
                'format' => ['integer'],
                'attribute' => 'ordersCount',
                'hAlign' => \kartik\grid\GridView::ALIGN_RIGHT,
            ],
            [
                'label' => 'Стоимость цели, (CPO)',
                'format' => ['decimal', 2],
                'attribute' => 'goalsCost',
                'hAlign' => \kartik\grid\GridView::ALIGN_RIGHT,
            ],
            [
                'label' => 'Себестоимость заказов',
                'format' => ['decimal', 2],
                'attribute' => 'ordersPrimeCost',
                'hAlign' => \kartik\grid\GridView::ALIGN_RIGHT,
            ],
            [
                'label' => 'Стоимость заказов',
                'format' => ['decimal', 2],
                'attribute' => 'ordersCost',
                'hAlign' => \kartik\grid\GridView::ALIGN_RIGHT,
            ],
        ],
    ]); ?>
    <!-- ./Table -->
</div>
