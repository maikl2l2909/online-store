<?php

/* @var $orders \common\models\Order [] */
/* @var $shipmentReport \common\models\ShipmentReport */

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
            <td colspan="3">ВНУТРЕННИХ ПОЧТОВЫХ ОТПРАВЛЕНИЙ, ПОДДАНЫХ ОПС-471 ОТ <?= Yii::$app->formatter->asDate($shipmentReport->shipment->created_at, "d MMM y") ?></td>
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
        <?php $i = 0; ?>
        <?php foreach ($shipmentReportData['orders'] as $order) { ?>
            <tr>
                <td style="text-align: right"><?= $i+=1 ?></td>
                <td style="text-align: right"><?= $order['productCount']; ?></td>
                <td><?= $order['address'] ?></td>
                <td><?= $order['name'] ?></td>
                <td style="text-align: right"><?= $order['evaluation'] ?></td>
                <td style="text-align: right"><?= $order['imposedPayment'] ?></td>
            </tr>
        <?php } ?>
        <tr style="border-top: 2px solid #000000;">
            <td></td>
            <td style="text-align: right"><?= $shipmentReportData['totalCountOrderProducts'] ?></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
    </table>
</div>

</body>
