<?php

use morphos\Russian\MoneySpeller;
use common\models\Payment;

/* @var $barcode \backend\models\Barcode */
/* @var $order \common\models\Order */
/* @var $deliveryPostalStyle string */
/* @var $deliveryExpressStyle string */
/* @var $totalPrice integer */
/* @var $belpostConfigToUpdate boolean */
/* @var $barcodeBelpost \common\models\BarcodeBelpostConfig */

$this->registerJsFile(appendTimestamp('js/printSalesReceipt.js'), ['depends' => backend\assets\BackendAsset::class]);
?>

<head>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <style>
        .old-price {
            display: inline-block;
            position: relative;
        }

        .old-price:before,
        .old-price:after {
            border-bottom: 2px solid #000000;
            position: absolute;
            content: "";
            width: 100%;
            height: 60%;
            transform: rotate(25deg);
        }

        .old-price:after {
            transform: rotate(-25deg)
        }

        table {
            border-collapse: collapse;
        }

        td {
            padding: 5px; /* Поля вокруг содержимого ячеек */
            border: 1px solid black; /* Граница вокруг ячеек */
            box-sizing: border-box;
        }
    </style>

    <?php if ($belpostConfigToUpdate) { ?>
        <script>
            alert('Скоро закончатся трек номера для Белпочты, осталось : ' + <?= ($barcodeBelpost->barcode_last - $barcodeBelpost->barcode_current) ?>);
        </script>
    <? } ?>
