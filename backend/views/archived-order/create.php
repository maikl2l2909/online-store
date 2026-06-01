<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\ArchivedOrder */

$this->title = 'Create Archived Order';
$this->params['breadcrumbs'][] = ['label' => 'Archived Orders', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="archived-order-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
