<?php

use common\helpers\OrderHelper;
use common\models\ExchangeRate;
use common\models\Order;
use yii\web\View;

$totalCostInUsDollars = \Yii::$app->getSession()->getFlash('totalCostInUsDollars') ?? 0;
$orderId = \Yii::$app->getSession()->getFlash('orderId');
$mailingListStatus = \Yii::$app->getSession()->getFlash('mailingListStatus');

$js = <<<JS
fbq('track', 'Purchase', {
    value: {$totalCostInUsDollars},
    currency: 'USD',
});
JS;

if ($order = Order::findOne($orderId)) {
    $items = '';
    $rub = ExchangeRate::find()->select('value')->where(['code' => 'RUB'])->scalar();
    foreach ($order->orderProducts as $orderProduct) {
        $price = $rub * $orderProduct->price_retail_final;
        $offerID = $orderProduct->product_id .
            ($orderProduct->product->getProductColors()->one() ? $orderProduct->product->getProductColors()->one()->id : '') .
            (\common\models\Size::find()->where(['value' => $orderProduct->size])->one() ? \common\models\Size::find()->where(['value' => $orderProduct->size])->one()->id : '');
        $items .= ("{ id: {$offerID}, qnt: 1, price: {$price}}," . PHP_EOL);
    }
    $items = rtrim($items, ',' . PHP_EOL);
    
    $js .= <<<JS

(window["rrApiOnReady"] = window["rrApiOnReady"] || []).push(function() {
    try {
        rrApi.order({
            transaction: "{$order->id}",
            items: [
                {$items}
            ]
        });
    } catch(e) {}
});
JS;
    
    if ($order->email) {
        $js .= <<<JS

(window["rrApiOnReady"] = window["rrApiOnReady"] || []).push(function() { rrApi.setEmail("{$order->email}"); });
JS;
    }
}

$this->registerJs($js, View::POS_BEGIN);

if ($mailingListStatus) {
    $js = <<<JS
        window.onload = function() {
            yaCounter45800370.reachGoal('add_email_to_mailing_list');
        }
JS;
}
$this->registerJs($js, View::POS_END);
?>

<?php
// если $order !== null, то был сделан заказ
if ($order) { ?>
    <div class="text-center" style="margin: 0px 0px 90px;">
        <span style="line-height: 1.5; font-size: 16px; line-height: 25px;"><?= $order->name ?>,<br>спасибо, что выбрали интернет-магазин Модная мода!</span>
    </div>
    <div class="text-center" style="width: 50%; border: 2px solid rgba(0, 0, 0, .12); margin: 0 auto;">
        <span style="font-size: 25px; line-height: 40px; font-weight: 400; margin: 0px 0px 40px;">Ваш заказ подтверждён!</span>
        <span style="font-size: 20px; font-size: 16px; line-height: 25px; font-weight: 500;"><span style="color: rgba(0, 0, 0, 0.60);">Номер заказа:</span> № <?= $order->id ?></span>
        <br>
    </div>
    <div class="text-center" style="font-size: 20px; margin-top: 0px;">
        <span>Итого: <span style="color: #d42222;"><?= OrderHelper::getFinalPrice($order) ?></span></span>
    </div>
    <div class="text-center" style="margin: 0px; font-size: 16px;">Мы с радостью ответим на все ваши вопросы.<br>+375 (33) 600-11-25</div>
<?php
// когда $order === null, можно придумать какую-нибудь заглушку?
} else { ?>
    <div>
        <h3>Большое спасибо за ваш заказ!</h3> <p>После уточнения наличия с вами свяжется менеджер. </p>
        <p>А пока можете оценить самые популярные модели на нашей странице в инстраграмме <a href="https://www.instagram.com/modnayamoda.by/" style="color:#1a0dab">https://www.instagram.com/modnayamoda.by/</a> или Вконтакте  <a href="https://vk.com/modnayamodaby" style="color:#1a0dab">https://vk.com/modnayamodaby</a> </p>
    </div>
<?php } ?>
