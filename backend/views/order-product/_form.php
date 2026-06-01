<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\OrderProduct */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="order-product-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'order_id')->textInput() ?>

    <?= $form->field($model, 'product_id')->textInput() ?>

    <?= $form->field($model, 'variants')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'price')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'quantity')->textInput() ?>

    <?php echo $form->field($model, 'payment_method')->dropDownList([
        '0' => 'Наличный',
        '1' => 'Безналичный',
    ], ['prompt' => '-']) ?>

    <?php echo $form->field($model, 'courier_status')->dropDownList([
        'Нет в наличии'  => 'Нет в наличии',
        'Ожидается'      => 'Ожидается',
        'В другом цвете' => 'В другом цвете',
        'Укомплектовано' => 'Укомплектовано',
    ], ['prompt' => '-']) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
