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
                            <p>Вы получили доступ к оптовому каталогу интернет-магазина "Модная мода".</p>
                            <p>Данные для входа:</p>
                            <p>
                                Email: <?= $user->email ?><br>
                                <?php if(isset($password)) { ?>
                                    <?php echo Yii::t('frontend', 'Password') ?>: <?php echo $password ?>
                                <?php } else { ?>
                                    <?= Yii::t('frontend', 'Password') ?>: <i>используйте пароль для розничной версии сайта</i>
                                    <br>
                                    <?php $fastLoginHref = env('OPT_HOST_INFO') . \yii\helpers\Url::to(['sign-in/wholesale-fast-login', 'token' => $userToken->token]); ?>
                                        <div><!--[if mso]>
                                          <v:roundrect xmlns:v="urn:schemas-microsoft-com:vml" xmlns:w="urn:schemas-microsoft-com:office:word" href="<?= $fastLoginHref ?>" style="height:36px;v-text-anchor:middle;width:250px;" arcsize="50%" strokecolor="#c9c9c9" fillcolor="#fafafb">
                                            <w:anchorlock/>
                                            <center style="color:#2f353e;font-family:sans-serif;font-size:13px;font-weight:bold;">Быстрый вход (без ввода пароля)</center>
                                          </v:roundrect>
                                        <![endif]--><a href="<?= $fastLoginHref ?>"
                                        style="background-color:#fafafb;border:1px solid #c9c9c9;border-radius:18px;color:#2f353e;display:inline-block;font-family:sans-serif;font-size:13px;font-weight:bold;line-height:36px;text-align:center;text-decoration:none;width:250px;-webkit-text-size-adjust:none;mso-hide:all;">Быстрый вход (без ввода пароля)</a></div>
                                    <br>
                                    <span style="font-size:12px;">Кнопка быстрого входа активна до <?= date('j.m.Y H:i', $userToken->expire_at) ?> и может быть использована только один раз. <a href="https://modnayamoda.by/user/sign-in/request-password-reset">Восстановить</a> пароль можно на розничной версии сайта.</span>
                                <?php } ?>
                            </p>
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
