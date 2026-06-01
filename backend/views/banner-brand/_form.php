<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use \common\models\BannerBrand;

/* @var $this yii\web\View */
/* @var $model common\models\BannerBrand */
/* @var $form yii\widgets\ActiveForm */
?>
<?php
if(!$model->isNewRecord) {
    $checkedList = $model->brandJson->brandJson;
    $model->brandJson = $checkedList;
}
?>
<div class="banner-brand-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'brandJson')->CheckBoxList(\common\models\Brand::getBrandColumn()) ?>

    <?= $form->field($model, 'status')->dropDownList([
        STATUS_INACTIVE => 'Неактивно',
        STATUS_ACTIVE   => 'Активно',
    ], ['prompt' => '-']) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
