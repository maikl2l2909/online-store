<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $form yii\widgets\ActiveForm */
/* @var $model \frontend\modules\user\models\LoginForm */

$this->title = Yii::t('frontend', 'Login');
$this->params['breadcrumbs'][] = $this->title;

$this->registerCssFile('/css/user-sign-in.css', ['depends' => \frontend\assets\FrontendAsset::class]);
?>
<section class="header">
    <h1>МОДНАЯ МОДА</h1>
</section>
<div style="display: flex; flex-direction: column;">
    <div class="site-login mdc-card mdc-card--outlined">
        <h2 class="mdc-typography--headline6" style="text-align: center">Вход</h2>
        <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

        <?php echo $form->field($model, 'identity', ['options' => ['class' => 'identity']])->textInput(['class' => 'mdc-text-field__input'])->label('E-mail') ?>

        <div style="color:#0066c0; margin:0 0; float: right;">
            <?php echo Yii::t('frontend', '<a href="{link}">Forgot your password?</a>', [
                'link'=>yii\helpers\Url::to(['sign-in/request-password-reset'])
            ]) ?>
        </div>
        <?php echo $form->field($model, 'password', ['options' => ['class' => 'password']])->passwordInput(['class' => 'mdc-text-field__input']) ?>

        <div class="buttons-group">
            <!--<a class="mdc-button">Зарегистрироваться</a>-->

            <?= Html::submitButton(Yii::t('frontend', 'Login'), ['class' => 'mdc-button mdc-button--raised login', /*'style' => 'width:100%',*/  'name' => 'login-button']) ?>
        </div>




        <?php echo $form->field($model, 'rememberMe')->checkbox() ?>

        <?php echo Html::a(Yii::t('frontend', 'Need an account? Sign up.'), ['signup'], ['style' => 'width:100%', 'class' => 'mdc-button signup']); ?>

        <?php ActiveForm::end(); ?>

        <hr>

        <h2 class="mdc-typography--headline6" style="text-align: center;">Войти на сайт через</h2>

        <div>
            <?php $authAuthChoice = yii\authclient\widgets\AuthChoice::begin([
                'baseAuthUrl' => ['/user/sign-in/oauth'],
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
                        <li><?= Html::a( '<span class="auth-icon ' . $client->name . '" style="background: url(/img/odnoklassniki.ico) no-repeat;"></span>', ['/user/sign-in/oauth', 'authclient'=> $client->name, ], ['class' => "auth-link  "]) ?></li>
                    <?php } else { ?>
                        <li><?= Html::a( '<span class="auth-icon ' . $client->name . '"></span>', ['/user/sign-in/oauth', 'authclient'=> $client->name, ], ['class' => "auth-link  "]) ?></li>
                    <?php }?>
                <?php endforeach; ?>
            </ul>
            <?php yii\authclient\widgets\AuthChoice::end(); ?>
        </div>
    </div>
</div>
