<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\enums\SurchargeStatus;

/* @var $this yii\web\View */
/* @var $model common\models\CommonSurcharge */
/* @var $form yii\bootstrap\ActiveForm */
?>

<div class="common-surcharge-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php echo $form->errorSummary($model); ?>

    <?/*= $form->field($model, 'retail_absolute_surcharge')->textInput(['maxlength' => true]) */?>
    <?= $form->field($model, 'retail_relative_surcharge')->textInput(['maxlength' => true]) ?>
   <!-- <?/*= $form->field($model, 'retail_surcharge_status')->inline()->radioList(SurchargeStatus::getAll()) */?>

    <?/*= $form->field($model, 'wholesale_absolute_surcharge')->textInput(['maxlength' => true]) */?>
    <?/*= $form->field($model, 'wholesale_relative_surcharge')->textInput(['maxlength' => true]) */?>
    --><?/*= $form->field($model, 'wholesale_surcharge_status')->inline()->radioList(SurchargeStatus::getAll()) */?>

    <div class="form-group">
        <?php echo Html::submitButton($model->isNewRecord ? 'Create' : 'Редактировать', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
