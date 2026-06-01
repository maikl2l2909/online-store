<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\FilterGroup */

$this->title = 'Create Filter Group';
$this->params['breadcrumbs'][] = ['label' => 'Filter Groups', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="filter-group-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
