<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\enums\Country;
use common\models\Delivery;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\DeliverySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('common', 'Delivery Methods');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="delivery-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a(Yii::t('backend', 'Add'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    <?php echo GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'rowOptions' => function (Delivery $delivery) {
            return ['class' => ($delivery->active) ? 'success' : 'danger'];
        },
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn'],

            'id',
            'name',
            
            [
                'attribute' => 'country',
                'filter' => Country::getAll(),
                'value' => function ($model) {
                    return Country::getNameById($model->country);
                },
            ],

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
</div>
