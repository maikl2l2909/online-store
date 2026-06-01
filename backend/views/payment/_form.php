<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use common\enums\Country;

/* @var $this yii\web\View */
/* @var $model common\models\Payment */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="payment-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
    
    <?= $form->field($model, 'country')->dropDownList(Country::getAll(), ['prompt' => '']) ?>
    
    <?= $form->field($model, 'active')->checkbox() ?>

    <?= $form->field($model, 'type')->dropDownList(\common\models\Payment::getPaymentTypes(), ['prompt' => '']) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
