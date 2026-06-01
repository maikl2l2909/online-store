<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\Shipment */
/* @var $form yii\bootstrap\ActiveForm */

?>

<div class="shipment-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php echo $form->errorSummary($model); ?>

    <?php echo $form
        ->field($model, 'transporter_id')
        ->dropDownList(\yii\helpers\ArrayHelper::map(\common\models\Transporter::find()->all(), 'id', 'name'), ['prompt' => ''])
    ; ?>
    
    <?php echo $form
        ->field($model, 'transportCompanyId')
        ->dropDownList(\common\models\TransportCompany::getTransportCompanyColumn(), ['prompt' => ''])
        ->label('Транспортная компания')
    ; ?>

    <div class="form-group">
        <?php echo Html::submitButton($model->isNewRecord ? 'Создать' : 'Редактировать', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
