<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\ArchivedOrderSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Archived Orders';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="archived-order-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            //['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'order_id',
                'format' => 'raw',
                'value' => function (\common\models\ArchivedOrder $model) {
                        return Html::a($model->order_id, ['order/view', 'id' => $model->id], ['target' => '_blank']);
                }
            ],
            [
                'attribute' => 'order_archive_reason_id',
                'value' => function (\common\models\ArchivedOrder $model) {
                    return $model->orderArchiveReason ? $model->orderArchiveReason->name : '';
                },
            ],
            'created_at:date',
            'created_by',
            /*[
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view}',
            ],*/
        ],
    ]); ?>


</div>
