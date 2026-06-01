<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model common\models\Sku */
/* @var $form yii\widgets\ActiveForm */
/* @var $brands \common\models\Brand[] */
/* @var $sizes \common\models\Size [] */

\backend\assets\ChosenAsset::register($this);
?>

<div class="sku-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'product_id')->textInput() ?>

    <?= $form->field($model, 'brand_id', ['options' => ['class' => '']])
        ->dropDownList(ArrayHelper::map($brands, 'id', 'name'), ['prompt' => ''])->label('Бренд'); ?>

    <?= $form->field($model, 'vendor_code')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'size_id', ['options' => ['class' => '']])
        ->dropDownList(ArrayHelper::map($sizes, 'id', 'value'), ['prompt' => ''])->label('Размер'); ?>

    <?= $form->field($model, 'manufacturer_color')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'barcode')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'quantity_in_stock')->textInput() ?>

    <?= $form->field($model, 'quantity_manufacturer')->textInput() ?>

    <?= $form->field($model, 'quantity_reserved_stock')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
