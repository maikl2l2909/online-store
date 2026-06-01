<?php

use backend\assets\BackendAsset;
use backend\assets\ColumnResizebleAsset;
use backend\assets\OrderAsset;
use backend\assets\OrderDateRangePickerAsset;
use backend\assets\UriJsAsset;
use backend\grid\SuperiorDataColumn;
use backend\models\search\OrderSearch;
use common\assets\MaterialIcons;
use common\enums\Country;
use common\helpers\SmartDateTimeFormatHelper;
use common\models\{Order, Payment};
use common\models\User;
use kartik\date\DatePicker;
use kartik\daterange\DateRangePicker;
use kartik\grid\GridView;
use yii\bootstrap\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\OrderSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var array $datePickerRanges */
/* @var $orderStatuses array */
/* @var $model OrderSearch */
/* @var $totals array */

$this->title = Yii::t('backend', 'Order book');
$this->params['breadcrumbs'][] = $this->title;

OrderAsset::register($this);
ColumnResizebleAsset::register($this);
OrderDateRangePickerAsset::register($this);
UriJsAsset::register($this);

$script = <<<JS
$(document).ready(function() {
    if (Notification.permission !== "denied") {
        Notification.requestPermission(function (permission) {});
    }
    
    if (Notification.permission === "granted") {
        setInterval(function(){       
                var xhr = $.ajax({
                    url: '/order-ajax/count-orders',
                    type: 'post',
                    dataType: 'json',
                    data: {
                        count:  $("#refreshButton").data('count'),     
                    },
                    success: function (data) {
                        if (data[0] != 200) {
                            return alert(data[1]);
                        }
                        if (data[2] < data[4]) {
                           $("#refreshButton").data('count', data[4]);
                        }
                        if (data[3] === true) {
                           function notifyMe() {
                                var notification = new Notification("modnayamoda.by", {
                                    tag: "ache-mail",
                                    body: "Поступил новый заказ",
                                    icon: "/img/anonymous.jpg"
                                });
                           }
                
                            function notifSet() {
                                if (!("Notification" in window))
                                    alert("Ваш браузер не поддерживает уведомления.");
                                else if (Notification.permission === "granted")
                                    notifyMe();
                                else if (Notification.permission !== "denied") {
                                    Notification.requestPermission(function (permission) {
                                        if (!('permission' in Notification))
                                            Notification.permission = permission;
                                        if (permission === "granted")
                                            notifyMe();
                                    });
                                }
                            }
                            notifSet();
                        }
                    },
                    error: function () {
                        alert('При обновлении уведомлений произошла ошибка.');
                    }
                });
        }, 10000);
    }
});
JS;

$this->registerJs($script);

$userManagerList = ArrayHelper::map(User::findByRole(User::ROLE_MANAGER), 'id', 'username');

$perPageValues=[
    10 => '10',
    30 => '30',
    50 => '50',
    100 => '100',
    200 => '200'
];
$pageSize = filter_input(INPUT_COOKIE, 'pageSize');

$datePickerRanges = [
    'Сегодня' => ["moment().startOf('day')", "moment()"],
    'Вчера' => ["moment().startOf('day').subtract(1,'days')", "moment().endOf('day').subtract(1,'days')"],
    'Последние 7 дней' => ["moment().startOf('day').subtract(6, 'days')", "moment()"],
    'Последние 30 дней' => ["moment().startOf('day').subtract(29, 'days')", "moment()"],
    'Этот месяц' => ["moment().startOf('month')", "moment().endOf('month')"],
    'Предыдущий месяц' => ["moment().subtract(1, 'month').startOf('month')", "moment().subtract(1, 'month').endOf('month')"],
];

/**
 * @var array
 * @todo вынести в какой-нибудь хелпер, чтобы не дублировать выборку и контролировать из одного места
 * @see /backend/views/order/view.php
 */
$paymentList = ArrayHelper::map(Payment::find()->where(['active' => true])->orderBy('country')->all(), 'id', function ($model) {
    return trim(strip_tags(sprintf('[%s] %s', Country::getNameById($model->country), $model->name)));
});

$this->registerCssFile(appendTimestamp('/css/order-index.css'), [
    'depends' => [
        BackendAsset::class,
        MaterialIcons::class
    ]
]);
?>
<?= \yii\bootstrap\Html::a("Обновить", ['order/index'], ['class' => 'btn btn-lg btn-primary hide', 'id' => 'refreshButton', 'data-count' => $countOrders]);?>

