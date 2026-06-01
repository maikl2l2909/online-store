<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\AttributeOptions;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\AttributeOptionsSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Attribute Options');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="attribute-options-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?php echo Html::a(Yii::t('backend', 'Create {modelClass}', [
    'modelClass' => 'Attribute Options',
]), ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php echo GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'attribute_id',
                'value' => function (AttributeOptions $model) {
                    return empty($model->attributeRelation->unit)
                        ? $model->attributeRelation->name
                        : $model->attributeRelation->name . ' (' . $model->attributeRelation->unit . ')';
                },
            ],
            'value',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
