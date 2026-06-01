<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\OrderArchiveReason */

$this->title = 'Create Order Archive Reason';
$this->params['breadcrumbs'][] = ['label' => 'Order Archive Reasons', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="order-archive-reason-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
