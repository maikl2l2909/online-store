<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 08.02.2018
 * Time: 16:13
 */
use morphos\Russian\CardinalNumeralGenerator;
use function morphos\Russian\pluralize;

/* @var $orders \common\models\Order[] */

$this->registerJsFile(appendTimestamp('js/printSalesReceipt.js'), ['depends' => backend\assets\BackendAsset::class]);
?>

<head>
    <link rel="stylesheet" href="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <style>
        .row {
            margin-bottom: 80px;
        }
        
        .row:last-child {
            margin-bottom: 0;
        }
    </style>
</head>
<body>
<div style="display: flex; justify-content: center">
    <div style="width: 1280px; padding: 0 15px;">
        <?php foreach ($orders as $order) { ?>
            <div class="row" style="display:flex;">
                <div style="display: inline-block; width: 49%;">
                    <div style="margin-bottom: 5px;"><span style="font-weight: 600; font-size: 24px; line-height: 22px;"><?= $order->name ?></span></div>
                    <div style="margin-bottom: 15px;"><span><?= ($order->postal_code) ? $order->postal_code . ', ' . $order->address : $order->address ?></span></div>
                    <div>
                        <div style="display: inline-block; width: 30%;"><span>Номер телефона</span></div>
                        <div style="display: inline-block; width: 65%;"><span><?= $order->phone ?></span></div>
                    </div>
                </div>
                <div style="display: inline-block; width: 49%; margin-left: auto;">
                    <?php if (isset($order->payment->type) && $order->payment->type == \common\models\Payment::TYPE_IMPOSED) { ?>
                        <div>
                            <div>
                                <div style="display: inline-block; width: 49%;">
                                    <span>ОБ</span>
                                </div>
                                <div style="display: inline-block; width: 49%; text-align: right;">
                                    <span><?= round($order->orderCost * $order->currency_rate + $order->delivery_cost) . ' росс.рублей'; ?></span>
                                </div>
                            </div>
                            <div style="margin-bottom: 20px;">
                                <span><?php if ($order->currency_code == 'RUB') {
                                         echo ' ' .
                                             Yii::t('backend', '{n, spellout}', ['n' => round($order->orderCost * $order->currency_rate + $order->delivery_cost)]) .
                                             ' рублей 00 копеек' ; } ?></span>
                            </div>
                            <div>
                                <div style="display: inline-block; width: 49%;">
                                    <span>НП</span>
                                </div>
                                <div style="display: inline-block; width: 49%; text-align: right;">
                                    <span><?= round($order->orderCost * $order->currency_rate + $order->delivery_cost) . ' росс.рублей'; ?></span>
                                </div>
                            </div>
                            <div>
                                <span><?php if ($order->currency_code == 'RUB') {
                                        echo ' ' .
                                            Yii::t('backend', '{n, spellout}', ['n' => round($order->orderCost * $order->currency_rate + $order->delivery_cost)]) .
                                             ' рублей 00 копеек' ; } ?></span>
                            </div>
                        </div>
                    <?php } else { ?>
                        <div>
                            <div>
                                <div style="display: inline-block; width: 32%; margin-bottom: 40px;">
                                    <span>ОБ</span>
                                </div>
                                <div style="display: inline-block; width: 32%;">
                                    <span><?= 'БЦ'; ?></span>
                                </div>
                                <div style="display: inline-block; width: 33%; text-align: right;">
                                    <span><?= 'росс.рублей'; ?></span>
                                </div>
                            </div>
                            <div>
                                <div style="display: inline-block; width: 32%; margin-bottom: 40px;">
                                    <span>НП</span>
                                </div>
                                <div style="display: inline-block; width: 32%;">
                                    <span><?= 'БЦ'; ?></span>
                                </div>
                                <div style="display: inline-block; width: 33%; text-align: right;">
                                    <span><?= 'росс.рублей'; ?></span>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
    </div>
</div>
<script src="//code.jquery.com/jquery-3.3.1.js" integrity="sha256-2Kok7MbOyxpgUVvAk/HJ2jigOSYS2auK4Pfzbm7uH60=" crossorigin="anonymous"></script>
<script src="/js/printSalesReceipt.js"></script>
</body>
