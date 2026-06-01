<?php
/* @var $this yii\web\View */

use common\models\OrderProduct;
use yii\grid\ActionColumn;
use common\enums\OrderProductVendorStatus;

$this->title = 'История';

$this->registerCssFile('/css/history.css', ['depends' => [\shipper\assets\ShipperAsset::class]]);
?>

<?php try {
    /** @var TYPE_NAME $dataProvider */
    echo \yii\grid\GridView::widget([
        'dataProvider' => $dataProvider,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            [
                'label' => 'Фото',
                'format' => 'raw',
                'value' => function (OrderProduct $orderProduct) {
                    $pathPhoto = $orderProduct->product->getFirstPhotoHref(100, 100, 'crop-top');
                    $pathPhotoLightBox = $orderProduct->product->getFirstPhotoHref(600, 900);
                    return \yii\bootstrap\Html::a(\yii\bootstrap\Html::img($pathPhoto, ['origin' => $pathPhotoLightBox]), "#", ['data-toggle' => "modal", 'data-target' => "#lightbox"]);
                },
                'headerOptions' => ['width' => '240px'],
                'contentOptions' => ['style' => 'width: 240px;'],
            ],
            'product.sku',
            'size',
            [
                'label' => Yii::t('common', 'Vendor Status'),
                'attribute' => 'vendor_status',
                'format' => 'raw',
                'value' => function (OrderProduct $orderProduct) {
                    return OrderProductVendorStatus::getLabel($orderProduct->vendor_status);
                },
            ],
            [
                'label' => 'Цена',
                'attribute' => 'price',
                'value' => function (OrderProduct $orderProduct) {
                    if ($orderProduct->price_discount_active && $orderProduct->price_discount) {
                        return \Yii::$app->formatter->asCurrency($orderProduct->price_discount, 'USD');
                    } else {
                        return \Yii::$app->formatter->asCurrency($orderProduct->price, 'USD');
                    }
                }
            ],
            [
                'label' => 'Время заказа',
                'attribute' => 'order.created_at',
                'format' => 'raw',
                'value' => function (OrderProduct $orderProduct) {
                    return \common\helpers\SmartDateTimeFormatHelper::go($orderProduct->order->created_at);
                },
            ],
            /*[
                'class' => ActionColumn::class,
                'template' => '{view}'
                // you may configure additional properties here
            ],*/
        ]
    ]);
} catch (Exception $e) {
}
