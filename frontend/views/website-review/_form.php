<?php $form = \yii\bootstrap\ActiveForm::begin(); ?>
    <?= $form->field($inputForm, 'name') ?>
    <?= $form->field($inputForm, 'phone') ?>
    <?= $form->field($inputForm, 'content')->textarea(['rows' => 6]) ?>
    <div class="form-group">
        <?= \yii\helpers\Html::submitButton('Добавить отзыв', ['class' => 'btn btn-success']) ?>
    </div>
<?php \yii\bootstrap\ActiveForm::end(); ?>