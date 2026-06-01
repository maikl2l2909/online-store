<?php

use backend\assets\DateRangePickerAsset;
use backend\assets\UriJsAsset;
use common\helpers\SmartDateTimeFormatHelper;
use common\models\Order;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\widgets\DetailView;
use \common\assets\MaterialIcons;
use kartik\date\DatePicker;

/**
 * @var $startDate
 * @var $endDate
 * @var $dataProvider
 * @var $this yii\web\View
 */

DateRangePickerAsset::register($this);
UriJsAsset::register($this);
MaterialIcons::register($this);
\shifrin\noty\NotyAsset::register($this);
$this->registerJs("
    $('.orderFieldAjaxUpdate').change(function () {
        var selector = $(this);
        
        var xhr = $.ajax({
            url: '/order-report/update-order-status-change-log-date-ajax',
            type: 'post',
            dataType: 'json',
            data: {
                id: selector.data('id'),
                value: selector.val(),
                orderStatusId: selector.data('order-status-id'),
            },
            success: function (data) {
                if (data[0] != 200) {
                    noty({text: data[1], type: 'warning'});
                    return false;
                }
    
                if (data[0] == 200) {
                    noty({text: 'Данные сохранены', type: 'success', timeout: 10000});
                }
                
                if (data[2] == 'reload') {
                    location.href = location.href;
                }
            },
            error: function () {
                noty({text: 'При обновлении заказа произошла неизвестная ошибка. Изменения не сохранены.', type: 'error'});
            }
        });
    });
");
?>

<p>
    <div class="btn-group">
        <div id="report-range" class="btn btn-default btn-sm">
            <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>&nbsp;
            <span><!-- ex.: 5 декабря 2017 г. — 3 января 2018 г. --></span>
        </div>

        <?= Html::a('<i class="fa fa-times"></i>', [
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

<?php echo DetailView::widget([
    'model' => $totals,
    'options' => [
        'class' => "table table-striped table-bordered detail-view",
        'style' => 'width: auto'
    ]
]) ?>

<?php echo GridView::widget([
    'dataProvider' => $dataProvider,
    //'filterModel' => $searchModel,
    'rowOptions' => function (Order $order) {
        if (\common\models\OrderStatus::ARCHIVED/*В архиве*/ == $order->order_status_id) {
            return [
                'style' => 'color: rgba(0,0,0,.38);',
            ];
        }
    },
    'columns' => [
        [
            'attribute' => 'id',
            'value' => function ($model) {
                return Html::a($model->id, ['order/view', 'id' => $model->id]);
            },
            'contentOptions' => ['style' => 'text-align:right'],
            'format' => 'raw',
        ],
        [
            'attribute' => 'created_at',
            'value' => function ($model) {
                return '<span title="' . Yii::$app->formatter->asDatetime($model->created_at) . '">' . SmartDateTimeFormatHelper::go($model->created_at) . '</span>';
            },
            'contentOptions' => ['style' => 'text-align:right'],
            'format' => 'raw'
        ],
        [
            'attribute' => 'sent_at',
            'value' => function ($model) {
                return $model->sentAtDatePickerField ? SmartDateTimeFormatHelper::go((new DateTime($model->sentAtDatePickerField))->format('U')) : '';
            },
            'contentOptions' => ['style' => 'text-align:right'],
            'format' => 'raw'
        ],
        [
            'attribute' => 'transport_company_id',
            'label' => 'Доставщик',
            //'filter' => \common\models\TransportCompany::getTransportCompanyColumn(),
            'value' => function ($model) {
                if($model->transportCompany)
                    return Html::tag('div',
                        Html::tag('span', $model->transportCompany->name) .
                        ($model->track_code ?  Html::a('<i class="material-icons">search</i>' ,
                            $model->transportCompany->tracking_url . $model->track_code, ['target' => '_blank', 'style' => 'float: right; color: #555']) : '')
                    );
            },
            'format' => 'raw',
        ],
        [
            'attribute' => 'deliveredToTheClientDate',
            'label' => 'Доставлен клиенту',
            'value' => function (Order $order) {
                if ($order->deliveredToTheClientDate) {
                    return DatePicker::widget([
                        'name' => 'deliveredToTheClientDate',
                        'value' => ($order->deliveredToTheClientDate) ? date('d.m.Y', $order->deliveredToTheClientDate) : null,
                        'type' => DatePicker::TYPE_INPUT,
                        'options' => [
                            'class' => 'orderFieldAjaxUpdate form-control',
                            'data-id' => $order->id,
                            'data-order-status-id' => \common\models\OrderStatus::DELIVERED_TO_THE_CLIENT
                        ],
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'dd.mm.yyyy',
                            'todayHighlight' => true,
                        ],
                    ]);
                } else {
                    return '';
                }
            },
            'format' => 'raw',
            'contentOptions' => ['style' => 'text-align:right'],
        ],
        [
            'attribute' => 'receivedByTheClientDate',
            'label' => 'Получен клиентом',
            'value' => function (Order $order) {
                if ($order->receivedByTheClientDate) {
                    return DatePicker::widget([
                        'name' => 'receivedByTheClientDate',
                        'value' => ($order->receivedByTheClientDate) ? date('d.m.Y', $order->receivedByTheClientDate) : null,
                        'type' => DatePicker::TYPE_INPUT,
                        'options' => [
                            'class' => 'orderFieldAjaxUpdate form-control',
                            'data-id' => $order->id,
                            'data-order-status-id' => \common\models\OrderStatus::RECEIVED_BY_THE_CLIENT
                        ],
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'dd.mm.yyyy',
                            'todayHighlight' => true,
                        ],
                    ]);
                } else {
                    return '';
                }
            },
            'format' => 'raw',
            'contentOptions' => ['style' => 'text-align:right'],
        ],
        [
            'attribute' => 'payment_date',
            'value' => function ($model) {
                return $model->payment_date ? SmartDateTimeFormatHelper::go($model->payment_date) : '';
            },
            'contentOptions' => ['style' => 'text-align:right'],
            'format' => 'raw'
        ],
        //'payment_status',
        [
            'attribute' => 'money_available',
            'value' => function ($model) {
                return $model->money_available ? SmartDateTimeFormatHelper::go($model->money_available) : '';
            },
            'contentOptions' => ['style' => 'text-align:right'],
            'format' => 'raw'
        ],
    ]
]); ?>