<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 08.02.2018
 * Time: 16:13
 */
use morphos\Russian\CardinalNumeralGenerator;
use function morphos\Russian\pluralize;

/* @var $orders \common\models\Order [] */

?>

<head>
    <link rel="stylesheet" href="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
</head>
<body>

    <div style="display: flex; justify-content: center; flex-direction: column">
        <?php foreach ($orders as $order) { ?>
            <?php foreach ($order->getOrderProducts()->all() as $orderProduct) { ?>
                <div style="font-size: 18px;">
                    <?= $orderProduct->product->brand->name . ' ' . $orderProduct->product->sku; ?>
                </div>
            <?php } ?>
        <?php } ?>
    </div>

<script src="//code.jquery.com/jquery-3.3.1.js" integrity="sha256-2Kok7MbOyxpgUVvAk/HJ2jigOSYS2auK4Pfzbm7uH60=" crossorigin="anonymous"></script>
<script src="/js/printSalesReceipt.js"></script>
</body>
