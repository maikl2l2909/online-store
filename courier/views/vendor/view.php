<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\Vendor */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Поставщики', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="vendor-view">

    <p>
        <?php echo Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
    </p>

    <div class="container">
        <div class="row">
            <div class="col-xs-6"><?php echo $model->phone ?></div>
            <div class="col-xs-6">
                <a href="mailto:<?php echo $model->email ?>"><?php echo $model->email ?></a>
            </div>
            <div class="col-xs-12">
                <?php // var_dump($model->city['name']); die; ?>
                <?php echo $model->address . ', ' . $model->city['name'] . ', ' . $model->country['name'] ?>
            </div>
        </div>
        <br>
    </div>

    <?php echo \yii\widgets\ListView::widget([
        'dataProvider' => $orderProductDataProvider,
        'itemView' => '_order-products',
        'itemOptions' => ['class' => 'item', 'style' => 'height: 72px; font-size: 16px; font-weight: 400']
    ]) ?>

</div>

