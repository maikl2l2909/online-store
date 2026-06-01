<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Shipment */

$this->title = 'Update Shipment: ' . ' ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Shipments', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="shipment-update">

    <?php echo $this->render('_form', [
        'model' => $model,
        'transporters' => $transporters,
    ]) ?>

</div>
