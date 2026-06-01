<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $form yii\widgets\ActiveForm */
/* @var $model \frontend\modules\user\models\SignupForm */

$this->title = Yii::t('frontend', 'Signup');
$this->params['breadcrumbs'][] = $this->title;
?>

<div style="margin: 20px 0">
    <div style="text-align: center; font-weight: bold; font-size: 18px">
        <a href="<?= Yii::$app->request->hostInfo ?>">МОДНАЯ МОДА</a>
    </div>
</div>

<div class="site-signup">
    <h1 style="margin-bottom: 10px; text-align: center;"><?php echo Html::encode($this->title) ?> через социальную сеть</h1>
    <div>
        <div>
            <?php $form = ActiveForm::begin(['id' => 'form-signup']); ?>
            <?php echo $form->field($model, 'username') ?>
            <?php echo $form->field($model, 'email') ?>
            <?php echo $form->field($model, 'password')->passwordInput()->hiddenInput()->label(false) ?>
            <?php echo $form->field($model, 'userPhone') ?>
            <div class="form-group">
                    <span class="bt2n">
                        <span class="button-inner">
                            <?= Html::submitButton(Yii::t('frontend', 'Signup'), ['class' => 'button-text', 'style' => 'width:100%', 'name' => 'signup-button']) ?>
                        </span>
                    </span>
            </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
