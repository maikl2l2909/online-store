<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\Review */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="review-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'product_id')->textInput() ?>

    <?= $form->field($model, 'user_id')->textInput() ?>

    <?= $form->field($model, 'review')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'status')->checkbox() ?>

    <?= $form->field($model, 'rating')->textInput() ?>

    <?= $form->field($model, 'reviewer_name')->textInput() ?>

    <?= $form->field($model, 'city_name')->textInput() ?>

    <?//= $form->field($model, 'created_at')->textInput() ?>

    <?= $form->field($model, 'created_at')->label('Когда')->widget('trntv\yii\datetime\DateTimeWidget', [
        'clientOptions' => [
            'stepping' => 15,
            'defaultDate' => new \yii\web\JsExpression('moment(new Date()).hours(19).minutes(0)'),
            'allowInputToggle' => false,
            'sideBySide' => true,
            'locale' => 'ru-cn',
            'widgetPositioning' => [
                'horizontal' => 'auto',
                'vertical' => 'auto',
            ],
        ],
    ]); ?>

    <?= $form->field($model, 'reCaptcha')
        ->widget(\himiklab\yii2\recaptcha\ReCaptcha::class, [
            'size' => \himiklab\yii2\recaptcha\ReCaptcha::SIZE_INVISIBLE,
        ])
        ->label(false); ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
