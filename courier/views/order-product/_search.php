<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

/* @var $this yii\web\View */
/* @var $model courier\models\search\OrderProductSearch */
/* @var $form yii\bootstrap\ActiveForm */
?>

<div class="order-product-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?php echo $form->field($model, 'id') ?>

    <?php echo $form->field($model, 'order_id') ?>

    <?php echo $form->field($model, 'product_id') ?>

    <?php echo $form->field($model, 'variants') ?>

    <?php echo $form->field($model, 'quantity') ?>

    <?php // echo $form->field($model, 'size') ?>

    <?php // echo $form->field($model, 'price_retail_final') ?>

    <?php // echo $form->field($model, 'price_wholesale_final') ?>

    <?php // echo $form->field($model, 'stocked_at') ?>

    <?php // echo $form->field($model, 'courier_status') ?>

    <?php // echo $form->field($model, 'courier_comment') ?>

    <?php // echo $form->field($model, 'payment_method') ?>

    <?php // echo $form->field($model, 'staffed') ?>

    <?php // echo $form->field($model, 'status') ?>

    <?php // echo $form->field($model, 'vendor_status') ?>

    <?php // echo $form->field($model, 'vendor_comment') ?>

    <div class="form-group">
        <?php echo Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?php echo Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
