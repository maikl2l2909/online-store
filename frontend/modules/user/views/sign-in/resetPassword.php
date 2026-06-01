<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $form yii\widgets\ActiveForm */
/* @var $model \frontend\modules\user\models\ResetPasswordForm */

$this->title = Yii::t('frontend', 'Reset password');
$this->params['breadcrumbs'][] = $this->title;
?>
<div style="display: flex; flex-direction: column; height: 90%">
    <div style="margin: 7% auto;">
        <div style="margin: 20px 0">
            <div style="text-align: center; font-weight: bold; font-size: 18px">
                <a href="<?= Yii::$app->request->hostInfo ?>">МОДНАЯ МОДА</a>
            </div>
        </div>
        <div class="site-reset-password">
            <h1><?php echo Html::encode($this->title) ?></h1>
            <div>
                <div>
                    <?php $form = ActiveForm::begin(['id' => 'reset-password-form']); ?>
                    <?php echo $form->field($model, 'password')->passwordInput() ?>
                    <div class="form-group">
                            <span class="bt2n">
                                <span class="button-inner">
                                    <?= Html::submitButton(Yii::t('frontend', 'Save'), ['class' => 'button-text', 'style' => 'width:100%', 'name' => 'signup-button']) ?>
                                </span>
                            </span>
                    </div>
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>