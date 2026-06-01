<?php

/* @var $orders \common\models\Order [] */
/* @var $shipment \common\models\Shipment */
use Geocoder\Query\GeocodeQuery;
use common\models\Payment;

$httpClient = new \Http\Adapter\Guzzle6\Client();
$provider = new \Geocoder\Provider\Yandex\Yandex($httpClient, null, env('YANDEX_HTTP_GEOCODER_KEY'));
$geocoder = new \Geocoder\StatefulGeocoder($provider, 'ru');
?>

<head>
    <link rel="stylesheet" href="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
        }
        th, td {
            padding: 5px;
            text-align: left;
            height: 34px;
        }
    </style>
</head>
<body>
    <div style="display: flex; justify-content: center; margin-top: 30px;">
        <table>
            <tr>
                <td></td>
                <td></td>
                <td>СПИСОК</td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td colspan="3">ВНУТРЕННИХ ПОЧТОВЫХ ОТПРАВЛЕНИЙ, ПОДДАНЫХ ОПС-471 ОТ <?= Yii::$app->formatter->asDate($shipment->created_at, "d MMM y") ?></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td>ОТПРАВИТЕЛЬ</td>
                <td>КУЛИЧ ЕКАТЕРИНА ЕВГЕНЬЕВНА</td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th>№ П/П</th>
                <th>Кол-во ед.</th>
                <th>Адрес/Город</th>
                <th>ФИО</th>
                <th style="width: 100px; text-align: right">Оценка</th>
                <th>Налож.платеж</th>
            </tr>
            <?php $totalCountOrderProducts = 0; ?>
            <?php foreach ($orders as $i => $order) { ?>
                <tr>
                    <td style="text-align: right"><?= $i+1 ?></td>
                    <td style="text-align: right"><?php echo $order->productCount; $totalCountOrderProducts += $order->productCount; ?></td>
                    <td>
                        <?php $geocode = $geocoder->geocodeQuery(GeocodeQuery::create($order->address))->first();
                        echo $geocode->getLocality() ? $geocode->getLocality() :
                            ($geocode->getSubLocality() ? $geocode->getSubLocality() :
                                ($geocode->getAdminLevels()->first()->getName() ? $geocode->getAdminLevels()->first()->getName() :
                                    null)); ?>
                    </td>
                    <td><?= $order->name ?></td>
                    <td style="text-align: right"><?= $order->payment->type == Payment::TYPE_PREPAYMENT ? 'БЦ' : Yii::$app->formatter->asCommaSeparatedFloat($order->totalCost); ?></td>
                    <td style="text-align: right"><?= $order->payment->type == Payment::TYPE_PREPAYMENT ? 'БЦ' : Yii::$app->formatter->asCommaSeparatedFloat($order->totalCost); ?></td>
                </tr>
            <?php } ?>
            <tr style="border-top: 2px solid #000000;">
                <td></td>
                <td style="text-align: right"><?= $totalCountOrderProducts ?></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
        </table>
    </div>

<script src="//code.jquery.com/jquery-3.3.1.js" integrity="sha256-2Kok7MbOyxpgUVvAk/HJ2jigOSYS2auK4Pfzbm7uH60=" crossorigin="anonymous"></script>
<script src="/js/printSalesReceipt.js"></script>
</body>
