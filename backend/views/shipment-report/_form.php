<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\ShipmentReport */
/* @var $form yii\widgets\ActiveForm */
/* @var $orders \common\models\Order [] */
?>

<div class="shipment-report-form">

    <?php $form = ActiveForm::begin(); ?>

    <?/*= $form->field($model, 'shipment_id')->textInput() */?>

    <?/*= $form->field($model, 'data')->textarea(['rows' => 6]) */?>

    <?php $orders = $shipmentReportData['orders']; ?>

    <?php foreach ($orders as $order_id => $order) { ?>
        <div class="form-group">
            <label><?= $order_id . ' : ' ?></label>
            <?= Html::textInput('Order[' . $order_id .'][evaluation]', $order['evaluation'] ,['data' => ['order_id' => $order_id]]) ?>
            <?= Html::textInput('Order[' . $order_id .'][imposedPayment]', $order['imposedPayment'] ,['data' => ['order_id' => $order_id]]) ?>
        </div>
    <?php } ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
