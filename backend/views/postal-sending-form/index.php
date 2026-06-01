<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\PostalSendingFormSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Почтовые бланки';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="postal-sending-form-index">

    <h1><?= Html::encode($this->title) ?></h1>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [

            'id',
            'order_id',
            'barcode',
            'created_at:datetime',

            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view}',
            ],
        ],
    ]); ?>
</div>
