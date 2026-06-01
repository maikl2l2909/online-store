<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $form yii\widgets\ActiveForm */
/* @var $model \frontend\modules\user\models\PasswordResetRequestForm */

$this->title =  Yii::t('frontend', 'Request password reset');
$this->params['breadcrumbs'][] = $this->title;
?>
<div style="display: flex; flex-direction: column; height: 90%">
    <div style="margin: 7% auto;">
        <div style="margin: 20px 0">
            <div style="text-align: center; font-weight: bold; font-size: 18px">
                <a href="<?= Yii::$app->request->hostInfo ?>">МОДНАЯ МОДА</a>
            </div>
        </div>

        <div class="site-request-password-reset">
            <h1 style="margin-bottom: 10px;"><?php echo Html::encode($this->title) ?></h1>
            <div>
                <div>
                    <?php $form = ActiveForm::begin(['id' => 'request-password-reset-form']); ?>
                    <?php echo $form->field($model, 'email') ?>
                    <div class="form-group">
                        <span class="bt2n">
                            <span class="button-inner">
                                <?= Html::submitButton(Yii::t('frontend', 'Reset password'), ['class' => 'button-text', 'style' => 'width:100%', 'name' => 'signup-button']) ?>
                            </span>
                        </span>
                    </div>
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>