<?php

use common\assets\MaterialIcons;
use common\models\Category;
use yii\bootstrap\Nav;
use common\widgets\ExtNavBar as NavBar;
use yii\helpers\Html;
use yii\helpers\Url;
use common\enums\PriceType;
use common\models\User;

/* @var $this \yii\web\View */
/* @var $content string */

MaterialIcons::register($this);

$this->beginContent('@frontend/views/layouts/_clear.php');

$this->registerJsFile(appendTimestamp('js/region-definition.js'), ['depends' => \frontend\assets\FrontendAsset::class]);

/*$this->registerJs('
    $("#mailingListForm").on("beforeSubmit",(function(e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        var form = $("#mailingListForm");
        $.ajax({
            url: "/site/mailing-list",
            method: "POST",
            data: form.serialize(),
            type: "json",
            success: function (result) {
                alert("Заявка успешно добавлена!");
            }
        })   
        return false;
    }));
');*/

// @param bool $setCanonical true, try to create a canonical url and og url, action needs to have params
// @param bool $checkDb try to get from DB params, true: try to get info from DB if it doesn't find save a new field
// associated to current host + '/' + path, false: it just set the params give in the call. The db params has priority
// over the call function params. It does a merge
$setCanonical = false;
$checkDb = true;
Yii::$app->seotools->setMeta([/*'title' => \Yii::t('title','A good title for this page')*/], $setCanonical, $checkDb);

// Родительские категории для сабнавбара
$categories = Yii::$app->db->cache(function ($db) {
    return Category::find()->select(['name', 'slug'])->parent()->active()->asArray()->all();
});
$items = [];

//$bigSizeIds = (array_keys(array_filter(Yii::$app->allSizes, function($sizeValue) {
//    return $sizeValue >= 50;
//})));
$bigSizes = Url::to(['/big-sizes']);

$items [] = ['label' => 'Большие размеры', 'url' => $bigSizes];
$items [] = ['label' => 'Распродажа', 'url' => 'brand/rasprodaza'];
foreach ($categories as $category) {
    $items[] = ['label' => Yii::t('frontend', $category['name']), 'url' => '/'.$category['slug']];
}

// На мобильниках скрываем блок с категориями в голове
$isPhone = (Yii::$app->mobileDetect->isMobile() && !Yii::$app->mobileDetect->isTablet()) ? ' navbar-phone' :'';

$shoppingCartUrl = '/cart/index';

$shoppingCartButton = '<div class="shopping-cart-widget">'
    . '<div class="cart-widget" data-cart-widget-url="' . Url::toRoute(['/cart/cart-widget']) . '">'
    . $this->render('../../views/cart/cart-widget')
    . '</div>'
    . '</div>';

/**
 * <div class="navbar-header">
 *   <button type="button"class="navbar-toggle collapsed" data-toggle="collapse" data-target="#w0-collapse" aria-expanded="false"><span class="sr-only">Toggle navigation</span>
 *     <span class="icon-bar"></span>
 *     <span class="icon-bar"></span>
 *     <span class="icon-bar"></span>
 *   </button>
 *   <a class="navbar-brand" href="#">...</a>
 *   <!-- тут дополнительный HTML -->
 * <div>
 */
$extraHtmlAfterBrand = <<<HTML
<div class="shoppingCartButtonOutDropDownList"><a href="$shoppingCartUrl">$shoppingCartButton</a></div>
HTML;

