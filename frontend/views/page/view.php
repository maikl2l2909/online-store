<?php
/**
 * @var $this \yii\web\View
 * @var $model \common\models\Page
 */

use frontend\assets\FrontendAsset;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

// Если не задан в SEO-модуле
$this->title = $model->title;
$defaultDescription = $model->title . ' - интернет-магазин Модная мода';
$checkDb = true;
Yii::$app->seotools->setMeta([
    'title' => $this->title,
    'description' => $defaultDescription,
], false, $checkDb);

$this->registerCssFile(appendTimestamp('/css/page-view.css'), [
    'depends' => FrontendAsset::class
]);
?>
<div class="content">
    <h1><?php echo $model->title ?></h1>
    <?php echo $model->body ?>
    <?php
    if ($model->slug == 'optom') {
        $modelForm = new \frontend\modules\user\models\WholesaleLoginForm();
        ?>
        <div class="login-logo" style="font-size: 24px;text-align: center; margin-top: 30px; font-weight: 300;">
            <?= 'Вход в оптовый Каталог' ?>
        </div><!-- /.login-logo -->
        <div class="col-md-4 col-md-offset-4">
            <?php $form = ActiveForm::begin(['id' => 'login-form', 'action' => env('OPT_HOST_INFO') . '/user/sign-in/wholesale-login']); ?>
            <div class="body">
                <?php echo $form->field($modelForm, 'email') ?>
                <?php echo $form->field($modelForm, 'password')->passwordInput() ?>
            </div>
            <?php echo Html::submitButton(Yii::t('backend', 'Sign me in'), [
                'class' => 'btn btn-primary btn-flat btn-block',
                'name' => 'login-button'
            ]) ?>
            <?php echo Html::a('Регистрация',  env('OPT_HOST_INFO') . '/user/sign-in/wholesale-signup', [
                'class' => 'btn btn-primary btn-flat btn-block',
            ]) ?>
            <?php ActiveForm::end(); ?>
        </div>
    <?php } ?>
</div>