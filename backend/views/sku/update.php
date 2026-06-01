<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Sku */
/* @var $brands \common\models\Brand [] */
/* @var $sizes \common\models\Size [] */

$this->title = 'Update Sku: ' . $model->barcode;
$this->params['breadcrumbs'][] = ['label' => 'Skus', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->barcode, 'url' => ['view', 'id' => $model->barcode]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="sku-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'brands' => $brands,
        'sizes' => $sizes,
    ]) ?>

</div>
