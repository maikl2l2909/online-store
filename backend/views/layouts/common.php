<?php
/**
 * @var $this yii\web\View
 */
use backend\assets\BackendAsset;
use backend\models\SystemLog;
use backend\widgets\Menu;
use common\models\TimelineEvent;
use yii\bootstrap\Alert;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\log\Logger;
use yii\widgets\Breadcrumbs;

$bundle = BackendAsset::register($this);
?>
<?php $this->beginContent('@backend/views/layouts/base.php'); ?>
<div class="wrapper">
    <!-- header logo: style can be found in header.less -->
    <header class="main-header">
        <a href="<?php echo Yii::$app->urlManagerFrontend->createAbsoluteUrl('/') ?>" class="logo">
            <!-- Add the class icon to your logo image or logo icon to add the margining -->
            <?php echo Yii::$app->name ?>
        </a>
        <!-- Header Navbar: style can be found in header.less -->
        <nav class="navbar navbar-static-top" role="navigation">
            <!-- Sidebar toggle button-->
            <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
                <span class="sr-only"><?php echo Yii::t('backend', 'Toggle navigation') ?></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </a>
            <div class="navbar-custom-menu">
                <ul class="nav navbar-nav">
                    <li id="timeline-notifications" class="notifications-menu">
                        <a href="<?php echo Url::to(['/timeline-event/index']) ?>">
                            <i class="fas fa-bell"></i>
                            <span class="label label-success">
                                    <?php echo TimelineEvent::find()->today()->count() ?>
                                </span>
                        </a>
                    </li>
                    <!-- Notifications: style can be found in dropdown.less -->
                    <?php /*
                    <li id="log-dropdown" class="dropdown notifications-menu">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            <i class="fas fa-warning"></i>
                            <span class="label label-danger">
                                <?php echo SystemLog::find()->count() ?>
                            </span>
                        </a>
                        <ul class="dropdown-menu">
                            <li class="header"><?php echo Yii::t('backend', 'You have {num} log items', ['num' => SystemLog::find()->count()]) ?></li>
                            <li>
                                <!-- inner menu: contains the actual data -->
                                <ul class="menu">
                                    <?php foreach (SystemLog::find()->orderBy(['log_time' => SORT_DESC])->limit(5)->all() as $logEntry): ?>
                                        <li>
                                            <a href="<?php echo Yii::$app->urlManager->createUrl(['/log/view', 'id' => $logEntry->id]) ?>">
                                                <i class="fas fa-warning <?php echo $logEntry->level === Logger::LEVEL_ERROR ? 'text-red' : 'text-yellow' ?>"></i>
                                                <?php echo $logEntry->category ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </li>
                            <li class="footer">
                                <?php echo Html::a(Yii::t('backend', 'View all'), ['/log/index']) ?>
                            </li>
                        </ul>
                    </li>
                    */ ?>
                    <!-- User Account: style can be found in dropdown.less -->
                    <li class="dropdown user user-menu">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            <img src="<?php echo Yii::$app->user->identity->userProfile->getAvatar($this->assetManager->getAssetUrl($bundle, 'img/anonymous.jpg')) ?>"
                                 class="user-image">
                            <span><span class="hidden-xs"><?php echo Yii::$app->user->identity->username ?> </span><i class="caret"></i></span>
                        </a>
                        <ul class="dropdown-menu">
                            <!-- User image -->
                            <li class="user-header light-blue">
                                <img src="<?php echo Yii::$app->user->identity->userProfile->getAvatar($this->assetManager->getAssetUrl($bundle, 'img/anonymous.jpg')) ?>"
                                     class="img-circle" alt="User Image"/>
                                <p>
                                    <?php echo Yii::$app->user->identity->username ?>
                                    <small>
                                        <?php echo Yii::t('backend', 'Member since {0, date, short}', Yii::$app->user->identity->created_at) ?>
                                    </small>
                            </li>
                            <!-- Menu Footer-->
                            <li class="user-footer">
                                <div class="pull-left">
                                    <?php echo Html::a(Yii::t('backend', 'Profile'), ['/sign-in/profile'], ['class' => 'btn btn-default btn-flat']) ?>
                                </div>
                                <div class="pull-left">
                                    <?php echo Html::a(Yii::t('backend', 'Account'), ['/sign-in/account'], ['class' => 'btn btn-default btn-flat']) ?>
                                </div>
                                <div class="pull-right">
                                    <?php echo Html::a(Yii::t('backend', 'Logout'), ['/sign-in/logout'], ['class' => 'btn btn-default btn-flat', 'data-method' => 'post']) ?>
                                </div>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <?php echo Html::a('<i class="fas fa-cogs"></i>', ['/site/settings']) ?>
                    </li>
                </ul>
            </div>
        </nav>
    </header>
    <!-- Left side column. contains the logo and sidebar -->
    <aside class="main-sidebar">
        <!-- sidebar: style can be found in sidebar.less -->
        <section class="sidebar">
            <!-- Sidebar user panel -->
            <div class="user-panel">
                <div class="pull-left image">
                    <img src="<?php echo Yii::$app->user->identity->userProfile->getAvatar($this->assetManager->getAssetUrl($bundle, 'img/anonymous.jpg')) ?>"
                         class="img-circle"/>
                </div>
                <div class="pull-left info">
                    <p><?php echo Yii::t('backend', 'Hello, {username}', ['username' => Yii::$app->user->identity->getPublicIdentity()]) ?></p>
                    <a href="<?php echo Url::to(['/sign-in/profile']) ?>">
                        <i class="fas fa-circle text-success"></i>
                        <?php echo Yii::$app->formatter->asDatetime(time()) ?>
                    </a>
                </div>
            </div>
            <!-- sidebar menu: : style can be found in sidebar.less -->
            <?php echo Menu::widget([
                'options' => ['class' => 'sidebar-menu', 'data-widget' => "tree"],
                'linkTemplate' => '<a href="{url}">{icon}<span>{label}</span>{right-icon}{badge}</a>',
                'submenuTemplate' => "\n<ul class=\"treeview-menu\">\n{items}\n</ul>\n",
                'activateParents' => true,
                'items' => [
                    [
                        'label' => Yii::t('backend', 'Main'),
                        'options' => ['class' => 'header'],
                        'visible' => Yii::$app->user->can('manager')
                    ],
                    [
                        'label' => Yii::t('backend', 'Timeline'),
                        'icon' => '<i class="fas fa-chart-bar"></i>',
                        'url' => ['/timeline-event/index'],
                        'badge' => TimelineEvent::find()->today()->count(),
                        'badgeBgClass' => 'label-success',
                        'visible' => Yii::$app->user->can('manager')
                    ],
                    [
                        'label' => 'Сергею',
                        'url' => '#',
                        'icon' => '<i class="fa fa-table"></i>',
                        'options' => ['class' => 'treeview'],
                        'visible' => Yii::$app->user->can('administrator'),
                        'items' => [
                            [
                                'label' => 'Отчёт по заказам',
                                'url' => ['statistic-report/all'],
                                'icon' => '<i class="fas fa-angle-double-right"></i>',
                            ],
                            [
                                'label' => 'Отчёт по отправленным заказам',
                                'url' => ['statistic-report/sent'],
                                'icon' => '<i class="fas fa-angle-double-right"></i>',
                            ],
                        ],
                    ],
                    [
                        'label' => 'Воронка',
                        'icon' => '<i class="fas fa-filter"></i>',
                        'url' => ['/funnel/index'],
                        'visible' => Yii::$app->user->can('administrator') || Yii::$app->user->can('topManager') || Yii::$app->user->can('manager'),
                    ],
                    [
                        'label' => Yii::t('backend', 'Shipments'),
                        'url' => '#',
                        'icon' => '<i class="fas fa-edit"></i>',
                        'options' => ['class' => 'treeview'],
                        'items' => [
                            [
                                'label' => 'Список отправок',
                                'url' => ['/shipment/index'],
                                'icon' => '<i class="fas fa-angle-double-right"></i>',
                            ],
                            [
                                'label' => 'Список перевозчиков',
                                'url' => ['/transporter/index'],
                                'icon' => '<i class="fas fa-angle-double-right"></i>',
                            ],
                            [
                                'label' => 'Отчёт отправок',
                                'url' => ['/shipment-report/index'],
                                'icon' => '<i class="fas fa-angle-double-right"></i>',
                            ],
                        ],
                        'visible' => Yii::$app->user->can('administrator')
                    ],
                    [
                        'label' => 'Каталог',
                        'url' => '#',
                        'icon' => '<i class="fas fa-tags"></i>',
                        'options' => ['class' => 'treeview'],
                        'items' => [
                            [
                                'label' => 'Модели произвоителей',
                                'url' => ['/sku/index'],
                                'icon' => '<i class="fas fa-angle-double-right"></i>',
                                'visible' => Yii::$app->user->can('manager') || Yii::$app->user->can('contentManager'),
                            ],
                            [
                                'label' => 'Категории',
                                'url' => ['/category/index'],
                                'icon' => '<i class="fas fa-angle-double-right"></i>',
                                'visible' => Yii::$app->user->can('manager') || Yii::$app->user->can('contentManager')
                            ],
                            [
                                'label' => Yii::t('backend', 'Product Types'),
                                'url' => ['/product-type/index'],
                                'icon' => '<i class="fas fa-angle-double-right"></i>',
                                'visible' => Yii::$app->user->can('manager') || Yii::$app->user->can('contentManager')
                            ],
                            [
                                'label' => Yii::t('backend', 'Products'),
                                /*'label' => 'Товары / Модели',*/
                                'url' => ['/product/index'],
                                'icon' => '<i class="fas fa-angle-double-right"></i>',
                                'visible' => Yii::$app->user->can('manager') || Yii::$app->user->can('contentManager')
                            ],
                            [
                                'label' => Yii::t('backend', 'Colors'),
                                'url' => ['/color/index'],
                                'icon' => '<i class="fas fa-angle-double-right"></i>',
                                'visible' => Yii::$app->user->can('manager') || Yii::$app->user->can('contentManager')
                            ],
                            [
                                'label' => Yii::t('backend', 'Sizes'),
                                'url' => ['/size/index'],
                                'icon' => '<i class="fas fa-angle-double-right"></i>',
                                'visible' => Yii::$app->user->can('manager') || Yii::$app->user->can('contentManager')
                            ],
                            [
                                'label' => Yii::t('backend', 'Brands'),
                                'url' => ['/brand/index'],
                                'icon' => '<i class="fas fa-tags"></i>',
                                'visible' => Yii::$app->user->can('manager') || Yii::$app->user->can('contentManager')
                            ],
                            [
                                'label' => Yii::t('backend', 'Vendors'),
                                'url'     => '#',
                                'icon' => '<i class="fas fa-industry"></i>',
                                'options' => ['class' => 'treeview'],
                                'visible' => !Yii::$app->user->can('packer'),
                                'items' => [
                                    [
                                        'label' => Yii::t('backend', 'Vendors'),
                                        'url' => ['/vendor/index'],
                                        'icon' => '<i class="fas fa-industry"></i>',
                                        'visible' => Yii::$app->user->can('manager') || Yii::$app->user->can('accountant') || Yii::$app->user->can('contentManager'),
                                    ],
                                    [
                                        'label' => 'Отчёт по наличию у поставщика',
                                        'icon' => '<i class="fas fa-files-o"></i>',
                                        'url' => ['/vendors-report/index'],
                                        'visible' => Yii::$app->user->can('administrator') || Yii::$app->user->can('contentManager'),
                                    ],
                                ],
                            ],
                            [
                                'label' => Yii::t('backend', 'Reviews'),
                                'url' => ['/review/index'],
                                'icon' => '<i class="fas fa-comments"></i>',
                                'visible' => Yii::$app->user->can('manager') || Yii::$app->user->can('contentManager')
                            ],
                            [
                                'label' => Yii::t('backend', 'Attributes'),
                                'url' => ['/attribute/index'],
                                'icon' => '<i class="fas fa-angle-double-right"></i>',
                                'visible' => Yii::$app->user->can('manager') || Yii::$app->user->can('contentManager')
                            ],
                            [
                                'label' => Yii::t('backend', 'Attribute Options'),
                                'url' => ['/attribute-options/index'],
                                'icon' => '<i class="fas fa-angle-double-right"></i>',
                                'visible' => Yii::$app->user->can('manager') || Yii::$app->user->can('contentManager')
                            ],
                        ],
                        'visible' => Yii::$app->user->can('administrator') || Yii::$app->user->can('contentManager')
                    ],
                    [
                        'label' => 'Продажи',
                        'url' => '#',
                        'icon' => '<i class="fas fa-shopping-cart"></i>',
                        'options' => ['class' => 'treeview'],
                        'items' => [
                            [
                                'label' => Yii::t('backend', 'Order book'),
                                'url' => '#',
                                'icon' => '<i class="fas fa-angle-double-right"></i>',
                                'options' => ['class' => 'treeview'],
                                'items' => [
                                    ['label' => Yii::t('backend', 'Orders All'), 'url' => ['/order/index'], 'icon' => '<i class="fas fa-angle-double-right"></i>'],
                                    ['label' => Yii::t('backend', 'Orders Relevant'), 'url' => ['/order/relevant'], 'icon' => '<i class="fas fa-angle-double-right"></i>'],
                                    ['label' => 'Краткий', 'url' => ['/order-report/short'], 'icon' => '<i class="fas fa-angle-double-right"></i>'],
                                ],
                                'visible' => Yii::$app->user->can('manager') || Yii::$app->user->can('accountant') || Yii::$app->user->can('topManager'),
                            ],
                            [
                                'label' => Yii::t('backend', 'Order Reports'),
                                'url' => '#',
                                'icon' => '<i class="fas fa-angle-double-right"></i>',
                                'options' => ['class' => 'treeview'],
                                'items' => [
                                    [
                                        'label' => Yii::t('backend', 'Days Report'),
                                        'url' => ['/order-report/days'],
                                        'icon' => '<i class="fas fa-angle-double-right"></i>',
                                        'visible' => Yii::$app->user->can('manager')
                                    ],
                                    [
                                        'label' => Yii::t('backend', 'Weeks Report'),
                                        'url' => ['/order-report/weeks'],
                                        'icon' => '<i class="fas fa-angle-double-right"></i>',
                                        'visible' => Yii::$app->user->can('manager')
                                    ],
                                    [
                                        'label' => Yii::t('backend', 'Magazine of ordered goods'),
                                        'url' => ['/order-report/book'],
                                        'icon' => '<i class="fas fa-angle-double-right"></i>',
                                    ],
                                    [
                                        'label' => 'По способам доставки',
                                        'url' => ['/order-report/by-delivery'],
                                        'icon' => '<i class="fas fa-angle-double-right"></i>',
                                        'visible' => Yii::$app->user->can('administrator'),
                                    ],
                                    [
                                        'label' => Yii::t('backend', 'Not received orders statistics'),
                                        'icon' => '<i class="fas fa-angle-double-right"></i>',
                                        'url' => ['/not-received-orders-statistic/index'],
                                        'visible' => Yii::$app->user->can('administrator'),
                                    ],
                                    [
                                        'label' => 'Конверсия в отправленные',
                                        'icon' => '<i class="fas fa-angle-double-right"></i>',
                                        'url' => ['/order-report/conversion-to-sent'],
                                        'visible' => Yii::$app->user->can('administrator'),
                                    ],
                                    [
                                        'label' => 'Архивированные заказы',
                                        'icon' => '<i class="fas fa-angle-double-right"></i>',
                                        'url' => ['/archived-order/index'],
                                        'visible' => Yii::$app->user->can('administrator'),
                                    ],
                                    [
                                        'label' => 'Отправленные товары',
                                        'icon' => '<i class="fas fa-angle-double-right"></i>',
                                        'url' => ['/order-report/sent-products'],
                                        'visible' => Yii::$app->user->can('administrator'),
                                    ],
                                ],
                                'visible' => Yii::$app->user->can('manager') || Yii::$app->user->can('accountant')
                            ],
                            [
                                'label' => 'Причины архивации заказа',
                                'url' => ['/order-archive-reason/index'],
                                'icon' => '<i class="fas fa-angle-double-right"></i>',
                                'visible' => Yii::$app->user->can('manager')
                            ],
                            [
                                'label' => Yii::t('backend', 'Sales Receipts'),
                                'url' => ['/sales-receipt/index'],
                                'icon' => '<i class="fas fa-angle-double-right"></i>',
                                'visible' => Yii::$app->user->can('administrator') || Yii::$app->user->can('accountant'),
                            ],
                        ],
                        'visible' => Yii::$app->user->can('administrator') || Yii::$app->user->can('accountant')
                    ],
                    [
                        'label' => 'Маркетинг',
                        'url' => '#',
                        'icon' => '<i class="fas fa-share-alt"></i>',
                        'options' => ['class' => 'treeview'],
                        'items' => [
                            [
                                'label' => 'Список рассылки',
                                'url' => ['mailing-list/index'],
                                'icon' => '<i class="fas fa-envelope"></i>',
                            ],
                            [
                                'label' => Yii::t('backend', 'Advert statistics'),
                                'icon' => '<i class="fas fa-files-o"></i>',
                                'url' => ['/advert-statistic/index'],
                                'visible' => Yii::$app->user->can('administrator') || Yii::$app->user->can('marketer'),
                            ],
                            [
                                'label' => Yii::t('backend', 'Yandex.Metrika'),
                                'icon' => '<i class="fas fa-area-chart"></i>',
                                'url' => ['/yandex-metrika/index'],
                                'visible' => Yii::$app->user->can('administrator'),
                            ],
                            [
                                'label' => 'Источники заказов',
                                'url' => ['/order-source/index'],
                                'icon' => '<i class="fas fa-industry"></i>',
                                'visible' => Yii::$app->user->can('manager'),
                            ],
                            [
                                'label' => 'Отчёты',
                                'url' => '#',
                                'icon' => '<i class="fas fa-table"></i>',
                                'options' => ['class' => 'treeview'],
                                'items' => [
                                    [
                                        'label' => 'Источники заказов',
                                        'url' => ['/order-report/order-sources'],
                                        'icon' => '<i class="fas fa-angle-double-right"></i>',
                                        'visible' => Yii::$app->user->can('administrator')
                                    ],
                                ],
                            ],
                        ],
                        'visible' => Yii::$app->user->can('administrator')
                    ],
                    [
                        'label' => 'Почтовые бланки',
                        'url' => ['/postal-sending-form/index'],
                        'icon' => '<i class="fas fa-edit"></i>',
                        'visible' => Yii::$app->user->can('manager'),
                    ],
                    [
                        'label' => 'Штрих-код Белпочты',
                        'url' => ['/barcode-belpost-config/index'],
                        'icon' => '<i class="glyphicon glyphicon-barcode"></i>',
                        'visible' => Yii::$app->user->can('manager'),
                    ],
                    [
                        'label' => 'Ввод трек-номеров',
                        'url' => ['/order-barcode-tracking/index'],
                        'icon' => '<i class="glyphicon glyphicon-barcode"></i>',
                        'visible' => Yii::$app->user->can('manager'),
                    ],
                    [
                        'label' => Yii::t('backend', 'Delivery Methods'),
                        'url' => ['/delivery/index'],
                        'icon' => '<i class="fas fa-shipping-fast"></i>',
                        'visible' => Yii::$app->user->can('manager')
                    ],
                    [
                        'label' => Yii::t('backend', 'Payment Methods'),
                        'url' => ['/payment/index'],
                        'icon' => '<i class="fas fa-credit-card"></i>',
                        'visible' => Yii::$app->user->can('manager')
                    ],
                    [
                        'label' => Yii::t('backend', 'Common surcharge'),
                        'url' => ['/common-surcharge/index'],
                        'icon' => '<i class="fas fa-percent"></i>',
                        'visible' => Yii::$app->user->can('administrator')
                    ],
                    [
                        'label' => Yii::t('backend', 'Exchange Rates'),
                        'url' => ['/exchange-rate/index'],
                        'icon' => '<i class="fas fa-dollar-sign"></i>',
                        'visible' => Yii::$app->user->can('manager')
                    ],
                    [
                        'label'   => Yii::t('backend', 'Banners'),
                        'url'     => '#',
                        'icon'    => '<i class="fas fa-edit"></i>',
                        'options' => ['class' => 'treeview'],
                        'items'   => [
                            ['label' => Yii::t('backend', 'Banners'), 'url' => ['/banner/index'],       'icon' => '<i class="fas fa-angle-double-right"></i>'],
                            ['label' => Yii::t('backend', 'Brands'),  'url' => ['/banner-brand/index'], 'icon' => '<i class="fas fa-angle-double-right"></i>'],
                        ],
                        'visible' => Yii::$app->user->can('manager') || Yii::$app->user->can('contentManager')
                    ],
                    [
                        'label' => Yii::t('backend', 'Content'),
                        'url' => '#',
                        'icon' => '<i class="fas fa-edit"></i>',
                        'options' => ['class' => 'treeview'],
                        'items' => [
                            ['label' => Yii::t('backend', 'Static pages'), 'url' => ['/page/index'], 'icon' => '<i class="fas fa-angle-double-right"></i>'],
                            ['label' => Yii::t('backend', 'Articles'), 'url' => ['/article/index'], 'icon' => '<i class="fas fa-angle-double-right"></i>'],
                            ['label' => Yii::t('backend', 'Article Categories'), 'url' => ['/article-category/index'], 'icon' => '<i class="fas fa-angle-double-right"></i>'],
                            ['label' => Yii::t('backend', 'Text Widgets'), 'url' => ['/widget-text/index'], 'icon' => '<i class="fas fa-angle-double-right"></i>'],
                            ['label' => Yii::t('backend', 'Menu Widgets'), 'url' => ['/widget-menu/index'], 'icon' => '<i class="fas fa-angle-double-right"></i>'],
                            ['label' => Yii::t('backend', 'Carousel Widgets'), 'url' => ['/widget-carousel/index'], 'icon' => '<i class="fas fa-angle-double-right"></i>'],
                        ],
                        'visible' => Yii::$app->user->can('manager')
                    ],
                    [
                        'label' => Yii::t('backend', 'Geo'),
                        'url' => '#',
                        'icon' => '<i class="fas fa-angle-double-right"></i>',
                        'options' => ['class' => 'treeview'],
                        'visible' => !Yii::$app->user->can('packer'),
                        'items' => [
                            [
                                'label' => Yii::t('backend', 'Countries'),
                                'url' => ['/country/index'],
                                'icon' => '<i class="fas fa-angle-double-right"></i>',
                            ],
                            [
                                'label' => Yii::t('backend', 'Cities'),
                                'url' => ['/city/index'],
                                'icon' => '<i class="fas fa-angle-double-right"></i>',
                            ],
                            [
                                'label' => Yii::t('backend', 'Neighbourhoods'),
                                'url' => ['/neighbourhood/index'],
                                'icon' => '<i class="fas fa-angle-double-right"></i>',
                            ],
                        ],
                    ],
                    [
                        'label' => 'Отзывы сайта',
                        'url' => ['website-review/index'],
                        'icon' => '<i class="fa fa-comment-o"></i>',
                    ],
                    [
                        'label' => Yii::t('backend', 'Orders'),
                        'url' => ['/order/index'],
                        'icon' => '<i class="fas fa-angle-double-right"></i>',
                        'visible' => Yii::$app->user->can('packer'),
                    ],
                    
                    
                    [
                        'label' => Yii::t('backend', 'System'),
                        'options' => ['class' => 'header'],
                        'visible' => !Yii::$app->user->can('packer'),
                    ],
                    [
                        'label' => Yii::t('backend', 'Users'),
                        'icon' => '<i class="fas fa-users"></i>',
                        'url' => ['/user/index'],
                        'visible' => Yii::$app->user->can('administrator')
                    ],
                    [
                        'label' => Yii::t('backend', 'Accounting'),
                        'icon' => '<i class="fas fa-balance-scale"></i>',
                        'url' => ['/accounting/index'],
                        'visible' => Yii::$app->user->can('administrator') || Yii::$app->user->can('accountant'),
                    ],
                    [
                        'label' => 'Общий отчёт для «Учёт»',
                        'icon' => '<i class="fas fa-angle-double-right"></i>',
                        'url' => ['/accounting/general'],
                        'visible' => Yii::$app->user->can('administrator') || Yii::$app->user->can('accountant'),
                    ],
                    [
                        'label' => 'Отчёт для «Учёт» по месяцам',
                        'icon' => '<i class="fas fa-angle-double-right"></i>',
                        'url' => ['/accounting/monthly'],
                        'visible' => Yii::$app->user->can('administrator') || Yii::$app->user->can('accountant'),
                    ],
                    [
                        'label' => Yii::t('backend', 'Order statistic'),
                        'icon' => '<i class="fas fa-files-o"></i>',
                        'url' => ['/order-statistic/index'],
                        'visible' => Yii::$app->user->can('administrator'),
                    ],
                    [
                        'label' => Yii::t('backend', 'Sent orders'),
                        'icon' => '<i class="fas fa-files-o"></i>',
                        'url' => ['/sent-orders/index'],
                        'visible' => Yii::$app->user->can('administrator'),
                    ],
                    [
                        'label' => Yii::t('backend', 'Other'),
                        'url' => '#',
                        'icon' => '<i class="fas fa-cogs"></i>',
                        'options' => ['class' => 'treeview'],
                        'items' => [
                            [
                                'label' => Yii::t('backend', 'i18n'),
                                'url' => '#',
                                'icon' => '<i class="fas fa-flag"></i>',
                                'options' => ['class' => 'treeview'],
                                'items' => [
                                    ['label' => Yii::t('backend', 'i18n Source Message'), 'url' => ['/i18n/i18n-source-message/index'], 'icon' => '<i class="fas fa-angle-double-right"></i>'],
                                    ['label' => Yii::t('backend', 'i18n Message'), 'url' => ['/i18n/i18n-message/index'], 'icon' => '<i class="fas fa-angle-double-right"></i>'],
                                ]
                            ],
                            ['label'=>Yii::t('backend', 'SEO-tools'), 'url'=>['/seotools/manage'], 'icon'=>'<i class="fas fa-angle-double-right"></i>'],
                            ['label' => Yii::t('backend', 'Key-Value Storage'), 'url' => ['/key-storage/index'], 'icon' => '<i class="fas fa-angle-double-right"></i>'],
                            ['label' => Yii::t('backend', 'File Storage'), 'url' => ['/file-storage/index'], 'icon' => '<i class="fas fa-angle-double-right"></i>'],
                            ['label' => Yii::t('backend', 'Cache'), 'url' => ['/cache/index'], 'icon' => '<i class="fas fa-angle-double-right"></i>'],
                            ['label' => Yii::t('backend', 'File Manager'), 'url' => ['/file-manager/index'], 'icon' => '<i class="fas fa-angle-double-right"></i>'],
                            [
                                'label' => Yii::t('backend', 'System Information'),
                                'url' => ['/system-information/index'],
                                'icon' => '<i class="fas fa-angle-double-right"></i>'
                            ],
                            [
                                'label' => Yii::t('backend', 'Logs'),
                                'url' => ['/log/index'],
                                'icon' => '<i class="fas fa-angle-double-right"></i>',
                                'badge' => SystemLog::find()->count(),
                                'badgeBgClass' => 'label-danger',
                            ],
                        ],
                        'visible' => Yii::$app->user->can('manager')
                    ],
                    [
                        'label' => Yii::t('backend', 'Meta Bases'),
                        'icon' => '<i class="fas fa-search"></i>',
                        'url' => ['/seotools/manage'],
                        'options' => ['class' => ($this->context->id === 'manage') ? 'active' : ''],
                        'visible' => Yii::$app->user->can(\common\models\User::ROLE_SEO),
                    ],
                    [
                        'label' => Yii::t('backend', 'Application settings'),
                        'url' => ['/app-config/update', 'id' => 1],
                        'icon'=>'<i class="fas fa-angle-double-right"></i>',
                        'visible'=>Yii::$app->user->can('administrator')
                    ],
                    [
                        'label' => Yii::t('backend', 'SEO'),
                        'url' => '#',
                        'icon' => '<i class="fa fa-flag"></i>',
                        'options' => ['class' => 'treeview active'],
                        'items' => [
                            ['label' => Yii::t('backend', 'SEO Tools'), 'url' => ['/seotools/manage'], 'icon' => '<i class="fa fa-angle-double-right"></i>'],
                            ['label' => Yii::t('backend', 'Группы'), 'url' => ['/filter-group/index'], 'icon' => '<i class="fa fa-angle-double-right"></i>'],
                            ['label' => Yii::t('backend', 'Ссылки'), 'url' => ['/filter-links/index'], 'icon' => '<i class="fa fa-angle-double-right"></i>'],
                        ],
                        'visible' => Yii::$app->user->can(\common\models\User::ROLE_SEO) || Yii::$app->user->can('administrator'),
                    ],
                ],
            ]) ?>
        </section>
        <!-- /.sidebar -->
    </aside>
    
    <!-- Right side column. Contains the navbar and content of the page -->
    <aside class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <h1>
                <?php echo $this->title ?>
                <?php if (isset($this->params['subtitle'])): ?>
                    <small><?php echo $this->params['subtitle'] ?></small>
                <?php endif; ?>
            </h1>

            <?php echo Breadcrumbs::widget([
                'tag' => 'ol',
                'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
            ]) ?>
        </section>
        
        <!-- Main content -->
        <section class="content">
            <?php if (Yii::$app->session->hasFlash('alert')): ?>
                <?php echo Alert::widget([
                    'body' => ArrayHelper::getValue(Yii::$app->session->getFlash('alert'), 'body'),
                    'options' => ArrayHelper::getValue(Yii::$app->session->getFlash('alert'), 'options'),
                ]) ?>
            <?php endif; ?>
            <?php echo $content ?>
        </section><!-- /.content -->
    </aside><!-- /.right-side -->
</div><!-- ./wrapper -->

<?php $this->endContent(); ?>
