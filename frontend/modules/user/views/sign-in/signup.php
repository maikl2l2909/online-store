<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $form yii\widgets\ActiveForm */
/* @var $model \frontend\modules\user\models\SignupForm */

$this->title = Yii::t('frontend', 'Signup');
$this->params['breadcrumbs'][] = $this->title;

$this->registerCssFile('/css/user-sign-in.css', ['depends' => \frontend\assets\FrontendAsset::class]);
?>
<section class="header">
    <h1>МОДНАЯ МОДА</h1>
</section>
<div style="display: flex; flex-direction: column;">
    <div class="site-signup">
            <h2 class="mdc-typography--headline6" style="margin-bottom: 10px;">Регистрация</h2>
            <div>
                <div>
                    <?php $form = ActiveForm::begin(['id' => 'form-signup']); ?>
                    <?php echo $form->field($model, 'username')->textInput(['class' => 'mdc-text-field__input']) ?>
                    <?php echo $form->field($model, 'email')->textInput(['class' => 'mdc-text-field__input']) ?>
                    <?php echo $form->field($model, 'password')->passwordInput(['class' => 'mdc-text-field__input']) ?>
                    <?php echo $form->field($model, 'userPhone')->textInput(['class' => 'mdc-text-field__input']) ?>
                    <div class="form-group">
                        <span class="bt2n">
                            <span class="button-inner">
                                <?= Html::submitButton(Yii::t('frontend', 'Signup'), ['class' => 'mdc-button mdc-button--raised login', 'style' => 'width:100%', 'name' => 'signup-button']) ?>
                            </span>
                        </span>
                    </div>
                    <div style="text-align: center; margin-bottom: 10px; font-weight: 500">Зарегистрироваться через</div>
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
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>