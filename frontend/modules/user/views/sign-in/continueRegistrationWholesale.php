<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $form yii\widgets\ActiveForm */
/* @var $model \frontend\modules\user\models\SignupForm */

$this->title = Yii::t('frontend', 'Signup');
$this->params['breadcrumbs'][] = $this->title;
$this->params['body-class'] = 'login-page';
?>

<div class="login-box" style="width: 360px; margin: 7% auto;">
    <div class="login-logo" style="font-size: 35px;text-align: center;margin-bottom: 25px;font-weight: 300;">
        <?php echo Html::encode($this->title) ?> через социальную сеть
    </div><!-- /.login-logo -->
    <div class="header"></div>
    <div class="login-box-body">
        <?php $form = ActiveForm::begin(['id' => 'form-signup']); ?>
        <div class="body">
            <?php if (!$model->email) { echo  $form->field($model, 'email'); } else { echo  $form->field($model, 'email')->hiddenInput()->label(false); } ?>
            <?php echo $form->field($model, 'userPhone') ?>
            <?php echo $form->field($model, 'password')->passwordInput()->hiddenInput()->label(false) ?>
        </div>
        <div class="footer">
            <?php echo Html::submitButton('Зарегистрировать', [
                'class' => 'btn btn-primary btn-flat btn-block',
                'name' => 'login-button'
            ]) ?>
        </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>