</head>
<body style="font-family: 'Times New Roman'; font-size: 17px;">

    <div style="display: flex; justify-content: center; padding: 10px 0;">
        <div style="width: auto;  display: flex; align-items: center; flex-direction: column;">
            <div style="border: 1px solid #000000; width: 100%; height: 600px; padding: 5px 5px 5px 5px; margin-bottom: 10px;">
               <div style="height: 170px; margin-bottom: 5px; display: flex;">
                   <div style="width: 35%;">
                       <div style="font-weight: bold">Наименование и адрес <br> отправителя:</div>
                       <div>ИП Кулич Екатерина Евгеньевна</div>
                       <div>ул. Я.Купалы д.100/1 оф. 3</div>
                       <div>224020 Брест</div>
                       <div>№ телефона +375 (33) 6001125</div>
                       <div>e-mail info@modnayamoda.by</div>
                       <div style="font-size: 0.8em; align-self: flex-end; padding-right: 5px;">Масса ___________ плата за пересылку ___________</div>
                   </div>
                   <div style="width: 25%;  display: flex; justify-content: center;">
                       <div style="width: 200px;">
                           <img src="/img/e-commerce-logo.jpg" style="width: 100%;">
                       </div>
                   </div>
                   <div style="width: 44%; text-align: left;">
                       <div>Оплачено по договору №08/1198 от 17.08.2017</div>
                       <?php if ($order->payment->type == Payment::TYPE_IMPOSED) { ?>
                           <div>Объявленная ценность 0 руб. 00 коп.</div>
                           <div>ноль рублей ноль копеек</div>
                           <div>Наложенный платёж <?= MoneySpeller::spell($totalPrice, 'RUB', MoneySpeller::SHORT_FORMAT) ?></div>
                           <div><?= MoneySpeller::spell($totalPrice, 'RUB') ?></div>
                       <?php } ?>

                       <?php if ($order->payment->type == Payment::TYPE_PREPAYMENT) { ?>
                           <br>
                           <div>НП БЦ</div>
                           <div>ОЦ БЦ</div>
                       <?php } ?>
                       <div style="font-size: 1em; font-weight: bold; text-align: center;">За пересылку перевода <br>наложенного платежа плата не взимается!</div>
                   </div>
               </div>
                <br>
               <div style="height: 160px; margin-bottom: 10px; display: flex; justify-content: flex-end;">
                   <div style="width: 43%; display: flex; flex-direction: column;">
                       <div style="font-size: 1em; font-weight: bold; margin-bottom: 15px; text-align: center;">Срок хранения — 10 дней</div>
                       <div style="display: flex; justify-content: space-between; align-items: center;">
                           <div style="padding:10px; width: 60%; margin-left: 2%; border: 1px dashed #000000; display: flex; justify-content: center; align-items: center; flex-direction: column;">
                               <?= $barcode->getBarcodeJPG(1.0, 80); ?>
                               <?= strtoupper($barcode->value) ?>
                           </div>
                           <p style="margin-right: 20px;">Оттиск к/ш</p>
                       </div>
                   </div>
               </div>

               <div style="height: 200px; display: flex; margin-top: 20px;">
                   <div style="width: 400px; margin-right: 30px;">
                       <table style="font-size: 0.8em; padding: 5px 3px;">
                            <tr>
                                <td>
                                    <div style="display: flex;"><span>□</span> Эконом</div>
                                    <div style="display: flex;"><span style="<?= $deliveryPostalStyle ?>">□</span> Стандарт</div>
                                </td>
                                <td>Вручение в ОПС/пункте приема и выдачи</td>
                            </tr>
                           <tr>
                               <td><span style="<?= $deliveryExpressStyle ?>">□</span> Элит</td>
                               <td>Вручение на дому/в офисе с согласованием интервала доставки</td>
                           </tr>
                           <tr>
                               <td><span>□</span>Экспресс</td>
                               <td>Вручение на дому/в офисе в день приема с согласованием интервала доставки</td>
                           </tr>
                           <tr>
                               <td style="font-size: 0.9em; padding-bottom: 2px;" colspan="2">
                                   <div>Дополнительные сервисы: </div>
                                   <ul style="list-style-type:none; padding: 0; margin: 0;">
                                       <li><span>□</span> возврат документов Отправителю (при вручении вскрыть)</li>
                                       <li><span>□</span> получение части вложения</li>
                                       <li><span>□</span> ОСТОРОЖНО</li>
                                       <li><span>□</span> громоздкое</li>
                                   </ul>
                               </td>
                           </tr>
                       </table>
                   </div>
                   <div style="width: 500px;">
                       <div>Фамилия, имя, отчество и адрес получателя:</div>
                       <div>Кому:</div>
                       <div><?= $order->name ?></div>
                       <div>Куда:</div>
                       <div><?= $order->address ?></div>
                       <div>№ телефона &nbsp;<?= $order->phone ?></div>
                   </div>
               </div>
            </div>

            <?php if ($order->payment->type == Payment::TYPE_IMPOSED) { // если наложенный платёж ?>
            <div style="font-weight: bold;">4.2. Образец заполнения бланка почтового денежного перевода ф. ПС 112 наложенного платежа</div>
            <div style="border: 2px solid #000000; display: flex; width: 92%;">
                <div style="width: 74%; margin-right: 1%; padding-left: 1%;">
                    <div style="display: flex; flex-direction: column; align-items: center;">
                        <div style="font-weight: bold">Плата за пересылку перевода наложенного платежа не взимается</div>
                        <div style="font-weight: bold">Оплачено по договору №08/1198 от 17.08.2017</div>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div style="width: 120px; height: 80px; margin-left: 20px;">
                            <img src="/img/belpost-logo.jpg" style="width: 100%;">
                        </div>
                        <div style="margin-right: 30px;">ф. ПС112</div>
                    </div>
                    <div style="font-weight: bold; font-size: 1.4em; margin-left: 100px;">ПОЧТОВЫЙ ДЕНЕЖНЫЙ ПЕРЕВОД</div>
                    <div style="display: flex; align-items: center; height: 50px; margin-left: 140px;">НАЛОЖЕННЫЙ ПЛАТЁЖ <div class="old-price" style="margin-left:5px; border: 1px solid #000; font-size: 1.3em; width: 30px; height: 16px;"></div></div>
                    <div style="display: flex">
                        <div style="padding: 5px 12px; border: 1px solid #000000; width: 25%; font-weight: bold; text-align: center;"><?= Yii::$app->formatter->asDecimal(floor($totalPrice), 0) . ' руб. ' . intval(substr(Yii::$app->formatter->asDecimal($totalPrice, 2), strpos(Yii::$app->formatter->asDecimal($totalPrice, 2),',')+1)) . ' коп.';?></div>
                        <div style="padding: 5px 12px; border: 1px solid #000000; margin-left: 10px; width: 70%; font-weight: bold;"><?= MoneySpeller::spell($totalPrice, 'RUB') ?></div>
                    </div>
                    <div style="display: flex; font-size: 0.8em;">
                        <div style="width: 25%; display: flex; justify-content: center;">(сумма цифрами)</div>
                        <div style="margin-left: 10px; width: 70%; display: flex; justify-content: center;">(сумма прописью)</div>
                    </div>
                    <div>
                        ПОЛУЧАТЕЛЬ: ИП Кулич Екатерина Евгеньевна
                    </div>
                    <div style="margin-top: 10px;">
                        АДРЕС: р/с BY04OLMP30133000405880000933 в ОАО «Белгазпромбанк», БИКOLMPBY2X<br>
                        УНП 291499058, 224000, Брест
                    </div>
                    <div style="margin-top: 10px;">ОТПРАВИТЕЛЬ</div>
                    <div>Кому:</div>
                    <div><?= $order->name ?></div>
                    <div>Куда:</div>
                    <div><?= $order->address ?></div>
                    <div>№ телефона  &nbsp;<?= $order->phone ?></div>
                    <div style="display:flex; justify-content: space-between; width: 403px; height: 22px;">
                        <div style="display: flex; align-items: center; font-size: 0.8em;">Доставка <div style="border: 1px solid #000; font-size: 1.3em; width: 30px; height: 17px; margin-left: 8px;"></div></div>
                        <div style="display: flex; align-items: center; font-size: 0.8em;">уведомление<div style="border: 1px solid #000; display: inline-block; font-size: 1.3em; width: 30px; height: 17px; margin: 0 5px;"></div><div>&nbsp; заказное</div></div>
                    </div>
                    <div style="display:flex; justify-content: flex-end; width: 419px; height: 25px; padding: 1px;">
                        <div style="display: flex; align-items: center; font-size: 0.8em;"><div style="border: 1px solid #000; display: inline-block; font-size: 1.3em; width: 30px; height: 17px;"></div><div>&nbsp; электронное</div></div>
                    </div>
                    <div style="display: flex; margin-top: 11px;">
                        <div style="border-top: 1px solid #000000; width: 230px; display: flex; justify-content: center; font-size: 0.9em; height: 21px;"><?= strtoupper($barcode->value) ?></div>
                        <div style="border-bottom: 1px solid #000000; width: 296px; margin-left: 20px;"></div>
                    </div>
                    <div style="font-size: 0.8em; width: 70%; display: flex; justify-content: flex-end;">(назначение платежа)</div>
                    <div style="font-size: 0.8em; border-top: 1px solid #000000; width: 95%; display: flex; justify-content: center; margin-top: 29px;">(письменное сообщение)</div>
                </div>
                <div style="width: 26%; border-left: 1px solid #000000; display: flex; align-items: center; padding: 10px;">
                    <div style="margin-top: 150px;">Отметки отделения почтовой связи места приема: <br><span style="font-size: 1.1em;">Подпись</span></div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>



<script src="http://code.jquery.com/jquery-3.3.1.js" integrity="sha256-2Kok7MbOyxpgUVvAk/HJ2jigOSYS2auK4Pfzbm7uH60=" crossorigin="anonymous"></script>
<script src="/js/printSalesReceipt.js"></script>
</body>
