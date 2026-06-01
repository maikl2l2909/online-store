<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use common\models\Accounting;
use common\enums\{PaymentMethod, DeliveryMethod, RecordStatus, InvoiceStatus};
use backend\assets\AccountingAsset;
use kartik\date\DatePicker;
use kartik\daterange\DateRangePicker;
use backend\assets\ColumnResizebleAsset;
use backend\grid\SuperiorDataColumn;
use backend\assets\UriJsAsset;

ColumnResizebleAsset::register($this);
AccountingAsset::register($this);
UriJsAsset::register($this);

/** @var $this yii\web\View */
/** @var $searchModel backend\models\search\AccountingSearch */
/** @var $dataProvider yii\data\ActiveDataProvider */
/** @var $totalCount int */

/** @var \Closure $formatPriceWithoutCurrency */
$formatPriceWithoutCurrency = function ($value) {
    return number_format($value, 2, ',', ' ');
};

/** @var string $formattedTotalPriceProduct */
$formattedTotalPriceProduct = $formatPriceWithoutCurrency($totalPriceProduct);

/** @var string $formattedTotalPriceInvoiceByn */
$formattedTotalPriceInvoiceByn = $formatPriceWithoutCurrency($totalPriceInvoiceByn);

/** @var string $totalHtmlRow */
$totalHtmlRow = <<<HTML
<tr>
    <th colspan="8">Итого ({$totalCount}):</th>
    <th>{$formattedTotalPriceProduct}</th>
    <th>{$formattedTotalPriceInvoiceByn}</th>
    <th></th>
    <th></th>
    <th class="text-right">{$avgTurnoverDays_1}</th>
    <th class="text-right">{$avgTurnoverDays_2}</th>
    <th></th>
    <th></th>
    <th></th>
</tr>
HTML;

/** @var array $datePickerRanges */
$datePickerRanges = [
    'Сегодня' => ["moment().startOf('day')", "moment()"],
    'Вчера' => ["moment().startOf('day').subtract(1,'days')", "moment().endOf('day').subtract(1,'days')"],
    'Последние 7 дней' => ["moment().startOf('day').subtract(6, 'days')", "moment()"],
    'Последние 30 дней' => ["moment().startOf('day').subtract(29, 'days')", "moment()"],
    'Этот месяц' => ["moment().startOf('month')", "moment().endOf('month')"],
    'Предыдущий месяц' => ["moment().subtract(1, 'month').startOf('month')", "moment().subtract(1, 'month').endOf('month')"],
];

$this->title = Yii::t('backend', 'Accounting');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="accounting-index">
    <?php
        $actionColumn = [];
        
        if (Yii::$app->user->can('administrator')) {
            $actionColumn = [
                [
                    'class' => ActionColumn::class,
                    'template' => '{view}',
                    'urlCreator' => function($action, $model, $key, $index) {
                        return Url::to(['/accounting/view', 'id' => $model->id]);
                    },
                ],
            ];
        }
    ?>
