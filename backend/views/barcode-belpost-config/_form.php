<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\BarcodeBelpostConfig */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="barcode-belpost-config-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'barcode_current')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'barcode_last')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
