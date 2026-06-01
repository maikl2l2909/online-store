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
                            <p>
                                Email: <?= $email ?>
                                <br>
                                <br>
                                <a style="border: 1px solid #000000; padding: 5px 10px; text-decoration: none;" href="<?= \yii\helpers\Url::base(true) . '/site/congratulations-subscribe?email=' . $email . '&token=' . $token; ?>">Подтвердить подписку.</a>
                            </p>
                        </td>
                    </tr>
                    <tr height="32px">&ensp;</tr>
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
                            <p>ул. Янки Купалы, д. 100/1, оф. 9., Брест, Беларусь, 224020</p>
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
