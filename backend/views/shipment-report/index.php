<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\ShipmentReport */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Отчёты отправок';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="shipment-report-index">

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            //'id',
            //'shipment_id',
            //'data:ntext',
            [
                'attribute' => 'shipment.transporter_id',
                'value' => function ($model) {
                    return $model->shipment->transporter->name;
                },
            ],
            'shipment.created_at:date',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
</div>
