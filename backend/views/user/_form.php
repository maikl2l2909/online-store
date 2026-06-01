<?php

use common\models\User;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use backend\assets\ShipperAssignmentAsset;

/* @var $this yii\web\View */
/* @var $model backend\models\UserForm */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $roles yii\rbac\Role[] */
/* @var $permissions yii\rbac\Permission[] */
/* @var $vendors array */

ShipperAssignmentAsset::register($this);

/** @var array */
$userFormData = Yii::$app->request->post('UserForm', []);

/** @var bool Можно ли показывать выпадающий список с поставщиками (работает при ошибке и обычном обновлении) */
$isShipperAssignmentContainerActive = isset($model->roles[User::ROLE_SHIPPER])
    || false !== array_search(User::ROLE_SHIPPER, $userFormData['roles'] ?? []);
?>

<div class="user-form">

    <?php $form = ActiveForm::begin(); ?>
        <?php echo $form->field($model, 'username') ?>
        <?php echo $form->field($model, 'email') ?>
        <?php echo $form->field($model, 'password')->passwordInput() ?>
        <?php echo $form->field($model, 'status')->dropDownList(User::statuses()) ?>
        <?php echo $form->field($model, 'roles')->checkboxList($roles) ?>
    <div class="ShipperAssignmentContainer" style="display: <?= $isShipperAssignmentContainerActive ? 'block' : 'none' ?>">
            <?php echo $form->field($model, 'vendor_id')->dropDownList(/* start prompt */[0 => '']/* end prompt */ + $vendors) ?>
        </div>
        <div class="form-group">
            <?php echo Html::submitButton(Yii::t('backend', 'Save'), ['class' => 'btn btn-primary', 'name' => 'signup-button']) ?>
        </div>
    <?php ActiveForm::end(); ?>

</div>
