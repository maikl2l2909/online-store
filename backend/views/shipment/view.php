<?php

use backend\assets\BackendAsset;
use common\models\Order;
use common\models\TransportCompany;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\web\View;
use yii\widgets\DetailView;
use yii\bootstrap\Modal;

/* @var $this yii\web\View */
/* @var $model common\models\Shipment */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Отправка #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Shipments', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$this->registerJs("
 $('.modalButton').on('click', function () {
        $('#modal').modal('show').find('#modalContent').load($(this).attr('value'));
    });
");

$this->registerCssFile(appendTimestamp('/css/shipment-view.css'), [
    'depends' => [
        BackendAsset::class,
        // MaterialIcons::class
    ]
]);
?>
<div class="shipment-view">

    <p>
        <?php echo Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php echo Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <p>
        <?php if (Yii::$app->user->can('topManager')) {
            echo Html::a(Yii::t('backend', 'Print shipment'), ['shipment/print-shipment', 'id' => $model->id], ['class' => 'btn btn-default']);
            echo Html::button('Состояние печати', ['value' => \yii\helpers\Url::to(['/print-condition/index', 'shipment_id' => $model->id]), 'class' => 'btn btn-default modalButton', 'style' => 'margin-left:10px;']);
            echo Html::a('Печать списка моделей', ['shipment/print-order-product-list', 'shipment_id' => $model->id], ['class' => 'btn btn-default', 'style' => 'margin-left:10px;']);
            echo Html::a('Печать списка заказов', ['shipment/print-order-list', 'shipment_id' => $model->id], ['class' => 'btn btn-default', 'style' => 'margin-left:10px;']);
        } ?>
    </p>

    <?php echo DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'transporter_id',
                'label' => 'Перевозчик',
                'value' => function ($model) {
                    return $model->transporter->name;
                },
            ],
            'created_at:datetime',
        ],
    ]) ?>

</div>

<div class="box box-success collapsed-box">
    <div class="box-header with-border">
        <h3 class="box-title">Добавление заказа к отправке</h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i></button>
        </div>
    </div>
    <div class="box-body">
        <?php echo $this->render('addOrderForm', [
            'order' => $newModelOrder,
            'shipmentID' => $model->id
        ]) ?>
    </div>
</div>

<div>
    <?php echo GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            [
                'attribute' => 'id',
                'format' => 'raw',
                'value' => function (Order $order) {
                    return Html::a($order->id, ['/order/view', 'id' => $order->id], ['target' => '_blank']);
                }
            ],
            'name',
            [
                'label' => 'Кол-во единиц',
                'value' => function (Order $model) {
                    return $model->getOrderProducts()->count();
                }
            ],
            'created_at:datetime',
            [
                'attribute' => 'transport_company_id',
                'label' => 'Доставщик',
                'filter' => TransportCompany::getTransportCompanyColumn(),
                'value' => function (Order $order) {
                    return $order->transportCompany->name ?? null;
                },
            ],
            [
                'attribute' => 'paymentMethod',
                'value' => function (Order $order) {
                    return $order->payment->name ?? null;
                },
            ],
            [
                'class' => 'yii\grid\ActionColumn',
                'template'=> '{delete}',
                'buttons' => [
                    'delete' => function ($url, Order $order) use ($model) {
                        return Html::a('<i class="glyphicon glyphicon-trash" style="color: #3c8dbc;"></i>',
                            ['/shipment/delete-order-from-shipment', 'id' => $order->id, 'shipmentID' => $model->id], ['data' => ['confirm' => 'Удалить заказ ' . $order->id . ' из этой отправки?']]);
                    },
                ],
            ],
        ],
    ]); ?>
</div>

<?php
    Modal::begin([
        'header' => '<h3>Состояние печати</h3>',
        'id' => 'modal',
        'size' => 'modal-lg',
    ]);

    echo "<div id='modalContent'></div>";

    Modal::end();
?>