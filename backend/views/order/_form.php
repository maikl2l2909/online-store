<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use kartik\date\DatePicker;

/* @var $this yii\web\View */
/* @var $model common\models\Order */
/* @var $form yii\bootstrap\ActiveForm */
?>

<div class="order-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php echo $form->errorSummary($model); ?>
    
    <?php echo $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?php echo $form->field($model, 'phone')->textInput(['maxlength' => true]) ?>

    <?php echo $form->field($model, 'address')->textarea(['rows' => 6]) ?>

    <?php echo $form->field($model, 'email')->textInput(['maxlength' => true]) ?>

    <?php echo $form->field($model, 'comment')->textarea(['rows' => 6]) ?>

    <?php echo $form->field($model, 'order_status_id')->dropDownList(\common\models\OrderStatus::getOrderStatusColumn(), ['prompt' => 'Статус заказа']) ?>

    <?php echo $form->field($model, 'payment_id')->dropDownList(\common\models\Payment::getPaymentColumn(), ['prompt' => 'Вид платежа']) ?>

    <?php echo $form->field($model, 'delivery_id')->dropDownList(\common\models\Delivery::getDeliveryColumn(), ['prompt' => 'Вид доставки']) ?>
    
    <?php echo $form->field($model, 'sentAtDatePickerField')->widget(DatePicker::classname(), [
        'type' => DatePicker::TYPE_INPUT,
        'pluginOptions' => [
            'autoclose' => true,
            'format' => 'yyyy-mm-dd',
            'todayHighlight' => true,
        ],
    ]); ?>

    <?php //echo $form->field($model, 'courier_id')->dropDownList(\common\models\User::getCouriersColumn(), ['prompt' => 'Курьер']) ?>

    <div class="form-group">
        <?php echo Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
