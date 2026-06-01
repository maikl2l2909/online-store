<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\ShipmentReport */

$this->title = 'Редактирование стоимости заказов в отчёте отправки: #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Shipment Reports', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="shipment-report-update">

    <?= $this->render('_form', [
        'model' => $model,
        'shipmentReportData' => $shipmentReportData,
    ]) ?>

</div>
