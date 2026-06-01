<?php

/* @var $this \yii\web\View */
/* @var $searchModel \backend\models\search\OrderBarcodeTrackingSearch */
/* @var $dataProvider \yii\data\ActiveDataProvider */

\shifrin\noty\NotyAsset::register($this);
\backend\assets\OrderBarcodeTrackingAsset::register($this);

# /popover
$this->registerCss('.popover { max-width: 768px; }');
$this->registerJs('$(function () { $("[data-toggle=popover]").popover(); });');
# ./popover

$this->title = 'Ввод трек-номеров';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="OrderBarcodeTrackingIndex">
    <?php echo $this->render('_search', [
        'searchModel' => $searchModel,
    ]); ?>
    
    <?php echo \kartik\grid\GridView::widget([
        'dataProvider' => $dataProvider,
        'showPageSummary' => true,
        'columns' => [
            [
                'label' => 'Номер заказа',
                'attribute' => 'id',
                'format' => 'raw',
                'vAlign' => \kartik\grid\GridView::ALIGN_MIDDLE,
                'value' => function (\backend\models\OrderBarcodeTracking $orderBarcodeTracking) {
                    $orderViewLink = \yii\helpers\Html::a($orderBarcodeTracking->id, ['order/view', 'id' => $orderBarcodeTracking->id]);
                    $orderUpdateLink = \yii\helpers\Html::a('<i class="fa fa-pencil"></i>', ['order/update', 'id' => $orderBarcodeTracking->id]);
                    
                    $popoverContent = '';
                    
                    if ($orderBarcodeTracking->name) $popoverContent .= "<b>Имя заказчика</b>: {$orderBarcodeTracking->name}<br>";
                    if ($orderBarcodeTracking->address) $popoverContent .= "<b>Адрес</b>: {$orderBarcodeTracking->address}<br>";
                    if ($orderBarcodeTracking->email) $popoverContent .= "<b>Почта</b>: {$orderBarcodeTracking->email}<br>";
                    
                    /** @todo Отформатировать номер телефона */
                    if ($orderBarcodeTracking->phone) $popoverContent .= "<b>Телефон</b>: {$orderBarcodeTracking->phone}<br>";
                    
                    $orderCost = $orderBarcodeTracking->orderCost ? \Yii::$app->formatter->asCurrency($orderBarcodeTracking->orderCost, $orderBarcodeTracking->currency_code) : false;
                    if ($orderBarcodeTracking->orderCost) $popoverContent .= "<b>Стоимость заказа с доставкой</b>: {$orderCost}<br>";
                    
                    if ($orderBarcodeTracking->productCount) $popoverContent .= "<b>Количество товаров</b>: {$orderBarcodeTracking->productCount}<br>";
                    
                    $quickInfoButton = \yii\helpers\Html::button('<i class="fa fa-info"></i>', [
                        'data-content' => $popoverContent,
                        'data-toggle' => 'popover',
                        'data-trigger' => 'hover click',
                        'data-html' => 'true',
                    ]);
                    
                    $output = "{$orderUpdateLink}&nbsp;{$orderViewLink}&nbsp;{$quickInfoButton}";
                    
                    if (preg_match('/^\d{14}$/', $orderBarcodeTracking->track_code)) {
                        $lnk = \yii\helpers\Html::a('<i class="fa fa-link"></i>', 'https://modnayamoda.by/barcode/' . $orderBarcodeTracking->track_code, [
                            'target' => '_blank',
                        ]);
                        
                        $output .= "&nbsp;{$lnk}";
                    }
                    
                    return $output;
                },
            ],
            [
                'label' => 'Трек-номер',
                'attribute' => 'track_code',
                'format' => 'raw',
                'value' => function (\backend\models\OrderBarcodeTracking $orderBarcodeTracking) {
                    return \yii\helpers\Html::textInput('track_code', $orderBarcodeTracking->track_code, [
                        'class' => 'form-control',
                        'data-id' => $orderBarcodeTracking->id,
                        'data-name' => 'track_code',
                        'disabled' => (bool) preg_match('/^\d{14}$/', $orderBarcodeTracking->track_code), // for russian post tracking only
                    ]);
                },
            ],
            [
                'label' => 'Стоимость доставки, ₽',
                'attribute' => 'delivery_cost_ru',
                'format' => 'raw',
                'value' => function (\backend\models\OrderBarcodeTracking $orderBarcodeTracking) {
                    return \yii\helpers\Html::textInput('delivery_cost_ru', $orderBarcodeTracking->delivery_cost_ru, [
                        'class' => 'form-control',
                        'data-id' => $orderBarcodeTracking->id,
                        'data-name' => 'delivery_cost_ru',
                        'placeholder' => '0,00',
                        'type' => 'number',
                        'step' => 0.01,
                        'min' => 0,
                    ]);
                },
                'pageSummary' => function () use ($dataProvider) {
                    $value = (clone $dataProvider->query)->sum('delivery_cost_ru');
                    return \Yii::$app->formatter->asDecimal($value ?? 0, 2);
                },
            ],
            [
                'label' => 'Стоимость доставки, BYN',
                'attribute' => 'delivery_cost_by',
                'format' => 'raw',
                'value' => function (\backend\models\OrderBarcodeTracking $orderBarcodeTracking) {
                    return \yii\helpers\Html::textInput('delivery_cost_by', $orderBarcodeTracking->delivery_cost_by, [
                        'class' => 'form-control',
                        'data-id' => $orderBarcodeTracking->id,
                        'data-name' => 'delivery_cost_by',
                        'placeholder' => '0,00',
                        'type' => 'number',
                        'step' => 0.01,
                        'min' => 0,
                    ]);
                },
                'pageSummary' => function () use ($dataProvider) {
                    $value = (clone $dataProvider->query)->sum('delivery_cost_by');
                    return \Yii::$app->formatter->asDecimal($value ?? 0, 2);
                },
            ],
            [
                'label' => 'Стоимость доставки, $',
                'attribute' => 'delivery_cost_us',
                'format' => 'raw',
                'value' => function (\backend\models\OrderBarcodeTracking $orderBarcodeTracking) {
                    return \yii\helpers\Html::textInput('delivery_cost_us', $orderBarcodeTracking->delivery_cost_us, [
                        'class' => 'form-control',
                        'data-id' => $orderBarcodeTracking->id,
                        'data-name' => 'delivery_cost_us',
                        'placeholder' => '0,00',
                        'type' => 'number',
                        'step' => 0.01,
                        'min' => 0,
                    ]);
                },
                'pageSummary' => function () use ($dataProvider) {
                    $value = (clone $dataProvider->query)->sum('delivery_cost_us');
                    return \Yii::$app->formatter->asDecimal($value ?? 0, 2);
                },
            ],
            [
                'label' => 'Итого с доставкой',
                'attribute' => 'orderCost',
//                'format' => ['decimal', 2],
                'value' => function ($model) {
                    return Yii::$app->formatter->asCurrency($model->orderCost, $model->currency_code);
                },
                'pageSummary' => function () use ($dataProvider) {
                    $orderCostSummary = (clone $dataProvider->query)->sum('orderCost');
                    return \Yii::$app->formatter->asDecimal($orderCostSummary, 2);
                },
            ],
            [
                'label' => 'Время изменения трек-номера',
                'attribute' => 'track_code_edit_at',
                'vAlign' => \kartik\grid\GridView::ALIGN_MIDDLE,
                'value' => function (\backend\models\OrderBarcodeTracking $orderBarcodeTracking) {
                    return $orderBarcodeTracking->track_code_edit_at ? \Yii::$app->formatter->asDatetime($orderBarcodeTracking->track_code_edit_at) : false;
                },
            ],
            [
                'label' => 'Нужно отправить трек-номер по SMS',
                'attribute' => 'send_track_code_by_sms',
                'format' => 'raw',
                'vAlign' => \kartik\grid\GridView::ALIGN_MIDDLE,
                'value' => function (\backend\models\OrderBarcodeTracking $orderBarcodeTracking) {
                    return \yii\helpers\Html::checkbox('send_track_code_by_sms', $orderBarcodeTracking->send_track_code_by_sms, [
                        'data-id' => $orderBarcodeTracking->id,
                        'data-name' => 'send_track_code_by_sms',
                    ]);
                },
            ],
            [
                'label' => 'Дата отправки',
                'attribute' => 'sent_at',
                'format' => 'date',
            ],
        ],
    ]); ?>
</div>
