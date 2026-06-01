<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use kartik\date\DatePicker;
use common\models\{Order, Delivery, Payment, OrderStatus};
use yii\bootstrap\ActiveForm;
use backend\assets\DateRangePickerAsset;
use backend\assets\UriJsAsset;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\OrderSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

DateRangePickerAsset::register($this);
UriJsAsset::register($this);

$this->title = Yii::t('backend', 'Orders');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="order-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?php //echo Html::a(Yii::t('backend', 'Create Order'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php $form = ActiveForm::begin([
        'action' => ['relevant'],
        'method' => 'get',
        'options' => ['class' => 'form-inline'],
    ]); ?>

    <?php echo $form->field($model, 'orderStatusType')->checkboxList($orderStatuses, ['class' => 'statusCheckboxContainer'])->label(false) ?>

    <?= Html::button('Все', ['class' => 'btn btn-default btn-xs', 'id' => 'allStatusBtn']) ?>

    <?= Html::submitButton('Найти', ['class' => 'btn btn-default btn-xs']) ?>

    <?= Html::a('Сбросить все фильтры', '/order/relevant' ,['class' => 'btn btn-info btn-xs', 'style' => 'margin-left:20px;']); ?>

    <?php ActiveForm::end(); ?>
    
    <p>
        <div id="report-range" class="btn btn-default btn-xs">
            <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>&nbsp;
            <span><!-- ex.: 5 декабря 2017 г. — 3 января 2018 г. --></span>
        </div>
    </p>
    
    <?php echo GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'showPageSummary' => true,
        'showHeader' => true,
        'afterHeader' => [
            [
                'columns' => [
                    ['content' => ''],
                    ['content' => ''],
                    ['content' => ''],
                    ['content' => $totals['productCount'], 'options' => ['style' => 'text-align:right;']],
                    ['content' => Yii::$app->formatter->asCommaSeparatedFloat($totals['orderPrimeCost']), 'options' => ['style' => 'text-align:right;']],
                    ['content' => Yii::$app->formatter->asCommaSeparatedFloat($totals['orderCost']), 'options' => ['style' => 'text-align:right;']],
                    ['content' => ''],
                    ['content' => ''],
                    ['content' => ''],
                    ['content' => ''],
                    ['content' => ''],
                ],
                'options' => [
                        'style' => 'background-color:#FCF8E3;',
                ],
            ],
        ],
        'columns' => [
            [
                'attribute' => 'created_at',
                'format' => ['date', "d MMM y 'г'., H:mm"],
            ],
            'name',
            'phone',
            [
                'attribute' => 'productCount',
                'hAlign' => GridView::ALIGN_RIGHT,
                'pageSummary' => function () use ($totals) {
                    return $totals['productCount'];
                },
            ],
            [
                'attribute' => 'orderPrimeCost',
                'format' => 'commaSeparatedFloat',
                'visible' => Yii::$app->user->can('administrator'),
                'hAlign' => GridView::ALIGN_RIGHT,
                'pageSummary' => function () use ($totals) {
                    return Yii::$app->formatter->asCommaSeparatedFloat($totals['orderPrimeCost']);
                },
            ],
            [
                'attribute' => 'orderCost',
                'format' => 'commaSeparatedFloat',
                'visible' => Yii::$app->user->can('administrator'),
                'hAlign' => GridView::ALIGN_RIGHT,
                'pageSummary' => function () use ($totals) {
                    return Yii::$app->formatter->asCommaSeparatedFloat($totals['orderCost']);
                },
            ],
            [
                'attribute' => 'sentAtDatePickerField',
                'visible' => Yii::$app->user->can('administrator'),
                'format' => 'date',
                'filter' => DatePicker::widget([
                    'name' => 'sentAtDatePickerField',
                    'value' => Yii::$app->request->get('sentAtDatePickerField'),
                    'type' => DatePicker::TYPE_INPUT,
                    'pluginOptions' => [
                        'autoclose' => true,
                        'format' => 'yyyy-mm-dd',
                        'todayHighlight' => true,
                    ],
                ]),
            ],
            [
                'attribute' => 'deliveryMethod',
                'filter' => Delivery::getDeliveryColumn(),
                'value' => function (Order $order) {
                    return $order->delivery->name ?? null;
                },
            ],
            [
                'attribute' => 'paymentMethod',
                'filter' => Payment::getPaymentColumn(),
                'value' => function (Order $order) {
                    return $order->payment->name ?? null;
                },
            ],
            [
                'attribute' => 'orderStatusType',
                'filter' => OrderStatus::getOrderStatusColumn(),
                'value' => function (Order $order) {
                    return $order->orderStatus->name ?? null;
                },
            ],
            [
                'class' => 'kartik\grid\ActionColumn',
                'template' => '{view}{update}{archive}',
                'buttons' => [
                    'archive' => function ($url,$model) {
                        return Html::a(
                            '<span class="glyphicon glyphicon-folder-open" title="Перенести в архив"></span>',
                            $url);
                    },
                ],
            ],
        ],
    ]); ?>
</div>
