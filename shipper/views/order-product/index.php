<?php

use yii\bootstrap\ActiveForm;
use yii\grid\GridView;
use yii\helpers\Html;
use common\enums\OrderProductVendorStatus;
use common\models\OrderProduct;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $user common\models\User */

$this->title = sprintf('Кабинет поставщика: %s', $user->vendor->name);

$this->registerCssFile('/css/order-product-index.css', ['depends' => [\shipper\assets\ShipperAsset::class]]);

$form = ActiveForm::begin([
    'action' => ['send'],
    'method' => 'post',
    'options' => [
        'class' => 'form-inline',
    ],
]);

$script = <<<JS
$(document).ready(function() {
    if (Notification.permission !== "denied") {
        Notification.requestPermission(function (permission) {});
    }
    
    setInterval(function(){ $("#refreshButton").click(); }, 10000);
});
JS;

$this->registerJs($script);
?>

<div style="display: inline-flex; margin:15px 0 25px 0;">
    <?php Pjax::begin(['timeout' => 10000]); ?>
        <?= \yii\bootstrap\Html::a("Обновить", ['order-product/index', 'count' => $count], ['class' => 'btn btn-lg btn-primary hide', 'id' => 'refreshButton']);?>
        <div class="mdc-typography--body1" style="margin-right: 1rem">Новые заявки: <?= $countNewReceivedOrderProduct ?></div>
        <?php // push-уведомление
            if($notification) {
                \shipper\assets\NotificationAsset::register($this);
            }
        ?>
    <?php Pjax::end(); ?>

    <a class="mdc-button mdc-button--outlined button-shaped" href="<?php echo \yii\helpers\Url::to(['order-product/index']) ?>">
        <span class="mdc-button__label">Обновить записи</span>
    </a>

</div>

<?php try {
    echo GridView::widget([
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
                'label' => Yii::t('common', 'Vendor Status'),
                'attribute' => 'vendor_status',
                'format' => 'raw',
                'value' => function (OrderProduct $orderProduct, $index) use ($form, $orderProductForm) {
                    return $orderProduct->vendor_status ? \common\enums\OrderProductVendorStatus::getLabel($orderProduct->vendor_status) : $form->field($orderProductForm, "[$index]vendor_status")->dropDownList(OrderProductVendorStatus::listData(), ['prompt' => ''])->label(false);
                },
            ],
            [
                'label' => Yii::t('common', 'Vendor Comment'),
                'attribute' => 'vendor_comment',
                'format' => 'raw',
                'value' => function (OrderProduct $orderProduct, $index) use ($form, $orderProductForm) {
                    return $form->field($orderProductForm, "[$index]vendor_comment")->textarea(['rows' => 2])->label(false);
                },
            ],
            [
                'label' => 'Время заказа',
                'attribute' => 'order.created_at',
                'format' => 'raw',
                'value' => function (OrderProduct $orderProduct) {
                    return \common\helpers\SmartDateTimeFormatHelper::go($orderProduct->order->created_at);
                },
            ],
        ],
    ]);
} catch (Exception $e) {
} ?>

<?php if ($dataProvider->getCount()) {
//    echo Html::submitButton('Отправить', ['class' => 'btn btn-success']); ?>
    <button class="mdc-button mdc-button--unelevated button-shaped" href="<?php echo \yii\helpers\Url::to(['order-product/index']) ?>" type="submit">
        <span class="mdc-button__label">Отправить</span>
    </button>
<?php } ?>

<?php ActiveForm::end(); ?>

<!--Перенесено в layouts/main.php-->
<!--<div id="lightbox" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <button type="button" class="close hidden" data-dismiss="modal" aria-hidden="true">×</button>
        <div class="modal-content">
            <div class="modal-body">
                <img src="" alt="" />
            </div>
        </div>
    </div>
</div>-->
