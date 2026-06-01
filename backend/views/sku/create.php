<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Sku */
/* @var $brands \common\models\Brand [] */
/* @var $sizes \common\models\Size [] */

$this->title = 'Create Sku';
$this->params['breadcrumbs'][] = ['label' => 'Skus', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="sku-create">

    <?= $this->render('_form', [
        'model' => $model,
        'brands' => $brands,
        'sizes' => $sizes,
    ]) ?>

</div>