<?php echo Html::button('Сбросить ширину колонок', ['class' => 'btn', 'id' => 'resetWidthColumnBtn']); ?>

    <?php /* От id блока GridView зависит удаление параметров шиирины колонок в accounting.js (там id прописан вручную) */ ?>
    <?php echo GridView::widget([
        'id' => 'accountingView',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'afterHeader' => $totalHtmlRow,
        'afterFooter' => $totalHtmlRow,
        'showFooter' => true,
        'resizableColumns' => false,
        //'resizeStorageKey' => 'accounting',
        //'persistResize' => true,
        'tableOptions' => [
                'id' => 'accountingViewTable',
        ],
        'rowOptions' => function (Accounting $accounting) {
            $statusInvoice = $accounting->status_invoice;
            
            return ($statusInvoice == InvoiceStatus::WITH_DOCUMENT)
                ? ['style' => 'background-color: #dff0d8;']
                : (($statusInvoice == InvoiceStatus::WITHOUT_DOCUMENT)
                    ? null
                    : (($statusInvoice == InvoiceStatus::ABSENCE_DOCUMENT)
                        ? ['style' => 'background-color: #f2dede;']
                        : null));
        },
        'columns' => array_merge([
            [
                'attribute' => 'order_id',
                'format' => 'raw',
                'options' => [
                    'style' => 'width: 60px;',
                ],
                'headerOptions' => [],

                'value' => function (Accounting $accounting) {
                    return Html::a($accounting->order_id, ['/order/view', 'id' => $accounting->order_id]);
                },
            ],         
            [
                'attribute' => 'productVendorName',
                'options' => [
                    'class' => 'mediumColumn',
                ],
            ],     
            [
                'attribute' => 'productBrandName',
                'options' => [
                    'class' => 'mediumColumn',
                ],
            ],     
            [
                'attribute' => 'productSku',
                'options' => [
                    'style' => 'width: 75px;',
                ],
            ],
            [
                'attribute' => 'payment_method',
                'format' => 'raw',
                'filter' => PaymentMethod::listData(),
                'value' => function (Accounting $accounting) {
                    return Html::dropDownList('payment_method', $accounting->payment_method, PaymentMethod::listData(), [
                        'class' => 'form-control',
                        'data-id' => $accounting->id,
                        'data-name' => 'payment_method',
                        'prompt' => '',
                    ]);
                },
            ],
            [
                'attribute' => 'delivery_method',
                'format' => 'raw',
                'filter' => DeliveryMethod::listData(),
                'value' => function (Accounting $accounting) {
                    return Html::dropDownList('delivery_method', $accounting->delivery_method, DeliveryMethod::listData(), [
                        'class' => 'form-control',
                        'data-id' => $accounting->id,
                        'data-name' => 'delivery_method',
                        'prompt' => '',
                    ]);
                },
            ],
            [
                'attribute' => 'status_record',
                'format' => 'raw',
                'filter' => RecordStatus::listData(),
                'value' => function (Accounting $accounting) {
                    return Html::dropDownList('status_record', $accounting->status_record, RecordStatus::listData(), [
                        'class' => 'form-control',
                        'data-id' => $accounting->id,
                        'data-name' => 'status_record',
                        'prompt' => '',
                    ]);
                },
            ],
            [
                'attribute' => 'status_invoice',
                'format' => 'raw',
                'options' => [
                    'style' => 'width: 155px;',
                ],
                'filter' => InvoiceStatus::listData(),
                'value' => function (Accounting $accounting) {
                    return Html::dropDownList('status_invoice', $accounting->status_invoice, InvoiceStatus::listData(), [
                        'class' => 'form-control',
                        'data-id' => $accounting->id,
                        'data-name' => 'status_invoice',
                        'prompt' => '',
                    ]);
                },
            ],
            [
                'attribute' => 'price_product',
                'value' => function (Accounting $accounting) use ($formatPriceWithoutCurrency) {
                    $priceProduct = $formatPriceWithoutCurrency($accounting->price_product);
                    
                    return $priceProduct;
                },
                'options' => [
                    'class' => 'mediumColumn',
                ],
            ],
            [
                'attribute' => 'price_invoice_byn',
                'format' => 'raw',
                'options' => [
                    'class' => 'mediumColumn',
                ],
                'value' => function (Accounting $accounting) use ($formatPriceWithoutCurrency) {
                    $priceInvoiceByn = $formatPriceWithoutCurrency($accounting->price_invoice_byn);
                    
                    return Html::textInput('price_invoice_byn', $priceInvoiceByn, [
                        'placeholder' => '0,00',
                        'class' => 'form-control',
                        'data-id' => $accounting->id,
                        'data-name' => 'price_invoice_byn',
                    ]);
                },
            ],
            [
                'attribute' => 'createdAtDatePickerField',
                'format' => ['date', "d MMM y H:mm"],
                'contentOptions' => ['style' => 'width: 95px;min-width: 95px;'],
                'value' => function (Accounting $accounting) {
                    return $accounting->created_at;
                },
                // Single
                // 'filter' => DatePicker::widget([
                //     'name' => 'createdAtDatePickerField',
                //     'value' => Yii::$app->request->get('createdAtDatePickerField'),
                //     'type' => DatePicker::TYPE_INPUT,
                //     'pluginOptions' => [
                //         'autoclose' => true,
                //         'format' => 'yyyy-mm-dd',
                //         'todayHighlight' => true,
                //     ],
                // ]),
                
                // Range
                'filter' => DateRangePicker::widget([
                    'model' => $searchModel,
                    'attribute' => 'createdAtDateRangeField',
                    'convertFormat' => true,
                    'pluginEvents' => [
                        "show.daterangepicker" => "function(ev, picker) { picker.autoUpdateInput = true; }",
                    ],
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
                'attribute' => 'payedAtDatePickerField',
                'format' => 'raw',
                'value' => function (Accounting $accounting) {
                    return DatePicker::widget([
                        'name' => 'payedAtDatePickerField',
                        'value' => ($accounting->payed_at)
                            ? date('d.m.Y', $accounting->payed_at)
                            : null,
                        'type' => DatePicker::TYPE_INPUT,
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'dd.mm.yyyy',
                            'todayHighlight' => true,
                        ],
                        'options' => [
                            'data-id' => $accounting->id,
                            'data-name' => 'payedAtDatePickerField',
                        ],
                    ]);
                },
                'filter' => DatePicker::widget([
                    'name' => 'payedAtDatePickerField',
                    'value' => Yii::$app->request->get('payedAtDatePickerField'),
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
                'label' => 'Оборот 1',
                'attribute' => 'turnoverDays_1',
                'hAlign' => GridView::ALIGN_RIGHT,
            ],
            [
                'class' => SuperiorDataColumn::class,
                'label' => 'Оборот 2',
                'attribute' => 'turnoverDays_2',
                'hAlign' => GridView::ALIGN_RIGHT,
            ],
            [
                'label' => 'Дата отправки',
                'attribute' => 'orderSentAt',
                'value' => function (Accounting $accounting) {
                    if (!$accounting->orderSentAt) {
                        return '';
                    }
                    
                    return Yii::$app->formatter->asDate($accounting->orderSentAt);
                },
                'filter' => DatePicker::widget([
                    'name' => 'orderSentAt',
                    'value' => Yii::$app->request->get('orderSentAt'),
                    'type' => DatePicker::TYPE_INPUT,
                    'pluginOptions' => [
                        'autoclose' => true,
                        'format' => 'dd.mm.yyyy',
                        'todayHighlight' => true,
                    ],
                ]),
            ],
            [
                'label' => 'Деньги получены',
                'attribute' => 'orderMoneyAvailable',
                'value' => function (Accounting $accounting) {
                    if (!$accounting->orderMoneyAvailable) {
                        return '';
                    }
                    
                    return Yii::$app->formatter->asDate($accounting->orderMoneyAvailable);
                },
                'filter' => DatePicker::widget([
                    'name' => 'orderMoneyAvailable',
                    'value' => Yii::$app->request->get('orderMoneyAvailable'),
                    'type' => DatePicker::TYPE_INPUT,
                    'pluginOptions' => [
                        'autoclose' => true,
                        'format' => 'dd.mm.yyyy',
                        'todayHighlight' => true,
                    ],
                ]),
            ],
        ], $actionColumn),
    ]); ?>
</div>
