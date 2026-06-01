<?php

use yii\grid\GridView;
use common\enums\CourierStatus;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

?>
<div>
    <?php \yii\widgets\Pjax::begin([
        'id' => 'pjax-orderProducts',
        'timeout' => 10000,]); ?>
    <?= GridView::widget([
        'id' => 'grid-orderProducts',
        'dataProvider' => $dataProvider,
        //'filterModel' => $searchModel,
        'rowOptions' => function (\common\models\OrderProduct $model) {
            switch ($model->courier_status) {
                case CourierStatus::NOT_IN_STOCK:
                    return ['class' => 'danger'];
                    break;
                /* case CourierStatus::OTHER_COLOR:
                    return ['class' => 'info'];
                    break; */
                case CourierStatus::STAFFED:
                    return ['class' => 'success'];
                    break;
                case CourierStatus::IN_STOCK:
                    return ['class' => 'success'];
                    break;
            }
        },
        'columns' => [
            [
                'label' => 'Бренд',
                'attribute' => 'product.brand.name',
            ],
            'product.sku',
            'size',
            [
                'attribute' => 'courier_status',
                'value' => function (\common\models\OrderProduct $model) {
                    return CourierStatus::getLabel($model->courier_status);
                }
            ]
            //['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

    <?php \yii\widgets\Pjax::end(); ?>
</div>

