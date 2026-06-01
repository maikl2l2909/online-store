<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Neighbourhood;

/* @var $this yii\web\View */
/* @var $model courier\models\search\VendorSearch */
/* @var $form yii\bootstrap\ActiveForm */
?>

<div class="vendor-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?php // echo $form->field($model, 'id') ?>

    <?php echo $form->field($model, 'name') ?>

    <?php // echo $form->field($model, 'email') ?>

    <?php // echo $form->field($model, 'phone') ?>

    <?php // echo $form->field($model, 'country') ?>

    <?php // echo $form->field($model, 'city') ?>

    <?php echo $form
        ->field($model, 'neighbourhood_id')
        ->dropDownList(Neighbourhood::getListName(), ['prompt' => ''])
        ->label(Yii::t('backend', 'Neighbourhood'))
    ; ?>

    <?php // echo $form->field($model, 'address') ?>

    <?php // echo $form->field($model, 'lat') ?>

    <?php // echo $form->field($model, 'lon') ?>

    <div class="form-group">
        <?php echo Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?php echo Html::a('Reset', ['index'], ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