/*$headerDeliveryText = '';
if (Yii::$app->isoCode === 'BY') {
    $headerDeliveryText = 'Бесплатно доставляем по Беларуси';
} elseif (Yii::$app->isoCode === 'RU') {
    $headerDeliveryText = 'Доставляем по всей России';
}*/
$this->registerCss('
@import url(//db.onlinewebfonts.com/c/93bdb84ac8bfbd16846e45eb74d38626?family=MBPictureHouseOneW01-Bold);
@font-face {font-family: "MBPictureHouseOneW01-Bold"; src: url("//db.onlinewebfonts.com/t/93bdb84ac8bfbd16846e45eb74d38626.eot"); src: url("//db.onlinewebfonts.com/t/93bdb84ac8bfbd16846e45eb74d38626.eot?#iefix") format("embedded-opentype"), url("//db.onlinewebfonts.com/t/93bdb84ac8bfbd16846e45eb74d38626.woff2") format("woff2"), url("//db.onlinewebfonts.com/t/93bdb84ac8bfbd16846e45eb74d38626.woff") format("woff"), url("//db.onlinewebfonts.com/t/93bdb84ac8bfbd16846e45eb74d38626.ttf") format("truetype"), url("//db.onlinewebfonts.com/t/93bdb84ac8bfbd16846e45eb74d38626.svg#MBPictureHouseOneW01-Bold") format("svg"); }
.navbar-brand,.navbar:first-child .navbar-brand{
   line-height: 37.5px;
   font-family: "MBPictureHouseOneW01-Bold";
   font-size: 30px;
}');
?>
<div class="wrap">
    <?php
    $parseUrlData = explode(".", parse_url(Url::base(true), PHP_URL_HOST));
    $topLevelDomain = end($parseUrlData); // by/ru/com
    NavBar::begin([
        //'brandLabel' => Yii::$app->name,
        'brandLabel' => $topLevelDomain == 'by' ? '<img alt="Brand" src="/img/MODNAYMODA.BY-white-transparent-269x20.png">' : 'modnaya-moda.' . $topLevelDomain,
        'brandUrl' => '/',
        //'brandUrl' => Yii::$app->homeUrl,
        'options' => ['class' => 'navbar-inverse navbar-static-top'],
        'innerContainerOptions' => ['class' => $containerCssClassName],
        'extraHtmlAfterBrand' => $extraHtmlAfterBrand,
    ]); ?>
    <div class="header-title-contacts">
        <div class="header-title-phone">
            <?php $phoneNumber = ('RU' === Yii::$app->isoCode) ? '+7 (495) 369-28-85' : '+375 (33) 600-11-25'; ?>
            <a href="tel:<?php echo $phoneNumber ?>"><?php echo $phoneNumber ?></a>
        </div>
        <!--<div class="header-title-location">Москва и Московская область</div>-->
    </div>
    <div class="header-title-description">Интернет-магазин <br> женской одежды</div>

    <!--<div class="header-delivery-text"><?/*= $headerDeliveryText */?></div>-->
    <?php
        $menuItemsArray = [];

        /* ГЕОЛОКАЦИЯ */
        $menuItemsArray[] = [
            'label' => '<i class="material-icons mdc-button__icon">near_me</i><span></span>',
            'options' => [
                'class' => 'header-region',
                'data-container' => 'body',
                'data-toggle' => 'popover',
                'data-placement' => 'bottom',
            ],
        ];

        $this->registerJsVar('userIP', Yii::$app->request->userIP); // Для тестов московский ip - 195.218.132.1, piter - 195.190.96.1
        $this->registerJsVar('dadataToken', env('DADATA_TOKEN'));

         if (Yii::$app->geoip->ip(Yii::$app->request->userIP)->isoCode === 'BY') {
             $this->registerJsVar('regionBy',true);
         } else {
             $this->registerJsVar('regionBy',false);
         }

        $menuItemsArray[] = [
            'label' => 'Доставка и оплата',
            'url' => Url::toRoute(['/page/view', 'slug' => 'dostavka-i-oplata']),
        ];
        
        //$menuItemsArray[] = ['label' => Yii::t('frontend', 'Signup'), 'url' => ['/user/sign-in/signup'], 'visible'=>Yii::$app->user->isGuest];
        $menuItemsArray[] = ['label' => Yii::t('frontend', 'Login'), 'url' => ['/user/sign-in/login'], 'visible'=>Yii::$app->user->isGuest];
        $menuItemsArray[] = [
            'label' => Yii::$app->user->isGuest ? '' : Yii::$app->user->identity->getPublicIdentity(),
            'visible'=>!Yii::$app->user->isGuest,
            'items'=>[
                [
                    'label' => '<i class="material-icons">account_circle</i>Мои данные',
                    'url' => ['/user/default/index']
                ],
                [
                    'label' => '<i class="material-icons">assignment</i>Заказы',
                    'url' => ['/user/order/index']
                ],
                [
                    'label' => '<i class="material-icons">favorite</i>Отложенные товары',
                    'url' => ['/user/default/favorites']
                ],
                [
                    'label' => (Yii::$app->user->can(User::ROLE_SEO)) ? Yii::t('frontend', 'Cabinet SEO') : Yii::t('frontend', 'Backend'),
                    'url' => Yii::getAlias('@backendUrl'),
                    'visible'=> Yii::$app->user->can('manager') || Yii::$app->user->can('accauntant')
                ],
                [
                    'label' => Yii::t('frontend', 'Cabinet Courier'),
                    'url' => ['/user/courier/index'],
                    'visible'=>Yii::$app->user->can('courier')
                ],
                [
                    'label' => '<i class="material-icons">power_settings_new</i>Выход',
                    'url' => ['/user/sign-in/logout'],
                    'linkOptions' => ['data-method' => 'post']
                ]
            ]
        ];
        
        /*$menuItemsArray[] = [
            'label' => PriceType::getPriceType(Yii::$app->priceType),
            'items' => [
                [
                    'label' => Yii::t('common', 'Retail prices'),
                    'url' => ['/price/retail'],
                    'active' => Yii::$app->priceType == PriceType::RETAIL,
                ],
                [
                    'label' => Yii::t('common', 'Wholesale prices (from 7 units)'),
                    'url' => ['/price/wholesale'],
                    'active' => Yii::$app->priceType == PriceType::WHOLESALE,
                ],
            ],
        ];*/
        
        $currencySymbol = Yii::$app->currencySymbol;
        $currencyCode = Yii::$app->currencyCode;
        
        $menuItemsArray[] = [
            'label' => $currencySymbol,
            'items' => [
                [
                    'label' => sprintf('BYN %s', Yii::t('frontend', 'Belarusian rouble')),
                    'url' => ['/currency/BYN'],
                    'active' => 'BYN' === $currencyCode,
                ],
                [
                    'label' => sprintf('₽ %s', Yii::t('frontend', 'Russian rouble')),
                    'url' => ['/currency/RUB'],
                    'active' => 'RUB' === $currencyCode,
                ],
                [
                    'label' => sprintf('$ %s', Yii::t('frontend', 'US Dollar')),
                    'url' => ['/currency/USD'],
                    'active' => 'USD' === $currencyCode,
                ],
                [
                    'label' => sprintf('€ %s', Yii::t('frontend', 'Euro')),
                    'url' => ['/currency/EUR'],
                    'active' => 'EUR' === $currencyCode,
                ],
                [
                    'label' => sprintf('KZT %s', Yii::t('frontend', 'Kazakhstani tenge')),
                    'url' => ['/currency/KZT'],
                    'active' => 'KZT' === $currencyCode,
                ],
                [
                    'label' => sprintf('₴ %s', Yii::t('frontend', 'Ukrainian hryvnia')),
                    'url' => ['/currency/UAH'],
                    'active' => 'UAH' === $currencyCode,
                ],
            ],
        ];
        $menuItemsArray[] = [
            'label' => $shoppingCartButton,
            'url' => [$shoppingCartUrl],
            'linkOptions' => ['style' => 'background:none;'],
            'options' => ['class' => 'shoppingCartButtonInDropDownList'],
        ];
    ?>
    <?php try {
        echo Nav::widget([
            'options' => ['class' => 'navbar-nav navbar-right'],
            'encodeLabels' => false,
            'items' => $menuItemsArray,
        ]);
    } catch (Exception $e) {
    } ?>
    <?php NavBar::end(); ?>

    <?php NavBar::begin([
        // 'brandLabel' => Yii::$app->name,
        // 'brandUrl' => Yii::$app->homeUrl,
        'options' => [
            'class' => 'hidden-xs navbar-default navbar-static-top subnavbar' . $isPhone,
        ],
        'innerContainerOptions' => ['class' => $containerCssClassName],
    ]); ?>

    <?php try {
        echo Nav::widget([
            'options' => ['class' => 'navbar-nav subnavbar-nav'],
            'items' => $items
        ]);
    } catch (Exception $e) {
    } ?>
    <?php NavBar::end(); ?>

    <?php echo $content ?>

    <div id="social-icons" style="position: fixed; right: 50px; bottom: 40px; display: flex; flex-direction: column; align-items: center;">
        <div id="cont" style="height:500px; width:50px; position:relative;">
            <div id="divId" style="display: none; position:absolute; bottom:0; left:0;">
                <a href="viber://chat?number=+375336001125" target="_blank"><div><img style="width: 48px; height: 48px;" src="/img/social-icon-circle/viber.svg"></div></a>
                <a href="whatsapp://send?phone=375336001125" target="_blank"><div><img  style="width: 48px; height: 48px;" src="/img/social-icon-circle/whatsapp.svg"></div></a>
                <a href="https://vk.com/im?sel=-153727951" target="_blank"><div><img style="width: 48px; height: 48px;" src="/img/social-icon-circle/vk.svg"></div></a>
                <a href="https://www.messenger.com/t/modnayamoda.by" target="_blank"><div><img style="width: 48px; height: 48px;" src="/img/social-icon-circle/facebook-messenger.svg"></div></a>
                <a href="skype:live:evgenija.savchuk?chat" target="_blank"><div><img style="width: 48px; height: 48px;"  src="/img/social-icon-circle/skype.svg"></div></a>
                <a href="https://ok.ru/messages/group/54726110019686" target="_blank"><div><img style="width: 48px; height: 48px;"  src="/img/social-icon-circle/odnoklassniki.svg"></div></a>
                <a href="https://t.me/modnayamodaby" target="_blank"><div><img style="width: 48px; height: 48px;"  src="/img/social-icon-circle/telegram.svg"></div></a>
            </div>
        </div>
        <a href="#" onclick="anichange('#divId'); return false"><img style="width: 53px; height: 53px;" src="/img/social-icon-circle/social-chat.svg"></a>
    </div>

</div>
<section style="background-color: #fff; padding-top: 135px; padding-bottom: 150px;">
    <div class="container">
        <div style="text-align: center">
            <div style="margin-bottom: 74px; font-size: 24px">Вы хотите подписаться на наши новости и уведомления об акциях и скидках?</div>
            <script src="//static-login.sendpulse.com/apps/fc3/build/loader.js" sp-form-id="4dfacf00ed14732b65fd9c3a2bfaefa8b1992cb3245d93c7950397b5878a3314"></script>
            <?php // старая форма
                /*$mailingListForm = new \frontend\forms\MailingListForm();
                $form = \yii\bootstrap\ActiveForm::begin([
                    'id' => 'mailingListForm',
                    'action' => '/site/mailing-list',
                    'options' => [
                        'style' => 'display:inline-flex',
                    ],
                ]);

                echo $form->field($mailingListForm, 'email')->textInput(['placeholder' => "Введите ваш e-mail", 'style' => 'border-radius: 6px'])->label(false);
                echo Html::submitButton('Хочу!', ['class' => 'btn btn-primary', 'style' => 'color: #fff; background-color: rgb(158, 39, 133); border: none; height:100%; margin-left:5px; margin-top:1px;']);
                \yii\bootstrap\ActiveForm::end();*/
            ?>
        </div>
    </div>
</section>

<!-- Modal -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <div style="width: 90%; margin: 10px auto 0px auto;">
                <input class="form-control" id="city" name="city" type="text" placeholder="Укажите другой регион" style="border: 1px solid #ccc;"/>

                <div class="modal-footer" style="display: flex; flex-direction: column; align-items: center;">
                    <button type="button" class="btn btn-warning continue-with-new-region-btn" data-city-name="" data-city-postal-code="" data-country-name="" data-region-name="">Продолжить с новым регионом</button>
                    <a href="#" class="region-auto-definition" style="color:#2f6f9f; margin: 20px 0;">Определять автоматически</a>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <p><?php echo '2017—' . date('Y') ?> &copy; Modnayamoda.by<br>Служба поддержки: пн—пт, 8:00—18:00 МСК</p>
                <p style="font-size: 11px">
                    ИП Кулич Екатерина Евгеньевна, УНП 291499058<br>
                    <?php // Юридический адрес: 224000 Брестская область, г.Брест в/ч 92616,<br /> ?>
                    Адрес: 224020, Беларусь, Брест, ул. Янки Купалы, д. 100/1, оф. 9.<br />
                    Свидетельство о госрегистрации № 0651762 от 15.06.2017 г., выданно Администрацией Московского района г. Бреста.<br />
                    Зарегистрирован в Торговом реестре РБ 20.07.2017 г. № 387688
                </p>
            </div>
            <div class="col-md-2">
                <a href="mailto:info@modnayamoda.by">info@modnayamoda.by</a>
                <p><?php echo ('RU' === Yii::$app->isoCode) ? '8 (495) 369-28-85' : '+375 (33) 600-11-25'; ?></p>
            </div>
            <?php $pages = \common\models\Page::findAll(['status' => STATUS_ACTIVE]) ?>
            <div class="col-md-2">
                <ul>
                    <li><?php echo Html::a($pages[0]->title, '/page/' . $pages[0]->slug) ?></li>
                    <li><?php echo Html::a($pages[1]->title, '/page/' . $pages[1]->slug) ?></li>
                    <li><?php echo Html::a($pages[2]->title, '/page/' . $pages[2]->slug) ?></li>
                    <li><?php echo Html::a($pages[3]->title, '/page/' . $pages[3]->slug) ?></li>
                    <li><?php echo Html::a($pages[7]->title, '/page/' . $pages[7]->slug) ?></li>
                    <li><?php echo Html::a('Отзывы сайта', '/otzyvy-sayta') ?></li>
                    <li><?= Html::a('Обратная связь', ['site/contact']) ?></li>
                </ul>
            </div>
            <div class="col-md-2">
                <ul>
                    <li><?php echo Html::a($pages[4]->title, '/page/' . $pages[4]->slug) ?></li>
                    <li><?php echo Html::a($pages[8]->title, '/page/' . $pages[8]->slug) ?></li>
                    <li><?php echo Html::a($pages[5]->title, '/page/' . $pages[5]->slug) ?></li>
                    <li><?php echo Html::a($pages[6]->title, '/page/' . $pages[6]->slug) ?></li>
                    <li><?php echo isset($pages[16]) ? Html::a($pages[16]->title, '/page/' . $pages[16]->slug) : '' ?></li>
                </ul>
            </div>
            <div class="col-md-2">
                <p>Следуйте за нами</p>
                <div style="display: flex; justify-content: center; ">
                    <a href="https://www.instagram.com/modnayamoda.by" target="_blank"><span><img class="social-media-icon"  src="/img/social-icon/instagram-icon.svg"></span></a>
                    <a href="https://ok.ru/group/54726110019686" target="_blank"><span><img class="social-media-icon"  src="/img/social-icon/odnoklassniki.svg"></span></a>
                    <a href="https://www.facebook.com/modnayamoda.by" target="_blank"><span><img class="social-media-icon"  src="/img/social-icon/facebook.svg"></span></a>
                    <a href="https://vk.com/modnayamoda_by" target="_blank"><span><img class="social-media-icon" style="border-radius: 5px" src="/img/social-icon/vk.svg"></span></a>
                </div>
            </div>
            <div class="col-md-2">
                <p style="font-size: 11px">
                    <?php
                    $statusBtn = filter_input(INPUT_COOKIE, 'statusBtn');
                        if ($statusBtn == 'fullVersion') {
                             echo '<a class="mobile-version">Мобильная версия</a>';
                        } else {
                            if (\Yii::$app->mobileDetect->isMobile() && !\Yii::$app->mobileDetect->isTablet()) {
                                echo '<a class="full-version">Полная версия</a>';
                            }
                        }
                    ?>
                </p>
            </div>
        </div>
        <!--<div class="row">
            <div class="col-md-12">
                <img src="/img/all_payment_logo_transparent.png" height="30px;">
                <img src="/img/logo-raschet.jpg" style="height: 30px">
                <noindex>
                    <a href="https://www.artpay.by/" rel="nofollow">
                        <img src="/img/artpay_transparent.png" height="20px;">
                    </a>
                </noindex>

                Платежи принимаются через систему ArtPay
            </div>
        </div>-->
</footer>

    <hr style="margin: 0 auto 25px;">

    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <ul class="list-unstyled list-inline" style="margin-bottom: 25px;">
                    <li><img src="/img/belkart-28x30.png" height="30"></li>
                    <li><img src="/img/mastercard-39x30.png" height="30"></li>
                    <li><img src="/img/visa-66x30.png" height="30"></li>
                    <li><img src="/img/sec_ver-44x30.png" height="30"></li>
                    <li><img src="/img/logo-raschet-46x31.jpg" height="30"></li>
                    <li><img src="/img/artpay_transparent-109x30.png" height="22"></li>
                    <?php if ('BY' ===  Yii::$app->isoCode) { ?>
                        <li>
                            <!--noindex-->
                            <a href="https://bepaid.by" target="_blank" rel="nofollow">
                                <img src="/img/bepaid-75x20.png" alt="bePaid" height="20">
                            </a>
                            <!--/noindex-->
                        </li>
                        <li><img src="/img/cashalot-47x30.jpg" height="30"></li>
                        <li><img src="/img/fun-47x30.png" height="30"></li>
                        <li><img src="/img/magnit-49x30.png" height="30"></li>
                        <li><img src="/img/pokupok-47x30.png" height="30"></li>
                        <li><img src="/img/mmbank-48x30.jpg" height="30" alt="Москва Минск Банк"></li>
                        <li><img src="/img/cards_master_halva_chip.png" height="30"></li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </div>

<?php $this->endContent() ?>