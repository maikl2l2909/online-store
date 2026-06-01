<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\enums\Country;
use common\models\Payment;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\PaymentSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('common', 'Payments Method');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="payment-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a(Yii::t('backend', 'Add'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'rowOptions' => function (Payment $payment) {
            return ['class' => ($payment->active) ? 'success' : 'danger'];
        },
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'name',
                'value' => function ($model) {
                    return trim(strip_tags($model->name));
                }
            ],
            
            [
                'attribute' => 'country',
                'filter' => Country::getAll(),
                'value' => function ($model) {
                    return Country::getNameById($model->country);
                },
            ],
            [
                'attribute' => 'type',
                'value' => function ($model) {
                    switch ($model->type) {
                        case \common\models\Payment::TYPE_PREPAYMENT : return 'предоплата'; break;
                        case \common\models\Payment::TYPE_IMPOSED : return 'оплата по факту'; break;
                    }
                }
            ],

            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view}{update}'
            ],
        ],
    ]); ?>
</div>
