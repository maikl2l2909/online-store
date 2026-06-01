<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model common\models\ShipmentReport */

$this->title = 'Create Shipment Report';
$this->params['breadcrumbs'][] = ['label' => 'Shipment Reports', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="shipment-report-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
