<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\FilterLinks */
/* @var $filterGroups \common\models\FilterGroup [] */
/* @var $queryParamsForm \backend\models\form\FilterLinksForm */
/* @var $category \common\models\Category [] */
/* @var $brands \common\models\Brand [] */

$this->title = 'Update Filter Links: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Filter Links', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="filter-links-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'filterGroups' => $filterGroups,
        'queryParamsForm' => $queryParamsForm,
        'category' => $category,
        'brands' => $brands,
    ]) ?>

</div>
