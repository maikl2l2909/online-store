<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model common\models\Sku */
/* @var $form yii\widgets\ActiveForm */
/* @var $brands \common\models\Brand[] */
/* @var $sizes \common\models\Size [] */

?>

<div class="sku-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'product_id')->hiddenInput()->label(false) ?>

    <?= $form->field($model, 'brand_id')->hiddenInput()->label(false) ?>

    <?= $form->field($model, 'vendor_code')->hiddenInput(['maxlength' => true])->label(false) ?>

    <?= $form->field($model, 'size_id', ['options' => ['class' => '']])
        ->dropDownList(ArrayHelper::map($sizes, 'id', 'value'), ['prompt' => ''])->label('Размер'); ?>

    <?//= $form->field($model, 'barcode')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'manufacturer_color')->hiddenInput(['maxlength' => true])->label(false) ?>

    <?= $form->field($model, 'quantity_in_stock')->textInput() ?>

    <?= $form->field($model, 'quantity_manufacturer')->hiddenInput()->label(false) ?>

    <?= $form->field($model, 'quantity_reserved_stock')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
