<div class="website-review-form">
    <?php $form = \yii\bootstrap\ActiveForm::begin(); ?>
        <?= $form->field($model, 'name') ?>
        <?= $form->field($model, 'phone') ?>
        <?= $form->field($model, 'content')->textarea(['rows' => 6]) ?>
        <?= $form->field($model, 'active')->checkbox() ?>

        <?= $form->field($model, 'created_at')->label('Когда')->widget('trntv\yii\datetime\DateTimeWidget', [
            'clientOptions' => [
                'stepping' => 1,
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
    
        <div class="form-group">
            <?= \yii\helpers\Html::submitButton(Yii::t('backend', 'Save'), ['class' => 'btn btn-success']) ?>
        </div>
    <?php \yii\bootstrap\ActiveForm::end(); ?>
</div>