<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\OrderProduct */

$this->title = $model->product->category->productType->name . ' ' . $model->product->sku;
$this->params['breadcrumbs'][] = ['label' => 'Поставщики', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->product->vendor->name, 'url' => ['view', 'id' => $model->product->vendor_id]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="order-product-view">

    <p>
        <?php // echo Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php /* echo Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) */ ?>
    </p>

    <?php echo DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'order_id',
            'product_id',
            'variants:ntext',
            'quantity',
            'size',
            'price_retail_final',
            'price_wholesale_final',
            'stocked_at',
            'courier_status',
            'courier_comment:ntext',
            'payment_method',
            'staffed',
            'status',
            'vendor_status',
            'vendor_comment:ntext',
        ],
    ]) ?>

</div>
