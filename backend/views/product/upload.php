<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = Yii::t('backend', 'Load from CSV file');
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Products'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-upload-create">
    <div class="product-upload-form">
        <?php $form = ActiveForm::begin(); ?>
        
        <?= $form->field($productUploadForm, 'vendorId')->dropDownList($vendorList, ['prompt' => '']) ?>
        <?= $form->field($productUploadForm, 'csvDelimiter')->dropDownList([',' => ',', ';' => ';']) ?>
        <?= $form->field($productUploadForm, 'csvFile')->fileInput(['class' => 'btn-file']) ?>
        
        <div class="form-group">
            <?= Html::submitButton(Yii::t('backend', 'Upload'), ['class' => 'btn btn-success']) ?>
        </div>
        
        <?php ActiveForm::end(); ?>
    </div>
</div>
