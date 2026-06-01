<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use common\models\Accounting;
use common\enums\PaymentMethod;
use common\enums\DeliveryMethod;
use common\enums\RecordStatus;
use common\enums\InvoiceStatus;

/* @var $this yii\web\View */
/* @var $model common\models\Accounting */

$this->title = sprintf('Запись #%s (%s)', $model->id, $model->product->getBrandAndSkuString());
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Accounting'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$payedDaysCountAverage = $model->getPayedDaysCountAverage();
?>
<div class="accounting-view">

    <p>
        <?php // Кнопка "Назад"
            echo Html::a(
                Yii::t('backend', 'Back'),
                ($backLink = Yii::$app->request->referrer) ? $backLink : ['/accounting/index'],
                ['class' => 'btn btn-primary']
            );
        ?>
    </p>

    <?php echo DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'order_id',
                'format' => 'raw',
                'value' => function (Accounting $accounting) {
                    return Html::a($accounting->order_id, ['/order/view', 'id' => $accounting->order_id]);
                },
            ],
            [
                'attribute' => 'productBrandName',
                'value' => function (Accounting $accounting) {
                    return $accounting->product->brand->name;
                },
            ],
            [
                'attribute' => 'productSku',
                'value' => function (Accounting $accounting) {
                    return $accounting->product->sku;
                },
            ],
            [
                'attribute' => 'orderProductSize',
                'value' => function (Accounting $accounting) {
                    return $accounting->orderProduct->size;
                },
            ],
            [
                'attribute' => 'payment_method',
                'value' => function (Accounting $accounting) {
                    return PaymentMethod::getLabel($accounting->payment_method);
                },
            ],
            [
                'attribute' => 'delivery_method',
                'value' => function (Accounting $accounting) {
                    return DeliveryMethod::getLabel($accounting->delivery_method);
                },
            ],
            [
                'attribute' => 'status_record',
                'value' => function (Accounting $accounting) {
                    return RecordStatus::getLabel($accounting->status_record);
                },
            ],
            [
                'attribute' => 'status_invoice',
                'value' => function (Accounting $accounting) {
                    return InvoiceStatus::getLabel($accounting->status_invoice);
                },
            ],          
            [
                'attribute' => 'price_product',
                'format' => ['currency', 'USD'],
            ],
            [
                'attribute' => 'price_invoice_byn',
                'format' => ['currency', 'BYN'],
            ],
            [
                'attribute' => 'price_invoice_usd',
                'format' => ['currency', 'USD'],
            ],
            'created_at:datetime',
            'updated_at:datetime',
            [
                'label' => Yii::t('backend', 'Payed at') . " <span class='descLabel'>(среднее время оплаты {$payedDaysCountAverage})</span>",
                'attribute' => 'payed_at',
                'format' => 'date',
            ],
            [
                'attribute' => 'created_by',
                'format' => 'raw',
                'value' => function (Accounting $accounting) {
                    return Html::a($accounting->getUser($accounting->created_by)->username, ['/user/view', 'id' => $accounting->created_by]);
                },
            ],
            [
                'attribute' => 'updated_by',
                'format' => 'raw',
                'value' => function (Accounting $accounting) {
                    return Html::a($accounting->getUser($accounting->updated_by)->username, ['/user/view', 'id' => $accounting->updated_by]);
                },
            ],
        ],
    ]) ?>

</div>
