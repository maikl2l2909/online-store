<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\search\OrderSearch */
/* @var $form yii\bootstrap\ActiveForm */
?>
<div class="order-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'class' => 'form-inline row'
        ],
        'fieldConfig' => [
            'options' => [
                'class' => 'col-md-4',
            ],
            'labelOptions' => [
                /*'style' => 'font-weight: 500'*/
            ],
        ],
    ]); ?>
    
    <?php echo $form->field($model, 'email', ['inputOptions' => ['style' => 'width: 85%']]) ?>
    
    <div class="form-group col-md-2">
        <?php echo Html::submitButton(Yii::t('backend', 'Search'), ['class' => 'btn']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
