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
    <h1 style="margin-bottom: 10px;"><?php echo Html::encode($this->title) ?></h1>
    <div>
        <div>
            <?php $form = ActiveForm::begin(['id' => 'form-signup']); ?>
                <?php echo $form->field($model, 'username') ?>
                <?php echo $form->field($model, 'email') ?>
                <?php echo $form->field($model, 'password')->passwordInput() ?>
                <div class="form-group">
                    <span class="bt2n">
                        <span class="button-inner">
                            <?= Html::submitButton(Yii::t('frontend', 'Signup'), ['class' => 'button-text', 'style' => 'width:100%', 'name' => 'signup-button']) ?>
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
