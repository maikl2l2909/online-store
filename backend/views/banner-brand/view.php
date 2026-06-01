<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\BannerBrand */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Banner Brands'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="banner-brand-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('backend', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('backend', 'Delete'), ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('backend', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model'      => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'brandJson',
                'format' => 'raw',
                'value'     => function ($model) {
                    $brandArray = [];
                    foreach ($model->brandJson->brandJson as $brandId) {
                        $brand = \common\models\Brand::find()->select(['id', 'name'])->where(['id' => $brandId])->one();
                        $brandArray[] = $brand->name;
                    }
                    return implode(',<br/>', $brandArray);
                }
            ],
            'status'
        ],
    ]) ?>

</div>
