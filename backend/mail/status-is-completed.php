<div class="password-reset">
    <table border="0" cellspacing="0" cellpadding="0" style="max-width:600px">
        <tbody>
        <tr>
            <td>
                <table bgcolor="#b0003a" width="100%" border="0" cellspacing="0" cellpadding="0" style="min-width:332px; max-width:600px; border:1px solid #e0e0e0;
						border-bottom:0; border-top-left-radius:3px; border-top-right-radius:3px; ">
                    <tbody>
                    <tr><td height="72" colspan="3"></td></tr>
                    <tr>
                        <td width="32"></td>
                        <td style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:24px;color:#ffffff;line-height:1.25;">
                            Modnayamoda.by
                        </td>
                        <td width="32"></td>
                    </tr>
                    <tr><td height="18px" colspan="3"></td></tr>
                    </tbody>
                </table>
            </td>
        </tr>
        <tr>
            <td>
                <table bgcolor="#FAFAFA" width="100%" border="0" cellspacing="0" cellpadding="0" style="min-width:332px; max-width:600px;
						border:1px solid #f0f0f0;border-bottom:1px solid #c0c0c0;border-top:0;border-bottom-left-radius:3px;border-bottom-right-radius:3px">
                    <tbody>
                    <tr height="16px">
                        <td width="32px" rowspan="3"></td>
                        <td></td>
                        <td width="32px" rowspan="3"></td>
                    </tr>
                    <tr>
                        <td>
                            <h3>Добрый день!</h3>
                            <p>Ваш заказ отправлен на комплектацию.</p>
                            <table>
                                <thead>
                                <tr>
                                    <th>Артикул</th>
                                    <th>Размер</th>
                                    <th>Кол-во</th>
                                    <th>Цена</th>
                                    <th>Итого, <?php $orderProducts[0]->order->currency_code ?></th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                $i = 1;
                                $finalPrice = 0;
                                ?>
                                <?php foreach ($orderProducts as $orderProduct) { ?>
                                    <?php $orderProductFinalPrice = $orderProduct->getFinalPrice($orderProduct->order->currency_rate, $orderProduct->order->price_type) ?>
                                    <?php $finalPrice += $orderProductFinalPrice; ?>
                                    <tr>
                                        <td><?php echo $orderProduct->product->sku ?></td>
                                        <td><?php echo $orderProduct->size ?></td>
                                        <td><?php echo $orderProduct->quantity ?></td>
                                        <td><?php echo \Yii::$app->formatter->asCurrency($orderProductFinalPrice, $orderProduct->order->currency_code) ?></td>
                                        <td rowspan="<?php echo $i ?>"><?php echo \Yii::$app->formatter->asCurrency($orderProductFinalPrice * $orderProduct->quantity, $orderProduct->order->currency_code) ?></td>
                                    </tr>
                                    <?php $i++ ?>
                                <?php } ?>
                                </tbody>
                            </table>
                            <?php if (isset($orderProducts[0]->order->delivery_id)) { ?>
                                <p>Итого с доставкой: <?php echo Yii::$app->formatter->asCurrency($finalPrice + $orderProduct->order->delivery_cost, $orderProduct->order->currency_code) ?></p>
                                <p>Условия доставки: <?php echo $orderProducts[0]->order->delivery->name ?></p>
                            <?php } ?>
                            <?php if (isset($orderProducts[0]->order->payment_id)) { ?>
                                <p>Условия оплаты:   <?php echo $orderProducts[0]->order->payment->name ?></p>
                            <?php } ?>
                            <br/>
                            <p>Когда мы отправим заказ, мы пришлем вам на почту трек-номер для отслеживания посылки.</p>
                        </td>
                    </tr>
                    <tr height="32px"></tr>
                    </tbody>
                </table>
            </td>
        </tr>
        <tr height="16px"></tr>
        <tr>
            <td>
                <table style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:10px;color:#666666;line-height:18px;padding-bottom:10px">
                    <tbody>
                    <tr>
                        <td>
                            <p>С уважением</p>
                            <p>команда интернет-магазина "Модная мода"</p>
                            <p>Ул. Воровского д.29, оф. 157, Брест, Беларусь, 224030</p>
                            <p><a href="https://modnayamoda.by/">modnayamoda.by</a></p>
                            <p>+375 33 600 11 25</p>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </td>
        </tr>
        </tbody>
    </table>
</div>
