<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use common\models\{Country, City, Neighbourhood};

/* @var $this yii\web\View */
/* @var $model common\models\Vendor */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="vendor-form">

    <?php $form = ActiveForm::begin([
        'options' => [
            'class' => 'row'
        ],
        'fieldConfig' => [
            'options' => [
                'class' => 'col-sm-4',
            ],
            'labelOptions' => [
                'style' => 'font-weight: 500'
            ],
        ],
    ]); ?>

    <?= $form->field($model, 'name', ['options' => ['class' => 'col-sm-6 col-md-5 col-lg-3']])->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'email', ['options' => ['class' => 'col-sm-6 col-md-4 col-lg-3']])->textInput(['maxlength' => true])->label('Электронная почта') ?>
    
    <?= $form->field($model, 'phone', ['options' => ['class' => 'col-sm-3 col-md-3 col-lg-2']])->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'skype', ['options' => ['class' => 'col-sm-3 col-md-3 col-lg-2']])->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'viber', ['options' => ['class' => 'col-sm-3 col-md-3 col-lg-2']])->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'contact_method', ['options' => ['class' => 'col-sm-3 col-md-3 col-lg-2']])->dropDownList(\common\enums\VendorContactMethod::listData(),['prompt' => '', 'maxlength' => true]) ?>

    <?= $form->field($model, 'return_policy', ['options' => ['class' => 'col-sm-3 col-md-3 col-lg-2']])->dropDownList(\common\enums\ReturnPolicy::listData(),['prompt' => '', 'maxlength' => true]) ?>

    <div class="clearfix"></div>

    <?= $form->field($model, 'status', ['options' => ['class' => 'col-sm-3 col-md-3 col-lg-2']])->checkbox() ?>

    <div class="clearfix"></div>

    <?= $form->field($model, 'comment', ['options' => ['class' => 'col-sm-12']])->textarea(['rows' => 6]) ?>

    <div class="clearfix"></div>

    <div class="h3 col-md-12">Адрес склада</div>

    <?= $form->field($model, 'country_id', ['options' => ['class' => 'col-lg-2']])
        ->dropDownList(Country::getListName(), ['prompt' => ''])
        ->label('Страна') ?>
    
    <?= $form->field($model, 'city_id', ['options' => ['class' => 'col-lg-3']])
        ->dropDownList(City::getListName(), ['prompt' => ''])
        ->label('Город') ?>
    
    <?= $form->field($model, 'neighbourhood_id', ['options' => ['class' => 'col-lg-2']])->dropDownList(Neighbourhood::getListName(), ['prompt' => ''])->label('Район') ?>
    
    <?= $form->field($model, 'address', ['options' => ['class' => 'col-sm-8 col-lg-5']])->textInput(['maxlength' => true])->label('Адрес') ?>
    
    <?= $form->field($model, 'lat', ['options' => ['class' => 'col-xs-6 col-sm-2']])
        ->textInput(['maxlength' => true])->label('Широта') ?>
    
    <?= $form->field($model, 'lon', ['options' => ['class' => 'col-xs-6 col-sm-2']])
        ->textInput(['maxlength' => true])->label('Долгота') ?>

    <div class="clearfix"></div>

    <br>

    <div class="form-group col-xs-12 col-sm-2 col-lg-2" style="display: flex; align-items: right; justify-content: flex-end">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Save') : Yii::t('backend', 'Save'),
            ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary', 'style' => 'width: 100%']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
