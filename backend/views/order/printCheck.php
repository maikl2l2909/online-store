<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 08.02.2018
 * Time: 16:13
 */
use morphos\Russian\CardinalNumeralGenerator;

$this->registerJsFile(appendTimestamp('js/printSalesReceipt.js'), ['depends' => backend\assets\BackendAsset::class]);
?>

<head>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
</head>
<body>
<div style="display: flex; justify-content: center">
    <div style="width: 768px;">
        <p>
            Индивидуальный предприниматель Кýлич Екатерина Евгеньевна<br>
            Свидетельство о государственной регистрации<br>
            № 0651762 от 15.06.2017 г., УНП: 291499058,<br>
            224000, Брестская обл., г. Брест, в/ч 92616<br>
            р/с BY04OLMP30133000405880000933<br>
            в ОАО «Белгазпромбанк», БИК OLMPBY2X<br>
            E-mail: <a href="mailto:info@modnayamoda.by">info@modnayamoda.by</a> , тел. +375 (44) 749-66-76<br>
        </p>
        <p style="text-align: center; font-weight: 600;">
            <?php
            $date = new \Jenssegers\Date\Date();
            $date::setLocale('ru');
            ?>
            ТОВАРНЫЙ ЧЕК № <?= $nextNumberCheck ?> от <?= $date::now()->format('j F Y г') ?>.
        </p>
        <p>
            Клиент: <?= $order->name ?>
        </p>
        <br>
        <br>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th scope="col" style="text-align: center; vertical-align: top;">№ п/п</th>
                    <th scope="col" style="text-align: center; vertical-align: top;">Артикул</th>
                    <th scope="col" style="text-align: center; vertical-align: top;">Наименование товара</th>
                    <th scope="col" style="text-align: center; vertical-align: top;">Размер</th>
                    <th scope="col" style="text-align: center; vertical-align: top;">Ед.</th>
                    <th scope="col" style="text-align: center; vertical-align: top; width: 58px;">Кол-во</th>
                    <th scope="col" style="text-align: center; vertical-align: top;">Цена</th>
                    <th scope="col" style="text-align: center; vertical-align: top;">Стоимость</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($orderProducts as $key => $orderProduct) { ?>
                <tr>
                    <td style="text-align: center"><?= $key+1 ?></td>
                    <td style="text-align: left"><?= $orderProduct->product->brand->name . ' ' . $orderProduct->product->sku ?></td>
                    <td style="text-align: left"><?= $orderProduct->product->name ?></td>
                    <td style="text-align: center"><?= $orderProduct->size ?></td>
                    <td style="text-align: center">шт</td>
                    <td style="text-align: center"><?= $orderProduct->countGroupProduct ?></td>
                    <td style="text-align: center"><?php  $orderProduct->priceFinal = $orderProduct->getFinalPrice($order->currency_rate, $order->price_type);
                          if ($order->currency_code == 'RUB') {
                              echo Yii::$app->formatter->asDecimal(round($orderProduct->priceFinal), 2);
                          } else echo Yii::$app->formatter->asDecimal($orderProduct->priceFinal, 2); ?>
                    </td>
                    <td style="text-align: center">
                        <?php $orderProductFinalPrice = $orderProduct->priceFinal * $orderProduct->countGroupProduct;
                        if ($order->currency_code == 'RUB') {
                            echo Yii::$app->formatter->asDecimal(round($orderProductFinalPrice), 2);
                        } else echo Yii::$app->formatter->asDecimal($orderProductFinalPrice, 2); ?>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
            <tfoot>
            <?php if ($order->delivery_cost) { ?>
                <tr>
                    <td></td>
                    <td></td>
                    <td style="text-align: left">Доставка</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td style="text-align: center"><?php if ($order->currency_code == 'RUB') {
                            echo Yii::$app->formatter->asDecimal(round($order->delivery_cost), 2);
                        } else echo Yii::$app->formatter->asDecimal($order->delivery_cost, 2); ?>
                    </td>
                </tr>
            <? } ?>
                <tr>
                    <td></td>
                    <td></td>
                    <td style="text-align: left">ИТОГО</td>
                    <td></td>
                    <td style="text-align: center"><?= $totalCount ?></td>
                    <td></td>
                    <td></td>
                    <td style="text-align: center"><?php if ($order->currency_code == 'RUB') {
                        echo Yii::$app->formatter->asDecimal(round($totalPrice + $order->delivery_cost), 2);
                        } else echo Yii::$app->formatter->asDecimal($totalPrice + $order->delivery_cost, 2); ?>
                    </td>
                </tr>
            </tfoot>
        </table>

        <?php // первый символ строки в верхнем регистрке
        $string = CardinalNumeralGenerator::getCase($totalPrice + $order->delivery_cost, 'именительный');
        $char = mb_strtoupper(substr($string,0,2), "utf-8"); // это первый символ
        $string[0] = $char[0];
        $string[1] = $char[1];
        ?>

        <p>Всего наименований <?= count($orderProducts) ?> (<?= CardinalNumeralGenerator::getCase(count($orderProducts), 'именительный') ?>),
            в количестве <?= $totalCount ?> (<?= CardinalNumeralGenerator::getCase($totalCount, 'именительный') ?>) штуки,
            на сумму
            <?php if ($order->currency_code == 'RUB') {
                echo Yii::$app->formatter->asDecimal(round($totalPrice + $order->delivery_cost), 2) . ' (' .
                    CardinalNumeralGenerator::getCase(round($totalPrice + $order->delivery_cost), 'именительный') .
                    ') российских рублей 0 (ноль) копеек' ;
            } else echo Yii::$app->formatter->asDecimal($totalPrice + $order->delivery_cost, 2) . '<br>' .
                $string . ' белорусских рублей ' .
                 intval(substr(Yii::$app->formatter->asDecimal($totalPrice + $order->delivery_cost, 2), strpos(Yii::$app->formatter->asDecimal($totalPrice + $order->delivery_cost, 2),',')+1))  . ' копеек.'; ?>
        </p>

        <br>
        <p>Специалист по работе с клиентами _________________ Борохова Л. В.</p>
    </div>
</div>
<script src="http://code.jquery.com/jquery-3.3.1.js" integrity="sha256-2Kok7MbOyxpgUVvAk/HJ2jigOSYS2auK4Pfzbm7uH60=" crossorigin="anonymous"></script>
<script src="/js/printSalesReceipt.js"></script>
</body>