<div class="order-index">

    <p><?php //echo Html::a(Yii::t('backend', 'Create Order'), ['create'], ['class' => 'btn btn-success']) ?></p>

    <?php $form = ActiveForm::begin([
        'action' => Yii::$app->request->url,
        'method' => 'get',
        'options' => ['class' => 'form-inline'],
    ]); ?>

    <div class="btn-group">
        <div id="report-range" class="btn btn-default btn-sm">
            <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>&nbsp;
            <span><!-- ex.: 5 декабря 2017 г. — 3 января 2018 г. --></span>
        </div>

        <?= Html::a('<i class="fa fa-times"></i>', [
                'order/index',
                'startDate' => '2017-09-09',
                'endDate' => date('Y-m-d'),
            ] + Yii::$app->request->queryParams, [
            'id' => 'report-range-reset',
            'class' => 'btn btn-default btn-sm',
            'data-toggle' => 'tooltip',
            'title' => 'Сбросить период',
        ]) ?>
    </div>

    <?php echo $form->field($model, 'orderStatusType')->checkboxList($orderStatuses, ['class' => 'statusCheckboxContainer'])->label(false) ?>

    <?= Html::button('Все', ['class' => 'btn btn-default btn-sm', 'id' => 'allStatusBtn']) ?>

    <?= Html::submitButton('Найти', ['class' => 'btn btn-default btn-sm']) ?>
    
    <p>

        <?= $form->field($model, 'manager_id', [ 'options' => ['style' => 'display:inline-block; margin-left:20px;']])->dropDownList($userManagerList, ['prompt' => 'Менеджеры',])->label(false) ?>

    </p>

    <?php ActiveForm::end(); ?>

    <?php echo $this->render('_search', ['model' => $searchModel]); ?>

    <?php echo Html::a('Сбросить все фильтры',
        [
            'order/index',
            'startDate' => '2017-09-09',
            'endDate' => date('Y-m-d'),
        ],
        [
            'class' => 'mdc-button',
            'style' => 'margin-left: 20px;'
        ]
    ); ?>

    <?php /* От id блока GridView зависит удаление параметров шиирины колонок в order.js (там id прописан вручную) */ ?>
    <?php echo GridView::widget([
        'id' => 'orderView',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'showPageSummary' => true,
        'pageSummaryRowOptions' => ['class' => 'table-summary-row'],
        'resizableColumns' => false,
        //'persistResize' => true,
        //'resizeStorageKey' => 'order',
        'formatter' => ['class' => 'common\models\Formatter', 'nullDisplay' => ''],
        'tableOptions' => [
              'id' => 'orderViewTable',
            ],
        'striped' => false,
        'showHeader' => true,
        'afterHeader' => [
                [
                    'columns' => [
                        /*['content' => '', 'tag' => 'td'],*/
                        ['content' => '', 'tag' => 'td'],
                        ['content' => '', 'tag' => 'td'],
                        ['content' => '', 'tag' => 'td'],
                        ['content' => '', 'tag' => 'td'],
                        ['content' => $totals['productCount'], 'options' => ['style' => 'text-align:right;'], 'tag' => 'td'],
                        ['content' => Yii::$app->formatter->asCommaSeparatedFloat($totals['orderPrimeCost']), 'options' => ['style' => 'text-align:right;'], 'tag' => 'td'],
                        ['content' => Yii::$app->formatter->asCommaSeparatedFloat($totals['orderCost']), 'options' => ['style' => 'text-align:right;'], 'tag' => 'td'],
                        ['content' => $totals['totalCost'], 'options' => ['style' => 'text-align:right;'], 'tag' => 'td'],
                        ['content' => '', 'tag' => 'td'],
                        ['content' => Yii::$app->formatter->asCommaSeparatedFloat($totals['deliveryCost']), 'options' => ['style' => 'text-align:right;'], 'tag' => 'td'],
                        ['content' => Yii::$app->formatter->asCommaSeparatedFloat($totals['delivery_cost_ru']), 'options' => ['style' => 'text-align:right;'], 'tag' => 'td'],
                        ['content' => Yii::$app->formatter->asCommaSeparatedFloat($totals['delivery_cost_by']), 'options' => ['style' => 'text-align:right;'], 'tag' => 'td'],
                        ['content' => Yii::$app->formatter->asCommaSeparatedFloat($totals['delivery_cost_us']), 'options' => ['style' => 'text-align:right;'], 'tag' => 'td'],
                        ['content' => Yii::$app->formatter->asCommaSeparatedFloat($totals['delivery_cost_total']), 'options' => ['style' => 'text-align:right;'], 'tag' => 'td'],
                        ['content' => '', 'tag' => 'td'],
                        ['content' => '', 'tag' => 'td'],
                        ['content' => '', 'tag' => 'td'],
                        ['content' => '', 'tag' => 'td'],
                        ['content' => '', 'tag' => 'td'],
                        ['content' => $totals['avgTurnoverDays'], 'options' => ['style' => 'text-align:right;'], 'tag' => 'td'],
                        ['content' => '', 'tag' => 'td'],
                    ],
                    'options' => [
                            'class' => 'table-summary-row',
//                            'style' => 'background-color:#FCF8E3; font-weight: bold;',
                    ],
                ],
        ],
        'rowOptions' => function (Order $order) {
            if (6/*В архиве*/ == $order->order_status_id) {
                return [
                    'style' => 'color: rgba(0,0,0,.38);',
                ];
            }
        },
        'columns' => [
            /*[
                'class' => 'kartik\grid\ActionColumn',
                'template' => '{update}',
            ],*/
            [
                'attribute' => 'id',
                'value' => function ($model) {
                    return Html::a($model->id, ['view', 'id' => $model->id]) . '&nbsp;'
                        . Html::a('<i class="material-icons">edit</i>', ['update', 'id' => $model->id]);
                },
                'contentOptions' => ['style' => 'text-align:right'],
                'format' => 'raw',
            ],
            [
                'attribute' => 'created_at',
                'hAlign' => GridView::ALIGN_RIGHT,
                'value' => function ($model) {
                    return SmartDateTimeFormatHelper::go($model->created_at);
                }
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
                'visible' => Yii::$app->user->can('administrator'),
                'format' => 'commaSeparatedFloat',
                'hAlign' => GridView::ALIGN_RIGHT,
                'pageSummary' => function () use ($totals) {
                    return Yii::$app->formatter->asCommaSeparatedFloat($totals['orderPrimeCost']);
                },
                'filterInputOptions' => [
                    'class' => 'form-control',
                    'type' => 'number',
                ],
            ],
            [
                'attribute' => 'orderCost',
                'visible' => Yii::$app->user->can('administrator'),
                'format' => 'commaSeparatedFloat',
                'hAlign' => GridView::ALIGN_RIGHT,
                'pageSummary' => function () use ($totals) {
                    return Yii::$app->formatter->asCommaSeparatedFloat($totals['orderCost']);
                }, 
                'filterInputOptions' => [
                    'class' => 'form-control',
                    'type' => 'number',
                ],
            ],           
            [
                'label' => 'Итоговая стоимость',
                'attribute' => 'totalCost',
                'visible' => Yii::$app->user->can('administrator'),
                'hAlign' => GridView::ALIGN_RIGHT,
                'value' => function (Order $order) {
                    return \Yii::$app->formatter->asCurrency($order->totalCost, $order->currency_code);
                },
                'pageSummary' => function () use ($totals) {
                    return $totals['totalCost'];
                },
            ],
            [
                'attribute' => 'sentAtDatePickerField',
                'visible' => Yii::$app->user->can('administrator') ||  Yii::$app->user->can('topManager'),
                'format' => ['date', 'd.MM.y'],
//                'filter' => DatePicker::widget([
//                    'name' => 'sentAtDatePickerField',
//                    'value' => Yii::$app->request->get('sentAtDatePickerField'),
//                    'type' => DatePicker::TYPE_INPUT,
//                    'pluginOptions' => [
//                        'autoclose' => true,
//                        'format' => 'dd.mm.yyyy',
//                        'todayHighlight' => true,
//                    ],
//                ]),
                'filter' => DateRangePicker::widget([
                    'model' => $searchModel,
                    'attribute' => 'sentAtDateRange',
                    'convertFormat' => true,
                    'pluginOptions' => [
                        'ranges' => $datePickerRanges,
                        'locale' => [
                            'format' => 'd.m.Y',
                        ],
                        'opens'=>'left',
                    ],
                ]),
            ],
            /*[
                'attribute' => 'deliveryMethod',
                'filter' => Delivery::getDeliveryColumn(),
                'value' => function (Order $order) {
                    return $order->delivery->name ?? null;
                },
            ],*/
            [
                'attribute' => 'transport_company_id',
                'label' => 'Доставщик',
                'filter' => \common\models\TransportCompany::getTransportCompanyColumn(),
                'value' => function ($model) {
                    if($model->transportCompany)
                        return Html::tag('div',
                            Html::tag('span', $model->transportCompany->name) .
                            ($model->track_code ?  Html::a('<i class="material-icons">search</i>' ,
                         $model->transportCompany->tracking_url . $model->track_code, ['target' => '_blank']) : '') ,
                            ['class'=>'post']);
                },
                'format' => 'raw',
            ],
            [
                'attribute' => 'delivery_cost',
                'format' => 'raw',
                'label' => 'Стоимость доставки для клиента',
                'hAlign' => GridView::ALIGN_RIGHT,
                'pageSummary' => function () use ($totals) {
                    return Yii::$app->formatter->asCommaSeparatedFloat($totals['deliveryCost']);
                },
                'value' => function (Order $order) {
                    if ($order->delivery_cost) {
                        return Yii::$app->formatter->asCommaSeparatedFloat($order->deliveryCost/*$order->getDeliveryCostUSD()*/);
                    }

                    return null;
                },
                'filterInputOptions' => [
                    'class' => 'form-control',
                    'type' => 'number',
                ],
            ],
            [
                'attribute' => 'delivery_cost_ru',
                'label' => Yii::t('common', 'Delivery Cost RU') . ', ₽',
                'format' => 'raw',
                'hAlign' => GridView::ALIGN_RIGHT,
                'pageSummary' => function () use ($totals) {
                    return Yii::$app->formatter->asCommaSeparatedFloat($totals['delivery_cost_ru']);
                },
                'value' => function (Order $order) {
                    if ($order->delivery_cost_ru) {
                        return Html::textInput('delivery_cost_ru', Yii::$app->formatter->asCommaSeparatedFloat($order->delivery_cost_ru), [
                            'data-id' => $order->id,
                            'class' => 'orderMoneyField form-control',
                            'style' => 'width:90px;',
                        ]);
                    } else {
                        return Html::textInput('delivery_cost_ru', $order->delivery_cost_ru, [
                            'data-id' => $order->id,
                            'class' => 'orderMoneyField form-control',
                            'style' => 'width:90px;',
                        ]);
                    }
                },
                'filterInputOptions' => [
                    'class' => 'form-control',
                    'type' => 'number',
                ],
            ],
            [
                'attribute' => 'delivery_cost_by',
                'label' => Yii::t('common', 'Delivery Cost BY') . ', BYN',
                'format' => 'raw',
                'hAlign' => GridView::ALIGN_RIGHT,
                'pageSummary' => function () use ($totals) {
                    return Yii::$app->formatter->asCommaSeparatedFloat($totals['delivery_cost_by']);
                },
                'value' => function (Order $order) {
                    if ($order->delivery_cost_by) {
                        return Html::textInput('delivery_cost_by', Yii::$app->formatter->asCommaSeparatedFloat($order->delivery_cost_by), [
                            'data-id' => $order->id,
                            'class' => 'orderMoneyField form-control',
                            'style' => 'width:90px;',
                        ]);
                    } else {
                        return Html::textInput('delivery_cost_by', $order->delivery_cost_by, [
                            'data-id' => $order->id,
                            'class' => 'orderMoneyField form-control',
                            'style' => 'width:90px;',
                        ]);
                    }
                },
                'filterInputOptions' => [
                    'class' => 'form-control',
                    'type' => 'number',
                ],
            ],
            [
                'attribute' => 'delivery_cost_us',
                'label' => Yii::t('common', 'Delivery Cost US'),
                'format' => 'raw',
                'hAlign' => GridView::ALIGN_RIGHT,
                'pageSummary' => function () use ($totals) {
                    return Yii::$app->formatter->asCommaSeparatedFloat($totals['delivery_cost_us']);
                },
                'value' => function (Order $order) {
                    if ($order->delivery_cost_us) {
                        return Html::textInput('delivery_cost_us', Yii::$app->formatter->asCommaSeparatedFloat($order->delivery_cost_us), [
                            'data-id' => $order->id,
                            'class' => 'orderMoneyField form-control',
                            'style' => 'width:90px;',
                        ]);
                    } else {
                        return Html::textInput('delivery_cost_us', $order->delivery_cost_us, [
                            'data-id' => $order->id,
                            'class' => 'orderMoneyField form-control',
                            'style' => 'width:90px;',
                        ]);
                    }
                },
                'filterInputOptions' => [
                    'class' => 'form-control',
                    'type' => 'number',
                ],
            ],
            [
                'attribute' => 'delivery_cost_total',
                'label' => Yii::t('common', 'Delivery Cost Total'),
                'format' => 'commaSeparatedFloat',
                'hAlign' => GridView::ALIGN_RIGHT,
                'pageSummary' => function () use ($totals) {
                    return Yii::$app->formatter->asCommaSeparatedFloat($totals['delivery_cost_total']);
                },
                'contentOptions' => ['style' => 'text-align:right'],
                'value' => function (Order $order) {
                    return $order->delivery_cost_total;
                },
                'filterInputOptions' => [
                    'class' => 'form-control',
                    'type' => 'number',
                ],
            ],
            [
                'attribute' => 'paymentMethod',
//                'filter' => array_map(function ($payment) {
//                        return trim(strip_tags($payment));
//                    }, Payment::getPaymentColumn()
//                ),
                'filter' => $paymentList,
                'value' => function (Order $order) {
                    if ($payment = $order->payment) {
                        return trim(strip_tags($payment->name)) ?? null;
                    }
                },
            ],
            [
                'attribute' => 'orderStatusType',
                // 'filter' => OrderStatus::getOrderStatusColumn(),
                'filter' => '', // Нужно для работы чекбоксов со статусами
                'value' => function (Order $order) {
                    return $order->orderStatus->name ?? null;
                },
            ],
            [
                'class' => SuperiorDataColumn::class,
                'attribute' => 'payment_date',
                'format' => 'raw',
                'value' => function (Order $order) {
                    return DatePicker::widget([
                        'name' => 'payment_date',
                        'value' => ($order->payment_date) ? date('d.m.Y', $order->payment_date) : null,
                        'type' => DatePicker::TYPE_INPUT,
                        'options' => [
                            'class' => 'orderField form-control',
                            'data-id' => $order->id,
                        ],
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'dd.mm.yyyy',
                            'todayHighlight' => true,
                        ],
                    ]);
                },
//                'filter' => DatePicker::widget([
//                    'name' => 'payment_date',
//                    'value' => Yii::$app->request->get('payment_date'),
//                    'type' => DatePicker::TYPE_INPUT,
//                    'pluginOptions' => [
//                        'autoclose' => true,
//                        'format' => 'dd.mm.yyyy',
//                        'todayHighlight' => true,
//                    ],
//                ]),
                'filter' => DateRangePicker::widget([
                    'model' => $searchModel,
                    'attribute' => 'payedAtDateRange',
                    'convertFormat' => true,
                    'pluginOptions' => [
                        'ranges' => $datePickerRanges,
                        'locale' => [
                            'format' => 'd.m.Y',
                        ],
                        'opens'=>'left',
                    ],
                ]),
            ],
            [
                'class' => SuperiorDataColumn::class,
                'attribute' => 'money_available',
                'format' => 'raw',
                'value' => function (Order $order) {
                    return DatePicker::widget([
                        'name' => 'money_available',
                        'value' => ($order->money_available) ? date('d.m.Y', $order->money_available) : null,
                        'type' => DatePicker::TYPE_INPUT,
                        'options' => [
                            'class' => 'orderField form-control',
                            'data-id' => $order->id,
                        ],
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'dd.mm.yyyy',
                            'todayHighlight' => true,
                        ],
                    ]);
                },
                'filter' => DatePicker::widget([
                    'name' => 'money_available',
                    'value' => Yii::$app->request->get('money_available'),
                    'type' => DatePicker::TYPE_INPUT,
                    'pluginOptions' => [
                        'autoclose' => true,
                        'format' => 'dd.mm.yyyy',
                        'todayHighlight' => true,
                    ],
                ]),
            ],
            [
                'class' => SuperiorDataColumn::class,
                'label' => 'Оборот дней',
                'attribute' => 'turnoverDays',
                'hAlign' => GridView::ALIGN_RIGHT,
                'pageSummary' => function () use ($totals) {
                    return $totals['avgTurnoverDays'];
                },
                /*'value' => function (Order $order) {
                    // Новая формула для "Оборот дней" = "Деньги получены" [[money_available]] - "Дата отправки" [[sent_at]]
                    if ($order->money_available && $order->sent_at) {
                        return floor(($order->money_available - $order->sent_at) / 60 / 60 / 24);
                    }
                },*/
            ],
            [
                'attribute' => 'track_code',
                'label' => Yii::t('common', 'Track Code'),
                'hAlign' => GridView::ALIGN_RIGHT,
            ],
        ],
    ]); ?>

    <div>Количество строк
        <?php echo Html::dropDownList('pageSize', 'null', $perPageValues, [
                'options' => [$pageSize => ['selected' => 'selected']]
        ]) ?>
    </div>

    <?php echo Html::button('Сбросить ширину колонок', [
        'class' => 'mdc-button',
        'style' => 'margin-top: 16px;',
        'id' => 'resetWidthColumnBtn'
    ]) ?>

</div>
