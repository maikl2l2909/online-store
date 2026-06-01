<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = Yii::t('backend', 'Weeks Report');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="weeks-report">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php $form = ActiveForm::begin([
        'action' => ['weeks'],
        'method' => 'get',
        'options' => ['class' => 'form-inline'],
    ]); ?>

    <?php echo $form->field($model, 'orderStatus')->checkboxList($orderStatuses, ['class' => 'statusCheckboxContainer'])->label(false) ?>

    <?= Html::button('Все', ['class' => 'btn', 'id' => 'allStatusBtn']) ?>

    <?= Html::submitButton('Найти', ['class' => 'btn']) ?>

    <?php ActiveForm::end(); ?>
    
    <table class="table table-bordered"
           style="margin-top: 15px;">
        <thead>
            <tr>
                <th class="text-right">Дата</th>
                <th class="text-right">Количество заказов</th>
                <th class="text-right">Количество товаров</th>
                <th class="text-right">Сумма, $</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($weeksReport as $date => $data) { ?>
                <tr>
                    <td class="text-right"><?= $date ?></td>
                    <td class="text-right"><?= $data['countOrders'] ?></td>
                    <td class="text-right"><?= $data['countProducts'] ?></td>
                    <td class="text-right"><?= number_format($data['totalCost'], 2, ',', ' ') ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
