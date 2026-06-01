<?php

use yii\helpers\Html;
use yii\grid\GridView;

/**
 * @var $this yii\web\View
 * @var $searchModel backend\models\search\BrandSearch
 * @var $dataProvider yii\data\ActiveDataProvider
 */

$this->title = Yii::t('common', 'Brands');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="brand-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a(Yii::t('common', 'Create Brand'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            //['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'name',
                'format' => 'raw',
                'value' => function (\common\models\Brand $model) {
                    return Html::a($model->name, ['/brand/view', 'id' => $model->id]);
                }
            ],
            'status:boolean:Активен',
            'retail_absolute_surcharge',
            'retail_relative_surcharge',
            'wholesale_absolute_surcharge',
            'wholesale_relative_surcharge',
            'comment',
            [
                'attribute' => 'vendor_id',
                'value' => function ($model) {
                    return $model->vendor ? $model->vendor->name : 'не задано';
                }
            ],
            'prepayment:boolean',
            //'slug',
            //'photo_base_url:url',
            //'photo_path',
            // 'description:ntext',
            // 'status',

            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{update}'
            ],
        ],
    ]); ?>
</div>
