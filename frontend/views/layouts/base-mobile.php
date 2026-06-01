<?php

use common\assets\MaterialIcons;
use common\models\Page;
use frontend\assets\HcOffCanvasNavAsset;
use yii\bootstrap\Nav;
use common\widgets\ExtNavBar as NavBar;
use yii\helpers\Html;
use yii\helpers\Url;
use common\enums\PriceType;
use common\models\User;
frontend\assets\UriJsAsset::register($this);
\frontend\assets\LazyLoadAsset::register($this);

/* @var $this \yii\web\View */
/* @var $content string */

HcOffCanvasNavAsset::register($this);
MaterialIcons::register($this);
$this->beginContent('@frontend/views/layouts/_clear.php');

$this->registerJs("
  jQuery(document).ready(function($) {
    $('#main-nav').hcOffcanvasNav({
      maxWidth: 980,
      labelClose: \"Закрыть\",
      labelBack: \"Назад\"
    });
    
    /* 
    для logout удаляем все события onclick с родительских элементов (накладываются плагином гамбургера),
    т.к в них есть stopPropagation(), который не даёт выполнить верхний onclick,
    наложенный yii.js (для отправки post запросом)
    */
      
    $('[name=\"logout\"]').on('click', function () { 
        $('nav').off('click');
        $('div').off('click'); 
    });
   
  });
");

// @param bool $setCanonical true, try to create a canonical url and og url, action needs to have params
// @param bool $checkDb try to get from DB params, true: try to get info from DB if it doesn't find save a new field
// associated to current host + '/' + path, false: it just set the params give in the call. The db params has priority
// over the call function params. It does a merge
$setCanonical = false;
$checkDb = true;
Yii::$app->seotools->setMeta([/*'title' => \Yii::t('title','A good title for this page')*/], $setCanonical, $checkDb);

// Родительские категории для сабнавбара
$categories = Yii::$app->db->cache(function ($db) {
    return \common\models\Category::find()->select(['name', 'slug'])->parent()->active()->asArray()->all();
});
$items = [];
foreach ($categories as $category) {
    $items[] = ['label' => Yii::t('frontend', $category['name']), 'url' => '../'.$category['slug']];
}

// На мобильниках скрываем блок с категориями в голове
$isPhone = ' navbar-phone';

$shoppingCartUrl = '/cart/index';

$shoppingCartButton = '<div class="shopping-cart-widget">'
    . '<div class="cart-widget" data-cart-widget-url="' . Url::toRoute(['/cart/cart-widget']) . '">'
    . $this->render('@frontend/views/cart/cart-widget')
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
?>
    <div class="wrap">
        <?php
        $navItems = [];

        //$menuItemsArray[] = ['label' => Yii::t('frontend', 'Signup'), 'url' => ['/user/sign-in/signup'], 'visible'=>Yii::$app->user->isGuest];
        $navItems[] = [
            'label' => Yii::t('frontend', 'Login'),
            'url' => ['/user/sign-in/login'],
            'visible' => Yii::$app->user->isGuest];
        $navItems[] = [
            'label' => Yii::$app->user->isGuest ? '' : Yii::$app->user->identity->getPublicIdentity(),
            'visible' => !Yii::$app->user->isGuest,
            'items'=>[
                [
                    'label' => Yii::t('frontend', 'Settings'),
                    'url' => ['/user/default/index']
                ],
                [
                    'label' => Yii::t('frontend', 'Orders'),
                    'url' => ['/user/order/index']
                ],
                [
                    'label' => Yii::t('frontend', 'Favorites'),
                    'url' => ['/user/default/favorites']
                ],
                [
                    'label' => (Yii::$app->user->can(User::ROLE_SEO)) ? Yii::t('frontend', 'Cabinet SEO') : Yii::t('frontend', 'Backend'),
                    'url' => [Yii::getAlias('@backendUrl')],
                    'visible'=> [Yii::$app->user->can('manager'), Yii::$app->user->can('accauntant')]
                ],
                [
                    'label' => Yii::t('frontend', 'Cabinet Courier'),
                    'url' => ['/user/courier/index'],
                    'visible'=>Yii::$app->user->can('courier')
                ],
                [
                    'label' => Yii::t('frontend', 'Logout'),
                    'url' => ['/user/sign-in/logout'],
                    'linkOptions' => ['data-method' => 'post', 'name' => 'logout']
                ]
            ]
        ];

        $currencySymbol = Yii::$app->currencySymbol;
        $currencyCode = Yii::$app->currencyCode;

        $navItems[] = [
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

        $navBrandLetters = [];
        foreach (range('a','z') as $letter) {
            $navBrandLetters [] = [
                'label' => $letter,
                'url' => [Url::toRoute(['brand-page/index', 'BrandPageSearch[letter]' => $letter])],
            ];
        }
        $navBrandLetters [] = [
            'label' => 'а-я',
            'url' => [Url::toRoute(['brand-page/index', 'BrandPageSearch[letter]' => 'а-я'])],
        ];

        $navBrandLetters [] = [
            'label' => '0-9',
            'url' => [Url::toRoute(['brand-page/index', 'BrandPageSearch[letter]' => '0-9'])],
        ];

        $navItems[] = [
            'label' => 'Бренды',
            'items' => [
                [
                    'label' => 'Бренды на букву',
                    'items' => $navBrandLetters,
                ],
            ],
        ];
        ?>

        <header>
            <div style="width: 100%; display: flex; align-items: center; justify-content: space-between;" class="navbar navbar-inverse navbar-header">
                <nav id="main-nav">
                    <?php
                    function navRecursive($navItems) {
                        echo '<ul>';
                        foreach ($navItems as $navItem) {
                            $linkOptions = \yii\helpers\ArrayHelper::getValue($navItem, 'linkOptions', []);
                            isset($navItem['active']) && $navItem['active'] ? (isset($linkOptions['style']) ? $linkOptions['style'] .= 'color: rgb(255, 72, 165);' : $linkOptions['style'] = 'color: rgb(255, 72, 165);') : '';
                            if ((isset($navItem['visible']) && $navItem['visible']) || !isset($navItem['visible'])) {
                                echo "<li>" . Html::a($navItem['label'], isset($navItem['url']) ? $navItem['url'][0] : null, $linkOptions);
                                if (isset($navItem['items'])) {
                                    navRecursive($navItem['items']);
                                }
                                echo "</li>";
                            }
                        }
                        echo "</ul>";
                    }
                    navRecursive($navItems);
                    ?>
                </nav>
                <div>
                    <?php //echo \yii\helpers\Html::a(Yii::$app->name, '/', ['class' => 'navbar-brand']);
                    $this->registerCss('
                    @import url(//db.onlinewebfonts.com/c/93bdb84ac8bfbd16846e45eb74d38626?family=MBPictureHouseOneW01-Bold);
                    @font-face {font-family: "MBPictureHouseOneW01-Bold"; src: url("//db.onlinewebfonts.com/t/93bdb84ac8bfbd16846e45eb74d38626.eot"); src: url("//db.onlinewebfonts.com/t/93bdb84ac8bfbd16846e45eb74d38626.eot?#iefix") format("embedded-opentype"), url("//db.onlinewebfonts.com/t/93bdb84ac8bfbd16846e45eb74d38626.woff2") format("woff2"), url("//db.onlinewebfonts.com/t/93bdb84ac8bfbd16846e45eb74d38626.woff") format("woff"), url("//db.onlinewebfonts.com/t/93bdb84ac8bfbd16846e45eb74d38626.ttf") format("truetype"), url("//db.onlinewebfonts.com/t/93bdb84ac8bfbd16846e45eb74d38626.svg#MBPictureHouseOneW01-Bold") format("svg"); }
                    .navbar-brand{
                       line-height: 37.5px;
                       font-family: "MBPictureHouseOneW01-Bold";
                    }');
                    $parseUrlData = explode(".", parse_url(Url::base(true), PHP_URL_HOST));
                    $topLevelDomain = end($parseUrlData); // by/ru/com
                    echo Html::a($topLevelDomain == 'by' ? '<img alt="Brand" src="/img/MODNAYMODA.BY-white-transparent-269x20.png">' : 'modnaya-moda.' . $topLevelDomain, '/', ['class' => 'navbar-brand']); ?>
                </div>

                <div class="shoppingCartButtonOutDropDownList" style="display: flex">
                    <a href="<?= $shoppingCartUrl ?>"><?= $shoppingCartButton ?></a>
                    <a href="/user/sign-in/login">
                        <i class="material-icons" style="color: #fff">person</i>
                    </a>
                </div>
            </div>
        </header>

    <?php echo $content ?>
</div>
    <section style="background-color: #fff; padding-top: 135px; padding-bottom: 150px;">
        <div class="container">
            <div style="text-align: center">
                <div style="margin-bottom: 16px; font-size: 20px">Вы хотите подписаться на наши новости и уведомления об акциях и скидках?</div>
                <script src="//static-login.sendpulse.com/apps/fc3/build/loader.js" sp-form-id="4dfacf00ed14732b65fd9c3a2bfaefa8b1992cb3245d93c7950397b5878a3314"></script>
                <!--<form action="#" class="form-inline" style="align-content: center">
                    <div class="form-group">
                        <input type="email" placeholder="Введите ваш e-mail" class="form-control" style="border-radius: 6px">
                    </div>
                    <button class="btn btn-primary" style="color: #fff; background-color: rgb(158, 39, 133); border: none; width: 100%;">Хочу!</button>
                </form>-->
            </div>
        </div>
    </section>
    <style>
        .social-networks {
            margin: auto auto 40px;
            -webkit-transform: translateY(8px);
            transform: translateY(8px);
            border-radius: 2px;
            -webkit-box-shadow: 0 1px 1.5px 0 rgba(0,0,0,.16);
            box-shadow: 0 1px 1.5px 0 rgba(0,0,0,.16);
            background: #fff;
            overflow: hidden;
            table-layout: fixed;
            border-collapse: collapse;
            padding: 16px;
        }
        .social-networks .header {
            text-align: center;
            font-weight: 500;
            margin-bottom: 5px;
            font-size: 16px;
            line-height: 24px;
        }
    </style>
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-xs-12">
                    <div class="social-networks">
                        <div class="header">Связаться с нами</div>
                        <div style="display: flex; justify-content: center; margin-bottom: 10px;">
                            <a href="https://ok.ru/messages/group/54726110019686"><span><img class="social-media-icon lazy"  data-src="/img/social-icon/odnoklassniki.svg"></span></a>
                            <a href="https://t.me/modnayamodaby"><span><img class="social-media-icon lazy"  data-src="/img/social-icon/telegram.svg"></span></a>
                            <a href="https://vk.com/im?sel=-153727951"><span><img class="social-media-icon lazy" style="border-radius: 5px" data-src="/img/social-icon/vk.svg"></span></a>
                            <a href="https://www.messenger.com/t/modnayamoda.by"><span><img class="social-media-icon lazy"  data-src="/img//social-icon/facebook-messenger.svg"></span></a>
                            <a href="viber://chat?number=+375336001125"><span><img class="social-media-icon lazy" data-src="/img/social-icon/viber.svg"></span></a>
                            <a href="whatsapp://send?phone=375336001125"><span><img  class="social-media-icon lazy" data-src="/img/social-icon/whatsapp.svg"></span></a>
                            <a href="skype:live:evgenija.savchuk?chat"><span><img class="social-media-icon lazy"  data-src="/img/social-icon/skype.svg"></span></a>
                        </div>
                        <div class="header">Мы в соцсетях</div>
                        <div style="display: flex; justify-content: center; ">
                            <a href="https://www.instagram.com/modnayamoda.by"><span><img class="social-media-icon lazy"  data-src="/img/social-icon/instagram-icon.svg"></span></a>
                            <a href="https://ok.ru/group/54726110019686"><span><img class="social-media-icon lazy"  data-src="/img/social-icon/odnoklassniki.svg"></span></a>
                            <a href="https://www.facebook.com/modnayamoda.by"><span><img class="social-media-icon lazy"  data-src="/img/social-icon/facebook.svg"></span></a>
                            <a href="https://vk.com/modnayamoda_by"><span><img class="social-media-icon lazy" style="border-radius: 5px" data-src="/img/social-icon/vk.svg"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-5">
                    <p><?php echo '2017—' . date('Y') ?> &copy; Modnayamoda.by<br>Служба поддержки: пн—пт, 8:00—18:00 МСК</p>
                    <p style="font-size: 11px">
                        ИП Кулич Екатерина Евгеньевна, УНП 291499058<br>
                        <?php // Юридический адрес: 224000 Брестская область, г.Брест в/ч 92616,<br /> ?>
                        Адрес: 224020, Беларусь, Брест, ул. Янки Купалы, д. 100/1, оф. 9.<br />
                        Свидетельство о госрегистрации № 0651762 от 15.06.2017 г., выданно Администрацией Московского района г. Бреста.<br />
                        Зарегистрирован в Торговом реестре РБ 20.07.2017 г. № 387688
                    </p>
                </div>
                <div class="col-md-3">
                    <a href="mailto:info@modnayamoda.by">info@modnayamoda.by</a>
                    <p><?php echo ('RU' === Yii::$app->isoCode) ? '8 (495) 369-28-85' : '+375 (33) 600-11-25'; ?></p>
                </div>
                <?php $pages = Page::findAll(['status' => STATUS_ACTIVE]) ?>
                <div class="col-md-2">
                    <ul>
                        <li><?php echo Html::a($pages[0]->title, '/page/' . $pages[0]->slug) ?></li>
                        <li><?php echo Html::a($pages[1]->title, '/page/' . $pages[1]->slug) ?></li>
                        <li><?php echo Html::a($pages[2]->title, '/page/' . $pages[2]->slug) ?></li>
                        <li><?php echo Html::a($pages[3]->title, '/page/' . $pages[3]->slug) ?></li>
                        <li><?= Html::a('Обратная связь', ['site/contact']) ?></li>
                    </ul>
                </div>
                <div class="col-md-2">
                    <ul>
                        <li><?php echo Html::a($pages[4]->title, '/page/' . $pages[4]->slug) ?></li>
                        <li><?php echo Html::a($pages[8]->title, '/page/' . $pages[8]->slug) ?></li>
                        <li><?php echo Html::a($pages[5]->title, '/page/' . $pages[5]->slug) ?></li>
                        <li><?php echo Html::a($pages[6]->title, '/page/' . $pages[6]->slug) ?></li>
                    </ul>
                </div>
                <div class="col-md-3">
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
        </div>
    </footer>

    <hr style="margin: 0 auto 25px;">

    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center payment-systems-logos">
                <ul class="list-unstyled list-inline">
                    <li><img class="lazy" data-src="/img/belkart-23x24.png" height="24"></li>
                    <li><img class="lazy" data-src="/img/mastercard-31x24.png" height="24"></li>
                    <li><img class="lazy" data-src="/img/visa-53x24.png" height="24"></li>
                    <li><img class="lazy" data-src="/img/sec_ver-35x24.png" height="24"></li>
                    <li><img class="lazy" data-src="/img/logo-raschet-37x25.jpg" height="24"></li>
                    <li><img class="lazy" data-src="/img/artpaclass="lazy" y_transparent-59x16.png" height="16"></li>
                    <li><img class="lazy" data-src="/img/cashalot-38x24.jpg" height="24" alt="Кашалот"></li>
                    <li><img class="lazy" data-src="/img/fun-38x24.png" height="24"></li>
                    <li><img class="lazy" data-src="/img/magnit-39x24.png" height="24" alt="Магнит"></li>
                    <li><img class="lazy" data-src="/img/pokupok-38x24.png" height="24" alt="Карта покупок"></li>
                    <li><img class="lazy" data-src="/img/mmbank-38x24.jpg" height="24" alt="Москва Минск Банк"></li>
                    <li><img class="lazy" data-src="/img/cards_master_halva_chip.png" height="24"></li>
                </ul>
            </div>
        </div>
    </div>

<?php $this->endContent() ?>