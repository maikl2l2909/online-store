<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\SkuSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Skus';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="sku-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Sku', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'barcode',
            [
                'attribute' => 'product_id',
                'value' => function ($model) {
                    return Html::a($model->product_id, ['product/view', 'id' => $model->product_id]);
                },
                'format' => 'raw',
            ],
            [
                'attribute' => 'brand_id',
                'label' => 'Бренд',
                'value' => function ($model) {
                    return $model->brand->name ?? '';
                },
                'filter' => \yii\helpers\ArrayHelper::map($brands, 'id', 'name'),
            ],
            'vendor_code',
            'manufacturer_color',
            [
                'attribute' => 'size_id',
                'value' => function ($model) {
                    return $model->size->value ?? '';
                }
            ],
            'quantity_in_stock',
            'quantity_manufacturer',
            'quantity_reserved_stock',
            'manufacturer_price',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>


</div>
