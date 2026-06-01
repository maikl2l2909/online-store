<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Добавить заказ к отправке';

?>
<div>

    <div>

        <?php $form = ActiveForm::begin([
            'action' => ['shipment/add-order-to-shipment', 'shipmentID' => $shipmentID]
        ]); ?>

        <?= $form->field($order, 'id')->textInput(); ?>

        <div class="form-group">
            <?= Html::submitButton('Добавить', ['class' => 'btn btn-primary']) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>

</div>