<?php

use trntv\filekit\widget\Upload;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\bootstrap\Tabs;

/* @var $this yii\web\View */
/* @var $model common\base\MultiModel */
/* @var $form yii\widgets\ActiveForm */

$this->title = Yii::t('frontend', 'User Settings');

$this->registerCss("h2 { font-weight: 300; }");
$this->registerCss("label { font-weight: 400; color: rgba(0,0,0,.54); }");
?>
<style>
    h2 {
        font-weight: 400;
    }
    label {
        padding: 12px 0;
        color: rgba(0, 0, 0, 0.87);
    }
    .form-control {
        height: 50px;
        border: 1px solid #e0e0e0;
        outline: none;
        border-radius: 2px;
        -webkit-box-shadow: none;
        -moz-box-shadow: none;
        box-shadow: none;
    }
    h4 {
        margin: 0;
        padding-bottom: 24px;
    }
    .btn {
        text-transform: uppercase;
        padding: 15px 45px;
        font-size: 15px;
        font-weight: 400;
        background: rgb(236, 64, 122);
        color: #fff;
        box-shadow: 0 2px 4px 0 rgba(0,0,0,.2);
        border: none;
        transition: box-shadow .2s ease;
        vertical-align: super;
        -webkit-border-radius: 2px;
        -moz-border-radius: 2px;
        border-radius: 2px;
    }
    .btn:hover {
        background: rgb(236, 64, 122);
        box-shadow: 0 4px 6px 0 rgba(0,0,0,.12);
    }
</style>
<div class="row">
    <?php echo $this->render('_left-menu') ?>
    <div class="user-profile-form col-md-9">
        <div class="card">

            <div class="card-header card-header-rose card-header-icon">
                <div class="card-icon"><i class="material-icons">person</i></div>
                <h1 class="card-title">Мои данные</h1>
            </div>

            <div class="card-body">
                <?php $form = ActiveForm::begin(); ?>

                <div class="row" style="padding-bottom: 46px">
                    <div class="col-xs-6">
                        <div class="row">
                            <?php echo $form->field($model->getModel('profile'), 'firstname', ['options' => ['class' => 'col-xs-12 col-sm-6']])->textInput(['maxlength' => 255]) ?>

                            <?php echo $form->field($model->getModel('profile'), 'middlename', ['options' => ['class' => 'col-xs-12 col-sm-6']])->textInput(['maxlength' => 255]) ?>

                            <?php echo $form->field($model->getModel('profile'), 'lastname', ['options' => ['class' => 'col-xs-12']])->textInput(['maxlength' => 255]) ?>
                        </div>
                    </div>

                    <?php echo $form->field($model->getModel('profile'), 'picture', ['options' => ['class' => 'col-xs-6']])->widget(
                        Upload::classname(),
                        [
                            'url' => ['avatar-upload']
                        ]
                    )?>

                    <div class="clearfix"></div>

                    <?php echo $form->field($model->getModel('profile'), 'gender', ['options' => ['class' => 'col-xs-6 col-sm-3']])->dropDownlist([
                        \common\models\UserProfile::GENDER_FEMALE => Yii::t('frontend', 'Female'),
                        \common\models\UserProfile::GENDER_MALE => Yii::t('frontend', 'Male')
                    ], ['prompt' => '']) ?>

                    <?php echo $form->field($model->getModel('profile'), 'locale', ['options' => ['class' => 'col-xs-6 col-sm-3']])
                        ->dropDownlist(Yii::$app->params['availableLocales'])
                        ->label('Язык') ?>
                </div>

                <div class="row" style="padding-bottom: 46px">
                    <div class="col-md-12">
                        <h4><?php echo Yii::t('frontend', 'Account Settings') ?></h4>
                    </div>
                    <div class="col-md-6">
                        <?php echo $form->field($model->getModel('account'), 'username') ?>
                    </div>
                    <div class="col-md-6">
                        <?php echo $form->field($model->getModel('account'), 'email') ?>
                    </div>
                    <div class="col-md-6">
                        <?php echo $form->field($model->getModel('account'), 'password')->passwordInput() ?>
                    </div>
                    <div class="col-md-6">
                        <?php echo $form->field($model->getModel('account'), 'password_confirm')->passwordInput() ?>
                    </div>
                </div>

                <div class="row" style="padding-bottom: 30px">
                    <div class="col-md-12">
                        <h4>Мои рассылки</h4>
                        <p>Вы можете подписаться на следующие виды рассылок нашего магазина для получения новостей про акции и промокоды:</p>
                        <?php echo Tabs::widget([
                    'items' => [
                        [
                            'label' => 'Е-mail рассылки',
                            'active' => true,
                            'content' => $this->render('parts/email_lists', [
                                'form' => $form,
                                'model' => $model,
                            ]),
                        ],
                    ],
                ]); ?>
                    </div>
                </div>

                <div class="form-group">
                    <?php echo Html::submitButton(Yii::t('frontend', 'Save'), ['class' => 'btn btn-primary']) ?>
                </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>
