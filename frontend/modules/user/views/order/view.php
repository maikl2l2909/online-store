<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\grid\GridView;
use common\models\Order;
use common\enums\PriceType;
use common\models\Delivery;
use common\models\Payment;
use common\models\ExchangeRate;
use common\models\TransportCompany;
use common\models\OrderStatus;
use common\models\OrderProduct;
use frontend\assets\UserOrderAsset;

/* @var $this yii\web\View */
/* @var $model common\models\Order */

UserOrderAsset::register($this);

$orderStatusList = OrderStatus::getOrderStatusColumn();
$priceTypeList = PriceType::getAll();
$deliveryList = Delivery::getDeliveryColumn();
$paymentList = Payment::getPaymentColumn();
$currencyCodeList = ExchangeRate::getCurrencyCodeList();
$transportCompanyList = TransportCompany::getAll();

$this->title = sprintf('Заказ #%d от %s', $model->id, Yii::$app->formatter->asDate($model->created_at));
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Orders'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
$orderModel = &$model; // Чтобы можно было передать в замыкание

?>
<div class="order-view">
    <?php echo DetailView::widget([
        'id' => 'orderView',
        'model' => $model,
        'attributes' => [
            'id',
            'created_at:datetime',
            /*[
                'attribute' => 'orderStatus.name',
                'label' => Yii::t('common', 'Order Status'),
            ],*/
                'priceTypeName',
            //'name', // ФИО
            'phone',
            'address:ntext',
            'email:email',
            [
                'attribute' => 'delivery.name',
                'label' => Yii::t('common', 'Delivery Method'),
            ],
            [
                'attribute' => 'payment.name',
                'label' => Yii::t('common', 'Payment Method'),
            ],
            'currency_code',
            'currency_rate',
            'delivery_cost',
            'track_code'
        ],
    ]); ?>
    
    <h2><?= Yii::t('backend', 'Products') ?></h2>
    
    <?php if ($model->canUpdatePositions()) { ?>
        <p>
            <?= Html::a(Yii::t('backend', 'Add'), ['order/add', 'id' => $model->id], ['class' => 'btn btn-success']) ?>
        </p>
    <?php } ?>
    
    <div id="orderProductTarget">
        <div id="orderProductContainer">
            <?= GridView::widget([
                'id' => 'orderProductView',
                'summary' => false,
                'dataProvider' => $dataProvider,
                'tableOptions' => [
                    'id' => 'orderProductTable',
                    'class' => 'table table-striped table-bordered',
                ],

                'columns' => [
                    [
                        'label' => 'Изображение',
                        'format' => 'raw',
                        'value' => function (OrderProduct $orderProduct) {
                            $pathPhoto = $orderProduct->product->getFirstPhotoHref(90, 120);
                            return Html::img($pathPhoto);
                        },
                    ],
                    [
                        'label' => 'Название',
                        'value' => function (OrderProduct $orderProduct) {
                            return $orderProduct->product->brand->name . ' ' . $orderProduct->product->sku;
                        }
                    ],
                    [
                        'label' => 'Размер',
                        'value' => 'size',
                    ],
                    /*[
                        'label' => 'Количество',
                        'format' => 'raw',
                        'value' => function (OrderProduct $orderProduct) use ($orderModel) {
                            if ($orderModel->canUpdatePositions()) {
                                return Html::textInput('quantity', $orderProduct->countGroupProduct, [
                                    'data-id' => $orderProduct->id,
                                ]);
                            } else {
                                return $orderProduct->countGroupProduct;
                            }

                        },
                    ],*/
                    /*[
                        'label' => 'Цена',
                        'value' => function (OrderProduct $orderProduct) use ($model) {
                            $orderProduct->priceFinal = $orderProduct->getFinalPrice($model->currency_rate, $model->price_type);
                            return Yii::$app->formatter->asCurrency($orderProduct->priceFinal, $model->currency_code);
                        },
                    ],*/
                    [
                        'label' => 'Стоимость',
                        'value' => function (OrderProduct $orderProduct) use (&$totalPrice, $model) {
                            // $orderProductFinalPrice = round($orderProduct->priceFinal * $orderProduct->countGroupProduct, 2);
                            $orderProductFinalPrice = $orderProduct->getFinalPrice($model->currency_rate, $model->price_type);
                            
                            static $totalPrice;
                            $totalPrice += $orderProductFinalPrice;
                            
                            return Yii::$app->formatter->asCurrency($orderProductFinalPrice, $model->currency_code);
                        },
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'controller' => 'order-product',
                        'template' => '{delete}',
                        'buttons' => [
                            // Показывать ссылку на удаление товарной позиции, если статус заказа - "Принят "
                            'delete' => function ($url, $model, $key) use ($orderModel) {
                                if ($orderModel->canUpdatePositions()) {
                                    return Html::a('<span class="glyphicon glyphicon-trash"></span>', $url,
                                        [
                                            'title' => 'Удалить',
                                            'aria-label' => Yii::t('yii', 'Delete'),
                                            'data-pjax' => '0',
                                            'data-confirm' => Yii::t('yii', 'Are you sure you want to delete this item?'),
                                            'data-method' => 'post'
                                        ]);
                                } else {
                                    return '';
                                }
                            },
                        ]
                    ],
                ],
            ]); ?>

            <div id="orderProductTotal" style="font-weight: 600; font-size: 18px;">
                Итого с доставкой: <?= Yii::$app->formatter->asCurrency($totalPrice + $model->delivery_cost, $model->currency_code) ?>
            </div>
        </div>
    </div>

</div>
