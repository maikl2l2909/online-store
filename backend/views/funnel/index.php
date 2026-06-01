<?php

use backend\assets\DateRangePickerAsset;
use backend\assets\UriJsAsset;
use yii\bootstrap\ActiveForm;
use yii\bootstrap\Html;

/* @var $orderStatusesIDsCount array */
/* @var $orderStatuses array|\common\models\OrderStatus[] */
/* @var $this \yii\web\View */
/* @var $orders array|\common\models\Order[] */

UriJsAsset::register($this);
DateRangePickerAsset::register($this);

$this->title = 'Воронка';
$this->params['breadcrumbs'][] = $this->title;

?>
<style>
    .funnel-status {
        display: table-cell;
        min-width: 282px;
        max-width: 282px;
        vertical-align: top;
        padding-right: 10px;
        position: relative;
        height: 100%;
        z-index: 20;
    }
    .funnel-head {
        height: 67px;
        text-align: center;
        position: relative;
        padding: 15px 10px 10px;
    }
    .head-title {
        text-overflow: ellipsis;
        overflow: hidden;
        white-space: nowrap;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 700;
    }
    .funnel-item {
        border: 1px solid rgba(0,0,0,.2);
        border-radius: 3px;
        margin: 0 0 5px;
        background: #fff;
        padding: 6px 8px;
        position: relative;
        font-size: 15px;
    }
    .first-line {
        display: flex;
    }
    .primary-text {
        margin-right: auto;
        overflow: hidden;
    }
    .order-name {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .order-date {
        font-size: 12px;
        color: rgba(0, 0, 0, 0.54);
    }
    .secondary-text {
        font-size: 13px;
    }
</style>

<?php $this->registerJs('
    $("#manager_id").on("change", function () {
        let url = new URI(location.href);
               
        if (url.hasQuery("manager_id")) {
            url.removeSearch(["manager_id"]);
            url.addQuery("manager_id", $(this).find("option:selected").val());
            location.href = url.toString();
        } else {
            this.form.submit();
        }   
    });
') ?>

<?php $form = ActiveForm::begin([
    'action' => Yii::$app->request->url,
    'method' => 'get',
    'options' => ['class' => 'form-inline'],
]); ?>

<p>
    <div class="btn-group">
        <div id="report-range" class="btn btn-default btn-sm">
            <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>&nbsp;
            <span><!-- ex.: 5 декабря 2017 г. — 3 января 2018 г. --></span>
        </div>

        <?= Html::a('<i class="fa fa-times"></i>', [
                'funnel/index',
                'startDate' => '2017-09-09',
                'endDate' => date('Y-m-d'),
            ] + Yii::$app->request->queryParams, [
            'id' => 'report-range-reset',
            'class' => 'btn btn-default btn-sm',
            'data-toggle' => 'tooltip',
            'title' => 'Сбросить период',
        ]) ?>
    </div>

    <?= $form->field($model, 'manager_id', [ 'options' => ['style' => 'display:inline-block; margin-left:20px;']])->dropDownList($userManagerList, ['prompt' => 'Менеджеры',])->label(false) ?>
</p>

<?php ActiveForm::end(); ?>

<div class="funnel-wrapper" style="overflow: auto">
    <?php foreach ($orderStatuses as $orderStatus) { //var_dump($orderStatus->orders); die;?>
        <div class="funnel-status">
            <div class="funnel-head">
                <div class="head-title"><?php echo $orderStatus->name ?></div>
                <div class="head-info">Заказов:
                    <?php echo array_key_exists($orderStatus->id, $orderStatusesIDsCount) ? $orderStatusesIDsCount[$orderStatus->id] : '0'; ?>
                </div>
            </div>
            <div class="funnel-items">
                <?php foreach ($orders as $order) { ?>
                    <?php if ($order->order_status_id === $orderStatus->id) { ?>
                        <div class="funnel-item">
                            <div class="first-line">
                                <div class="primary-text">
                                    <div class="order-name">
                                        <a href="<?php echo \yii\helpers\Url::to([
                                            '/order/view',
                                            'id' => $order->id
                                        ]) ?>" target="_blank"><?php echo $order->name ?></a>
                                    </div>
                                </div>
                                <div class="order-date">
                                    <?= \common\helpers\SmartDateTimeFormatHelper::go($order->created_at) ?>
                                </div>
                            </div>
                            <div class="secondary-text">
                                <div><?php echo  Yii::$app->formatter->asCurrency($order->orderCost * $order->currency_rate, $order->currency_code); ?></div>
                                <div><?php // echo $order->orderStatus->name ?></div>
                            </div>
                        </div>
                    <?php } ?>
                <? } ?>
            </div>
        </div>
    <?php } ?>
</div>
