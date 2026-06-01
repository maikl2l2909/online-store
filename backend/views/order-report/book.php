<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use common\models\OrderProduct;
use common\enums\CourierStatus;
use common\models\OrderStatus;
use common\models\Payment;
use backend\assets\OrderProductAsset;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\OrderProductSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Magazine of ordered goods');
$this->params['breadcrumbs'][] = $this->title;

OrderProductAsset::register($this);
?>
<div id="orderProductTarget" class="order-product-index">

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'id' => 'orderProductContainer',
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn'],
            
            // 'order_id',
            [
                'attribute' => 'order_id',
                'value' => function ($model) {
                    return Html::a($model->order_id, ['order/view', 'id' => $model->order_id]);
                },
                'format' => 'raw',
                'contentOptions' => ['style' => 'text-align:right'],
                'headerOptions' => ['style' => 'text-align:right'],
            ],
            [
                'label' => 'Дата заказа',
                'attribute' => 'orderCreatedAt',
                'format' => ['datetime', 'php:d M Y г., H:i'],
                'value' => 'order.created_at',
            ],
            [
                'attribute' => 'stocked_at',
                'format' => 'datetime',
                'visible' => Yii::$app->user->id == 14, // колонка видна только Сергею Леонидовичу
            ],
            [
                'label' => 'Поставщик',
                'attribute' => 'productVendorName',
                'value' => function ($model) {
                    return Html::a($model->product->vendor->name,
                        ['vendor/view', 'id' => $model->product->vendor->id]);
                },
                'format' => 'raw',
            ],
            [
                'label' => 'Модель',
                'attribute' => 'productShortName',
                'value' => function ($model) {
                    return Html::a(sprintf('%s %s', $model->product->brand->name, $model->product->sku),
                        ['product/view', 'id' => $model->product->id]) . ' <span style="color: rgba(0, 0, 0, 0.54); padding-left: 8px" data-toggle="tooltip" title="Размер">' . $model->size . '</span>';
                },
                'format' => 'raw',
            ],
            [
                'attribute' => 'courier_status',
                'label' => 'Статус товара',
                'format' => 'raw',
                'value' => function (OrderProduct $orderProduct) {
                    switch ($orderProduct->courier_status) {
                        case CourierStatus::ORDERED: // Товар заказан
                            $buttons = Html::button('Отсутствует у поставщика', [
                                'name' => 'courier_status',
                                'class' => 'btn btn-default orderProductField',
                                'style' => 'width: 50%; overflow: hidden; -ms-text-overflow: ellipsis; text-overflow: ellipsis;',
                                'data-id' => $orderProduct->id,
                                'value' => CourierStatus::NOT_IN_STOCK,
                            ]);
                            $buttons .= Html::button('Резерв', [
                                'name' => 'courier_status',
                                'class' => 'btn btn-default orderProductField',
                                'style' => 'width: 50%; overflow: hidden; -ms-text-overflow: ellipsis; text-overflow: ellipsis;',
                                'data-id' => $orderProduct->id,
                                'value' => CourierStatus::RESERVE,
                            ]);
                            break;
                        case CourierStatus::RESERVE: // Заказ согласован с клиентом
                            if ($orderProduct->order->order_status_id === OrderStatus::PROCESSING) {
                                $buttons = Html::button('Снять с резерва', [
                                    'name' => 'courier_status',
                                    'class' => 'btn btn-default orderProductField',
                                    'style' => 'width: 50%; overflow: hidden; -ms-text-overflow: ellipsis; text-overflow: ellipsis;',
                                    'data-id' => $orderProduct->id,
                                    'value' => CourierStatus::REMOVE_RESERVE,
                                ]);

                                // если предоплата
                                if (in_array($orderProduct->order->payment_id, Payment::getTypesPrepayment())) {
                                    // если оплачено
                                    if ($orderProduct->order->payment_status == \common\enums\PaymentStatus::PAID) {
                                        $buttons .= Html::button('Забираем 100 %', [
                                            'name' => 'courier_status',
                                            'class' => 'btn btn-default orderProductField',
                                            'style' => 'width: 50%; overflow: hidden; -ms-text-overflow: ellipsis; text-overflow: ellipsis;',
                                            'data-id' => $orderProduct->id,
                                            'value' => CourierStatus::IN_PROCESSING,
                                        ]);
                                    } else { // не оплачено
                                        $buttons .= Html::button('Забираем 99 %', [
                                            'name' => 'courier_status',
                                            'class' => 'btn btn-default orderProductField',
                                            'style' => 'width: 50%; overflow: hidden; -ms-text-overflow: ellipsis; text-overflow: ellipsis;',
                                            'data-id' => $orderProduct->id,
                                            'value' => CourierStatus::TAKE_AWAY,
                                        ]);
                                    }
                                } else { // если наложенный платёж
                                    $buttons .= Html::button('Забираем 100 %', [
                                        'name' => 'courier_status',
                                        'class' => 'btn btn-default orderProductField',
                                        'style' => 'width: 50%; overflow: hidden; -ms-text-overflow: ellipsis; text-overflow: ellipsis;',
                                        'data-id' => $orderProduct->id,
                                        'value' => CourierStatus::IN_PROCESSING,
                                    ]);
                                }
                            } else {
                                $buttons = '';
                            }
                            break;
                        default:
                            $buttons = '';
                    };

                    in_array($orderProduct->courier_status, [CourierStatus::ORDERED, CourierStatus::RESERVE ]) ? $disabledOption = 'disabled' : $disabledOption = '';

                    // если никто из менеджеров не взял заказ, то не показываем кнопки
                    $orderProduct->order->responsible ? : $buttons = '';

                    // закрываем возможность редактирования для бухгалтера
                    if (Yii::$app->user->can('accountant')) {
                        return CourierStatus::getLabel($orderProduct->courier_status);
                    }

                    return Html::dropDownList('courier_status', $orderProduct->courier_status, CourierStatus::listData(), [
                            'prompt' => '',
                            'data-id' => $orderProduct->id,
                            'class' => 'orderProductField form-control',
                            'style' => 'width: auto',
                            $disabledOption => '',
                        ])
                        . $buttons;
                },
                'filter' => \common\enums\CourierStatus::listData(),
            ],
            /*[
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view}',
                'urlCreator' => function ($action, $model, $key, $index) {
                    return Url::to(['/product/view', 'id' => $model->product->id]);
                },
            ],*/
        ],
    ]); ?>
</div>
