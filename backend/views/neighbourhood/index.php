<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\City;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\NeighbourhoodSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Neighbourhoods');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="neighbourhood-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?php echo Html::a(Yii::t('backend', 'Create {modelClass}', [
    'modelClass' => 'Neighbourhood',
]), ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php echo GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            'name',
            [
                'attribute' => 'city_id',
                'value' => 'city.name',
                'filter' => City::getListName(),
            ],
            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
