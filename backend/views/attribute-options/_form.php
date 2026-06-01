<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use unclead\multipleinput\MultipleInput;

/* @var $this yii\web\View */
/* @var $model common\models\AttributeOptions */
/* @var $form yii\bootstrap\ActiveForm */
?>

<div class="attribute-options-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php echo $form->errorSummary($model); ?>

    <?php echo $form->field($model, 'attribute_id')->dropDownList( $model->getAttributeList() ) ?>

    <?php
        echo $form->field($model, 'values')->widget(MultipleInput::className(), [
            'max'               => 10,
            'min'               => 1, // should be at least 2 rows
            'allowEmptyList'    => false,
            'enableGuessTitle'  => false,
            'addButtonPosition' => MultipleInput::POS_ROW, // show add button in the header
        ])
            ->label('Значение');
    ?>

    <div class="form-group">
        <?php echo Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
