<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use common\enums\Country;

/* @var $this yii\web\View */
/* @var $model common\models\Payment */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Payments'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="payment-view">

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
        'model' => $model,
        'attributes' => [
            'id',
            'name',
            
            [
                'attribute' => 'country',
                'value' => Country::getNameById($model->country),
            ],
            'active:boolean',
            [
                'attribute' => 'type',
                'value' => function ($model) {
                    switch ($model->type) {
                        case \common\models\Payment::TYPE_PREPAYMENT : return 'предоплата'; break;
                        case \common\models\Payment::TYPE_IMPOSED : return 'оплата по факту '; break;
                    }
                },
            ],
        ],
    ]) ?>

</div>
