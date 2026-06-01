<?php
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \frontend\modules\user\models\WholesaleSignupForm */

$this->title = 'Регистрация';
$this->params['breadcrumbs'][] = $this->title;
$this->params['body-class'] = 'login-page';
?>
<div class="login-box" style="width: 360px; margin: 7% auto;">
    <div class="login-logo" style="font-size: 35px;text-align: center;margin-bottom: 25px;font-weight: 300;">
        <?php echo Html::encode($this->title) ?>
    </div><!-- /.login-logo -->
    <div class="header"></div>
    <div class="login-box-body">
        <?php $form = ActiveForm::begin(['id' => 'form-signup', 'action' => ['/user/sign-in/wholesale-signup']]); ?>
        <div class="body">
            <?php echo $form->field($model, 'username') ?>
            <?php echo $form->field($model, 'email') ?>
            <?php echo $form->field($model, 'userPhone') ?>
        </div>
        <div class="footer">
            <?php echo Html::submitButton('Зарегистрировать', [
                'class' => 'btn btn-primary btn-flat btn-block',
                'name' => 'login-button'
            ]) ?>
        </div>
        <div style="text-align: center; margin-bottom: 10px; font-weight: 500">Войти на сайт через</div>
        <div>
            <?php $authAuthChoice = yii\authclient\widgets\AuthChoice::begin([
                'baseAuthUrl' => ['/user/sign-in/oauth-wholesale'],
                'popupMode' => false,
                'options' => [
                    'style' => 'display:flex; justify-content:center;',
                ],
                'autoRender' => false,
            ]); ?>
            <ul class="auth-clients">
                <?php foreach ($authAuthChoice->getClients() as $client): ?>
                    <?php
                    if ($client->name == 'odnoklassniki') { ?>
                        <li><?= Html::a( '<span class="auth-icon ' . $client->name . '" style="background: url(/img/odnoklassniki.ico) no-repeat;"></span>', ['/user/sign-in/oauth-wholesale', 'authclient'=> $client->name, ], ['class' => "auth-link  "]) ?></li>
                    <?php } else { ?>
                        <li><?= Html::a( '<span class="auth-icon ' . $client->name . '"></span>', ['/user/sign-in/oauth-wholesale', 'authclient'=> $client->name, ], ['class' => "auth-link  "]) ?></li>
                    <?php }?>
                <?php endforeach; ?>
            </ul>
            <?php yii\authclient\widgets\AuthChoice::end(); ?>
        </div>
        <?php ActiveForm::end(); ?>
    </div>

</div>