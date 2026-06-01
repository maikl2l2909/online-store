<?php
use yii\helpers\Html;
use kartik\grid\GridView;
use backend\assets\DateRangePickerAsset;
use backend\assets\UriJsAsset;

DateRangePickerAsset::register($this);
UriJsAsset::register($this);

$this->title = Yii::t('backend', 'Sent orders');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="order-statistic">
    <p>
        <div class="btn-group">
            <?php foreach (['day' => 'По дням', 'week' => 'По неделям', 'month' => 'По месяцам'] as $groupName => $groupText) {
                $buttonClass = 'btn btn-default btn-sm';
                
                if ($groupBy === $groupName) {
                    $buttonClass .= ' active';
                }
                
                echo Html::a($groupText, [
                    'sent-orders/index',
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
                'sent-orders/index',
                'startDate' => '2018-05-01',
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
        'columns' => [
            [
                'label' => Yii::t('backend', $groupBy === 'day' ? 'Date' : 'Period'),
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
                'label' => Yii::t('backend', 'Sent orders count'),
                'attribute' => 'ordersCount',
                'hAlign' => GridView::ALIGN_RIGHT,
            ],
            [
                'label' => Yii::t('backend', 'Sent orders cost'),
                'attribute' => 'ordersCost',
                'hAlign' => GridView::ALIGN_RIGHT,
                'format' => ['currency', 'USD'],
            ],
            [
                'label' => Yii::t('backend', 'Avg time before orders sent'),
                'attribute' => 'avgTimeDiff',
                'hAlign' => GridView::ALIGN_RIGHT,
                'value' => function ($row) {
                    $duratedValue = Yii::$app->formatter->asDuration($row['avgTimeDiff'] ?? 0);
                    return preg_replace('~(,\s+)*\d+ (секунд.*)~', null, $duratedValue);
                },
            ],
        ],
    ]); ?>
</div>
