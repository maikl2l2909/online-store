<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\web\JsExpression;

/* @var $this yii\web\View */
/* @var $model common\models\Banner */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="banner-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'link')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'status')->dropDownList([
        STATUS_INACTIVE => 'Неактивно',
        STATUS_ACTIVE   => 'Активно',
        STATUS_DELETED  => 'Удалено',
    ], ['prompt' => '-']) ?>

    <?= $form->field($model, 'order')->textInput() ?>

    <?= $form->field($model, 'show')->dropDownList([
        '1' => '1',
        '2' => '2',
        '3' => '3',
        '4' => '4',
    ], ['prompt' => '-']) ?>

    <?= $form->field($model, 'locale')->textInput() ?>

    <?= $form->field($model, 'version')->dropDownList([
        \common\models\Banner::DESKTOP_VERSION => 'декстопная версия',
        \common\models\Banner::MOBILE_VERSION => 'мобильная версия'
    ], ['prompt' => '']) ?>

    <?= $form->field($model, 'photos')->widget(
        \trntv\filekit\widget\Upload::className(),
        [
            'url' => ['file-storage/upload'],
            'sortable' => true,
            'acceptFileTypes' => new JsExpression('/(\.|\/)(gif|jpe?g|png|tif?f|bmp|webp)$/i'),
            'maxFileSize' => 10000000, // 10 MiB
            'maxNumberOfFiles' => 10
        ]);
    ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
