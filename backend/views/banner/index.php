<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\BannerSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Banners');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="banner-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('backend', 'Create Banner'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [

            'id',
            'title',
            'link',
            [
                'attribute' => 'status',
                'value' => function ($data) {
                    switch ($data->status) {
                        case STATUS_INACTIVE:
                            return 'Неактивно';
                        case STATUS_ACTIVE:
                            return 'Активно';
                        case STATUS_DELETED:
                            return 'Удалено';
                    }
                },
                'filter' => Html::activeDropDownList($searchModel, 'status', [ STATUS_ACTIVE => 'Активно', STATUS_INACTIVE => 'Неактивно', STATUS_DELETED => 'Удалено' ], ['class'=>'form-control', 'prompt' => ''])
            ],
            'order',
            'show',
            'locale',
            [
                'attribute' => 'version',
                'value' => function (\common\models\Banner $model) {
                    switch ($model->version) {
                        case \common\models\Banner::DESKTOP_VERSION : { return 'десктопная'; break; }
                        case \common\models\Banner::MOBILE_VERSION : { return 'мобильная'; break; }
                        default : { return ''; break; }
                    }
                },
                'filter' => Html::activeDropDownList($searchModel, 'version', [\common\models\Banner::DESKTOP_VERSION => 'десктопная', \common\models\Banner::MOBILE_VERSION => 'мобильная'], ['class'=>'form-control', 'prompt' => ''])
            ],
            'updated_at:datetime',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
</div>
