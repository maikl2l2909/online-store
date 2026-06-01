<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\enums\CourierStatus;
use frontend\assets\OrderProductCourierAsset;
use yii\bootstrap\Modal;

OrderProductCourierAsset::register($this);

$this->title = Yii::t('frontend', 'Cabinet Courier');
$this->params['breadcrumbs'][] = $this->title;

$this->registerJs("
 $('.modalButton').on('click', function () {
        $('#modal').modal('show').find('#modalContent').load($(this).attr('href'));
    });
");
?>
<div class="courier-index">

    <p>
        <?php //echo Html::a(Yii::t('backend', 'Create Order'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    <h1><?php echo Yii::t('frontend', 'Cabinet Courier') ?></h1>
    <br/>
    <?php echo GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'options' => ['white-space' => 'normal'],
        'rowOptions' => function ($model) {
            switch ($model->courier_status) {
                case CourierStatus::NOT_IN_STOCK:
                    return ['class' => 'danger'];
                    break;
                /* case CourierStatus::OTHER_COLOR:
                    return ['class' => 'info'];
                    break; */
                case CourierStatus::STAFFED:
                    return ['class' => 'success'];
                    break;
                case CourierStatus::IN_STOCK:
                    return ['class' => 'success'];
                    break;
            }
        },
        'columns' => [
            [
                'label'     => 'Номер заказа',
                'attribute' => 'orderId',
                'format' => 'raw',
                'value'     => function (\common\models\OrderProduct $model) {
                    return Html::a($model->order_id, ['siblings-order-products', 'order_id' => $model->order_id], ['class' => 'modalButton', 'data-toggle' => "modal", 'data-target' => "#lightboxOrderProducts"]) . '    ' . '(' . $model->countOrderProductsInProcessing . '/' . $model->countOrderProducts .')';
                },
                'headerOptions' => ['width' => '30px'],
                'contentOptions'=> ['style' => 'max-width: 30px;'],
            ],
            [
                'label'  => 'Фото',
                'format' => 'raw',
                'value'  => function ($data) {
                    $pathPhoto = $data->product->getFirstPhotoHref(270, 360);
                    return Html::a(Html::img($pathPhoto), "#", ['class' => "thumbnail", 'data-toggle' => "modal", 'data-target' => "#lightbox"]) ;
                },
                'headerOptions' => ['width' => '240px'],
                'contentOptions'=> ['style' => 'width: 240px;'],
            ],
            [
                'label'     => 'Бренд',
                'attribute' => 'brandId',
                'value'     => 'product.brand.name',
                'headerOptions' => ['width' => '90px'],
                'contentOptions'=> ['style' => 'max-width: 90px;'],
                'filter' => Html::activeDropDownList($searchModel, 'brandId', $brands, ['class'=>'form-control', 'prompt' => 'Все бренды']),
            ],
            [
                'label'     => 'Артикул',
                'attribute' => 'productSku',
                'value'     => 'product.sku',
                'headerOptions' => ['width' => '60px'],
                'contentOptions'=> ['style' => 'max-width: 60px;'],
            ],

            [   'label'     => 'Размер',
                'attribute' => 'size',
                'headerOptions' => ['width' => '40px'],
                'contentOptions'=> ['style' => 'max-width: 40px;'],
            ],
            // 'quantity',
            [
                'label' => 'Базовая цена',
                'value' => function ($model) {
                    return Yii::$app->formatter->asCurrency($model->product->getStartPrice(), 'USD');
                },
                'headerOptions' => ['width' => '60px'],
                'contentOptions'=> ['style' => 'max-width: 60px;'],
            ],
            [
                'label' => 'Тип платежа',
                'attribute' => 'payment_method',
                'format' => 'raw',
                'filter' => \common\enums\PaymentMethod::listData(),
                'value' => function (\common\models\OrderProduct $orderProduct) {
                    return \yii\helpers\Html::dropDownList('payment_method', $orderProduct->payment_method, \common\enums\PaymentMethod::listData(), [
                        'class' => 'form-control',
                        'data-id' => $orderProduct->id,
                    ]);
                },
            ],
            [
                'label' => 'Статус курьера',
                'format' => 'raw',
                'filter'=> Html::activeDropDownList($searchModel, 'courier_status', CourierStatus::listData(), ['class'=>'form-control', 'prompt' => '']),
                'value' => function ($model) {
                    /*if ($model->staffed) {
                        $staffed = [CourierStatus::STAFFED => CourierStatus::getLabel(CourierStatus::STAFFED)];
                        return Html::dropDownList('courier_status', $model->courier_status, $staffed, ['class' => 'form-control']);
                    }*/
                    
                    return Html::dropDownList('courier_status', $model->courier_status, CourierStatus::listData(), [
                        'class' => 'form-control',
                        'data-id' => $model->id,
                    ]);
                },
                'headerOptions' => ['style' => 'min-width: 150px'],
                'contentOptions'=> ['style' => 'min-width: 150px;'],
            ],
            [
                'label' => 'Комментарий',
                'format' => 'raw',
                'value' => function ($model) {
                    return Html::textarea('courier_comment', $model->courier_comment, [
                        'class' => 'form-control',
                        'data-id' => $model->id,
                    ]);
                },
                'headerOptions' => ['style' => 'min-width: 250px'],
                'contentOptions'=> ['style' => 'min-width: 250px;'],
            ],
//            [
//                'class' => 'yii\grid\ActionColumn',
//                'template' => '{view}{update}',
//            ],
        ],
    ]); ?>

</div>

<div id="lightbox" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <button type="button" class="close hidden" data-dismiss="modal" aria-hidden="true">×</button>
        <div class="modal-content">
            <div class="modal-body">
                <img src="" alt="" />
            </div>
        </div>
    </div>
</div>

<?php Modal::begin([
    'id' => 'modal',
    'size' => 'modal-lg',
]);

echo "<div id='modalContent'></div>";

Modal::end(); ?>