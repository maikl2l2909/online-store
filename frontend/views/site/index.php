<?php

/**
 * @var $this yii\web\View
 * @var $categories [] common\models\Category
 * @var $categoriesPhone [] common\models\Category
 * @var $products [] common\models\Product
 * @var $novelties [] common\models\Product
 * @var $brands [] common\models\Brand
 * @var $banners [] frontend\widgets\Banner
 * @var $mobileSecondaryBanner [] frontend\widgets\Banner Один элемент,
 * но массив нужен для совместимости.
 * @var $allColors \common\models\Color []
 */
/* @var $pagination false|\yii\data\Pagination */
/* @var $heightList array */
/* @var $bannerBrands mixed */
/* @var $filterSizes array */

use frontend\assets\FrontendAsset;
use frontend\widgets\Banner;
use yii\base\InvalidConfigException;
use yii\helpers\Html;
use yii\web\View;

\frontend\assets\MainAsset::register($this);
\drmabuse\slick\assets\SlickAssets::register($this);

// Если не задан в SEO-модуле
$this->title = Yii::$app->name;
$defaultDescription = Yii::$app->name . ' - Интернет-магазин женской одежды';
$checkDb = true;
Yii::$app->seotools->setMeta([
    'title' => $this->title,
    'description' => $defaultDescription,
], false, $checkDb );

// Canonical URL
$metadata = Yii::$app->seotools->getMeta(Yii::$app->seotools->getRoute());
$param = $metadata['route'];
Yii::$app->seotools->setCanonical($param);

$this->registerCssFile(appendTimestamp('/css/site-index.css'), [
    'depends' => FrontendAsset::class
]);

// скрипт для lazyLoad фоток баннера (необходим, т.к. lazyLoad slick не поддерживает фото через background-image)
$js = <<<JS
$('.ref-slider').on('lazyLoaded', function (e, slick, image, imageSource) {
        
       image.attr('src',''); //remove source
        image.css('background-image','url("'+imageSource+'")'); //replace with background instead
        image.css('background-size','cover');
        image.css('background-position','center');
        image.css('background-repeat','no-repeat');

    });
JS;

$this->registerJs($js, View::POS_END);

?>
<?php /* Основные баннеры */ ?>
<div class="mdc-layout-grid__inner banner-block">
    <div class="mdc-layout-grid__cell--span-9">
        <?php try {
            (new Banner())->viewBanner($banners);
        } catch (InvalidConfigException $e) {
        } ?>
    </div>
    <div class="mdc-layout-grid__cell--span-3">
        <div class="mdc-layout-grid__inner" style="height: 100%">
            <div class="mdc-layout-grid__cell--span-12 mdc-card">
                <div class="mini-banner">
                    <?php
                    switch (Yii::$app->isoCode) {
                        case 'RU':
                            echo 'Доставка по всей России';
                            break;
                        case 'BY':
                            echo 'Доставка по всей Беларуси';
                            break;
                        default:
                            echo 'Доставка по всему СНГ';
                    }
                    ?>
                </div>
            </div>
            <div class="mdc-layout-grid__cell--span-12 mdc-card mini-banner">
                <?php
                switch (Yii::$app->isoCode) {
                    case 'RU':
                        echo 'Бесплатная доставка от 2 единиц';
                        break;
                    case 'BY':
                        echo 'Бесплатная доставка';
                        break;
                    default:
                        echo 'Белорусское качество';
                }
                ?>
            </div>
        </div>
    </div>
</div>

<div class="site-index">

    <?php echo $this->render('@frontend/views/layouts/sidebar.php', [
        'categories' => $categories,
        'products' => $products,
        'brands' => $brands,
        'activeSizeList' => $activeSizeList,
        'allSizes' => $allSizes,
        'allColors' => $allColors
    ]);
    ?>

    <?php $h1Heading = !empty(@trim($metadata['h1_heading'])) ? $metadata['h1_heading'] : Yii::t('frontend', 'Women\'s Clothing'); ?>
    <div class="col-right">
        <div class="col-right-header">
            <div class="header--title">
                <h1 class="mdc-typography--headline5"><?= $h1Heading ?></h1>
            </div>
        </div>

        <?php echo $this->render('@frontend/views/layouts/sidebar--chips.php', [
            'brands' => $brands,
            'allSizes' => $allSizes,
            'allColors' => $allColors
        ]); ?>

        <div data-retailrocket-markup-block="5bf2793997a5252b3c9c9bee"></div>

        <div class="col-right-grid">
            <div class="grid-header">
                <?php echo $this->render('/layouts/grid-header.php'); ?>
            </div>

            <div class="col-right-total">
                <?php if (count($products) != 0) { ?>
                    <div class="mdc-typography--caption" style="color:rgba(0,0,0, 0.54); margin:10px;">(Показаны <?= ($pagination->pageSize * $pagination->page) + 1 ?>—<?= ($pagination->pageSize * $pagination->page) + count($products) ?> товары из <?= $pagination->totalCount ?> товаров)</div>
                <?php } else {  ?>
                    <div style="color:rgba(0,0,0, 0.54); margin-left: 15px; margin-bottom: 10px; margin-top: 10px;">К сожалению, товаров с выбранными вами условиями не найдено. <?= Html::a('Сбросить фильтры', [Yii::$app->controller->route], ['style' => 'color:#ef976b; text-decoration:underline;']) ?></div>
                <?php } ?>
            </div>

            <div id="MainContainer" class="grid-phone">
                <?php echo $this->render('@frontend/views/product/_grid', [
                    'products' => $products,
                    'categoriesArray' => $categoriesArray,
                ]); ?>
            </div>

            <!-- Pagination -->
            <div class="row pagination-hide pagination-phone" style="text-align: center;">
                <?php try {
                    echo \yii\widgets\LinkPager::widget(['pagination' => $pagination]);
                } catch (Exception $e) {
                } ?>
            </div>
        </div>

        <div class="col-right-banners row banner-container brand-banners">
            <?php
            $bannerBrand = new \frontend\widgets\BannerBrand();
            $bannerBrand->viewBannerBrand($bannerBrands);
            ?>
        </div>

        <?php echo $this->render('@frontend/views/layouts/reviews.php', [
            'reviews' => $reviews,
            'categoriesArray' => $categoriesArray,
        ]);
        ?>

    </div>
</div>
