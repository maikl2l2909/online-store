<?php
/* @var $this \yii\web\View */
/* @var $searchModel \backend\models\search\OrderBarcodeTrackingSearch */
?>

<div class="OrderBarcodeTrackingSearch">
    <?php $form = \yii\widgets\ActiveForm::begin(['action' => ['index'], 'method' => 'get']); ?>
    
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-4"><?= $form->field($searchModel, 'id')->textInput()->label('Номер заказа') ?></div>
            <div class="col-md-4"><?= $form->field($searchModel, 'name')->textInput()->label('Имя заказчика') ?></div>
            <div class="col-md-4"><?= $form->field($searchModel, 'address')->textInput()->label('Адрес') ?></div>
        </div>
        <div class="row">
            <div class="col-md-4"><?= $form->field($searchModel, 'delivery_id')->dropDownList(\common\models\Delivery::getDeliveryColumn(), ['prompt' => ''])->label('Способ доставки') ?></div>
            <div class="col-md-4"><?= $form->field($searchModel, 'payment_id')->dropDownList(\common\models\Payment::getPaymentColumn(), ['prompt' => ''])->label('Способ оплаты') ?></div>
            <div class="col-md-4"><?= $form->field($searchModel, 'transport_company_id')->dropDownList(\common\models\TransportCompany::getTransportCompanyColumn(), ['prompt' => ''])->label('Транспортная компания') ?></div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <?php echo $form->field($searchModel, 'trackCodeEditAt')->widget(\kartik\date\DatePicker::class, [
                    'type' => \kartik\date\DatePicker::TYPE_INPUT,
                    'pluginOptions' => [
                        'format' => 'yyyy-mm-dd',
                        'todayHighlight' => true,
                        'autoclose' => true,
                    ],
                ])->label('Дата изменения трек-номера'); ?>
            </div>
            <div class="col-md-4">
                <?php echo $form->field($searchModel, 'sentAt')->widget(\kartik\date\DatePicker::class, [
                    'type' => \kartik\date\DatePicker::TYPE_INPUT,
                    'pluginOptions' => [
                        'format' => 'yyyy-mm-dd',
                        'todayHighlight' => true,
                        'autoclose' => true,
                    ],
                ])->label('Дата отправки заказа'); ?>
            </div>
            <div class="col-md-4"></div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <?= \yii\helpers\Html::submitButton('Найти', ['class' => 'btn btn-primary']) ?>
                    <?= \yii\helpers\Html::a('Сбросить', ['order-barcode-tracking/index'], ['class' => 'btn btn-default']) ?>
                </div>
            </div>
        </div>
    </div>
    
    <?php \yii\widgets\ActiveForm::end(); ?>
</div>
