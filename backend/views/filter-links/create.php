<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\FilterLinks */
/* @var $filterGroups \common\models\FilterGroup [] */
/* @var $queryParamsForm \backend\models\form\FilterLinksForm */
/* @var $category \common\models\Category [] */
/* @var $brands \common\models\Brand [] */


$this->title = 'Create Filter Links';
$this->params['breadcrumbs'][] = ['label' => 'Filter Links', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="filter-links-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'queryParamsForm' => $queryParamsForm,
        'category' => $category,
        'brands' => $brands,
        'filterGroups' => $filterGroups
    ]) ?>

</div>
