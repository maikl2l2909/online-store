<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\ShipmentSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Отправки';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="shipment-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?php echo Html::a('Создать отправку', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php echo GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            //['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'transporter_id',
                'value' => function ($model) {
                    return $model->transporter->name;
                },
                'filter' => $transporters,
            ],
            'ordersCount:integer:Количество заказов',
            'productsCount:integer:Количество товаров',
            'created_at:datetime',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
