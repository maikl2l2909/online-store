<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\BannerBrandSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Banner Brands');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="banner-brand-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a(Yii::t('backend', 'Create Banner Brand'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel'  => $searchModel,
        'columns'      => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'brandJson',
                'format'    => 'raw',
                'value'     => function ($data) {
                    $brandArray = [];
                    foreach ($data->brandJson->brandJson as $brandId) {
                        $brand = \common\models\Brand::find()->select(['id', 'name'])->where(['id' => $brandId])->one();
                        $brandArray[] = $brand->name;
                    }
                    return implode(',<br/> ', $brandArray);
                }
            ],
            [
                'attribute' => 'status',
                'value' => function ($data) {
                    switch ($data->status) {
                        case STATUS_INACTIVE:
                            return 'Неактивно';
                        case STATUS_ACTIVE:
                            return 'Активно';
                    }
                },
                'filter' => Html::activeDropDownList($searchModel, 'status', [ STATUS_ACTIVE => 'Активно', STATUS_INACTIVE => 'Неактивно'], ['class'=>'form-control', 'prompt' => ''])
            ],

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
</div>
