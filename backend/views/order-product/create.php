<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model common\models\OrderProduct */

$this->title = Yii::t('backend', 'Create Order Product');
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Order Products'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="order-product-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
