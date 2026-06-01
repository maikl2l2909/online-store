<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\FilterLinksSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Filter Links';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="filter-links-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Filter Links', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            [
                'attribute' => 'filter_group_id',
                'value' => function (\common\models\FilterLinks $model) {
                    return $model->filterGroup->name;
                }
            ],
            'link_text',
            'query_params',
            'alias',
            'status:boolean',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>


</div>
