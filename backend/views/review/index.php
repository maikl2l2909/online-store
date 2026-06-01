<?php

use common\models\Review;
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\ReviewSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Reviews');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="review-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Добавить отзыв', ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'rowOptions' => function ($model) {
            if ($model->status == STATUS_ACTIVE) {
                return ['class' => 'success'];
            }
        },
        'columns' => [
            'id',
            [
                'label' => 'Модель',
                'attribute' => 'product_id',
                'format' => 'raw',
                'value' => function (Review $model) {
                    return Html::a($model->product_id, env('FRONTEND_HOST_INFO') . '/' . $model->product->getCategoryPath() . '/' . $model->product->slug);
                }
            ],
            [
                'label' => 'Бренд',
                //'attribute' => 'product.brand_id',
                'format' => 'raw',
                'value' => function (Review $model) {
                    return Html::a($model->product->brand->name, env('FRONTEND_HOST_INFO') . '/' . $model->product->getCategoryPath() . '/' . $model->product->slug);
                }
            ],
            [
                'attribute' => 'user_id',
                'format' => 'raw',
                'value' => function (Review $model) {
                    return Html::a($model->user_id, ['user/view', 'id' => $model->user_id]);
                }
            ],
            'review:ntext',
            'status',
            'rating',
            'created_at:date',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
</div>
