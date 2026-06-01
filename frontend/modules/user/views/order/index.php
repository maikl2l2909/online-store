<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel frontend\modules\user\models\search\OrderSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Orders');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="row">
    <?php echo $this->render('/default/_left-menu') ?>
    <div class="order-index col-md-9" style="padding-left: 16px;">
        <div class="card">

            <div class="card-header card-header-rose card-header-icon">
                <div class="card-icon"><i class="material-icons">assignment</i></div>
                <h1 class="card-title"><?= Yii::t('frontend', 'My orders') ?></h1>
                <p class="card-category">Заказов: <?php echo $dataProvider->getTotalCount() ?></p>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <?php echo GridView::widget([
                    'dataProvider' => $dataProvider,
                    //'filterModel' => $searchModel,
                    'tableOptions' => [
                        'class' => 'table'
                    ],
                    'summary' => '',
                    'headerRowOptions' => [
                        'class' => 'text-primary'
                    ],
                    'columns' => [
                        [
                            'label' => 'Заказ',
                            'attribute' => 'id',
                        ],
                        //'name',
                        //'phone',
                        // временно скрыли
                        /*[
                            'label' => 'Статус заказа',
                            'attribute' => 'orderStatus.name',
                            'filter' => Html::activeDropDownList($searchModel, 'order_status_id', \common\models\OrderStatus::getOrderStatusColumn(), ['class'=>'form-control' , 'prompt' => ' - ']),
                        ],*/
                        //'address:ntext',
                        //'email:email',
                        //'comment',
                        //'order_status_id',
                        //'payment_id',
                        //'delivery_id',
                        [
                            'label' => 'Дата и время заказа',
                            'attribute' => 'created_at',
                            'format' => 'datetime'
                        ],
                        [
                            'label' => 'Сумма',
                            'attribute' => 'totalCost',
                            'value' => function (\common\models\Order $order) {
                                return \Yii::$app->formatter->asCurrency($order->totalCost, $order->currency_code);
                            },
                        ],

                        [
                            'class' => 'yii\grid\ActionColumn',
                            'template' => '{view}',
                        ],
                    ],
                ]); ?>
                </div>
            </div>
        </div>

    </div>
</div>
