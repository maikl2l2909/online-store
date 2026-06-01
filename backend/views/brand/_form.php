<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\web\JsExpression;
use common\enums\SurchargeStatus;

/* @var $this yii\web\View */
/* @var $model common\models\Brand */
/* @var $form yii\widgets\ActiveForm */
?>
<div class="brand-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
    
    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <?php if(Yii::$app->user->can('administrator')) { ?>
        <?= $form->field($model, 'retail_absolute_surcharge')->textInput(['maxlength' => true]) ?>
        <?= $form->field($model, 'retail_relative_surcharge')->textInput(['maxlength' => true]) ?>
        <?= $form->field($model, 'retail_surcharge_status')->inline()->radioList(SurchargeStatus::getAll()) ?>

        <?= $form->field($model, 'wholesale_absolute_surcharge')->textInput(['maxlength' => true]) ?>
        <?= $form->field($model, 'wholesale_relative_surcharge')->textInput(['maxlength' => true]) ?>
        <?= $form->field($model, 'wholesale_surcharge_status')->inline()->radioList(SurchargeStatus::getAll()) ?>
    <?php } ?>

    <?= $form->field($model, 'status')->checkbox() ?>

    <?= $form->field($model, 'vendor_id')->dropDownList(\yii\helpers\ArrayHelper::map(\common\models\Vendor::find()->all(), 'id', 'name'),['maxlength' => true, 'prompt' => '']) ?>
    
    <?= $form->field($model, 'comment')->textarea() ?>

    <?= $form->field($model, 'photo')->widget(
        \trntv\filekit\widget\Upload::className(),
        [
            'url' => ['file-storage/upload'],
            'sortable' => false,
            'acceptFileTypes' => new JsExpression('/(\.|\/)(gif|jpe?g|png|tif?f|bmp|webp)$/i'),
            'maxFileSize' => 10000000, // 10 MiB
            'maxNumberOfFiles' => 1
        ]);
    ?>

    <?= $form->field($model, 'prepayment')->checkbox() ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('common', 'Create') : Yii::t('common', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
