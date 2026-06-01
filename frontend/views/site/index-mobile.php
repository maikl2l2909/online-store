<?php

/**
 * @var $this yii\web\View
 * @var $categories [] common\models\Category
 * @var $categoriesPhone [] common\models\Category
 * @var $products [] common\models\Product
 * @var $novelties [] common\models\Product
 * @var $brands [] common\models\Brand
 * @var $banners [] frontend\widgets\Banner
 * @var $secondaryBanner [] frontend\widgets\Banner Один элемент,
 * но массив нужен для совместимости.
 */
/* @var $bannerBrands array|\common\models\BannerBrand[] */

use common\assets\MaterialIcons;
use frontend\assets\FrontendAsset;
use yii\helpers\Html;

MaterialIcons::register($this);
frontend\assets\UriJsAsset::register($this);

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

$this->registerCssFile(appendTimestamp('/css/site-index-mobile.css'), [
    'depends' => FrontendAsset::class
]);
?>
    <div class="contact-us">
        <?php $telNumber = ('RU' === Yii::$app->isoCode) ? '8 (495) 369-28-85' : '+375 (33) 600-11-25'; ?>
        <div class="mdc-typography--headline5"><a href="tel:<?php echo str_replace(['-', ' ', '(', ')'], '', $telNumber) ?>"><?php echo $telNumber ?></a></div>
        <div class="mdc-typography--body1">Звоните с 9:00 до 18:00 <?php echo ('RU' === Yii::$app->isoCode) ? 'МСК' : '' ?></div>
        <div class="mdc-button"><a href="viber://<?php echo \Yii::$app->mobileDetect->is('iOS') ? 'add' : 'chat' ?>?number=375336001125" onclick="yaCounter45800370.reachGoal('KNOPKA_NAPISHITE_NAM_V_VIBER'); return true;"">Напишите нам в Viber</a></div>
    </div>
</div>
<div class="site-index site-index-phone">

    <div class="banner">
        <?php try {
            $imageURL = Yii::$app->glide->createSignedUrl([
                'glide/index',
                'path' => $banners[0]->photos[0]['path'] ?? '',
                'w' => 480, // 99 % экранов в портретной ориентации
                // 'h' => $this->height,
                // 'fit' => 'crop'
                'q' => 85
            ], true);
        } catch (\yii\base\InvalidConfigException $e) {
        } ?>
        <a href="<?php echo $banners[0]['link'] ?>">
            <img src="<?php echo $imageURL ?>" alt="Баннер">
        </a>
    </div>
</div>
<div class="mdc-layout-grid">
    <div class="mdc-layout-grid__inner">
        <?php $h1Heading = !empty(@trim($metadata['h1_heading'])) ? $metadata['h1_heading'] : Yii::t('frontend', 'Women\'s Clothing'); ?>
        <div class="mdc-layout-grid__cell">
            <h1 class="mdc-typography--headline5"><?= $h1Heading ?></h1>
        </div>

        <div class="mdc-layout-grid__cell">
            <?php /* Блок с категориями для мобильников */ ?>
            <div class="row category-phone">
                <?php foreach ($categoriesPhone as $category) { ?>
                    <div class="col-xs-6 col-sm-12 category-phone-col">
                        <?php echo Html::a($category['name'], ['category/view', 'slug' => $category['slug']]); ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<div class="banner">
    <?php try {
        $imageURL = Yii::$app->glide->createSignedUrl([
            'glide/index',
            'path' => $secondaryBanner[0]->photos[0]['path'] ?? '',
            'w' => 480, // 99 % экранов в портретной ориентации
            // 'h' => $this->height,
            // 'fit' => 'crop'
            'q' => 85
        ], true);
    } catch (\yii\base\InvalidConfigException $e) {
    } ?>
    <a href="<?php echo $secondaryBanner[0]['link'] ?>">
        <img src="<?php echo $imageURL ?>" alt="Баннер">
    </a>
</div>

<div class="mdc-layout-grid">
<div class="mdc-layout-grid__inner">
    <div class="mdc-layout-grid__cell">
        <?php /* Новинки, отображаются только на мобильниках */ ?>
        <div class="mobile-novelties mobile-only test">
            <div class="h2 mdc-typography--headline6">Новинки</div>
            <?php foreach ($novelties as $noveltyCategoryGroup => $noveltyCategory) { ?>
                    <div class="h3">
                        <?php switch ($noveltyCategoryGroup){
                            case 0:
                                echo Html::a('Платья<i class="material-icons">chevron_right</i>',
                                    ['category/view', 'slug' => 'platja']);
                                break;
                            case 1:
                                echo Html::a('Костюмы<i class="material-icons">chevron_right</i>',
                                    ['category/view', 'slug' => 'kostiumy']);
                                break;
                            case 2:
                                echo Html::a('Верхняя одежда<i class="material-icons">chevron_right</i>',
                                    ['category/view', 'slug' => 'verhniaja-odezhda']);
                                break;
                            // Временный костыль, пока не будет полноценного компонента для новинок
                        } ?>
                    </div>
                    <div class="novelty-category">
                        <?php foreach ($noveltyCategory as $novelty){ ?>
                            <div class="card">
                                <a href="<?php echo \yii\helpers\Url::to(['/product/index', 'slug' => $novelty->slug, 'categoryPath' => $novelty->getCategoryPath()]) ?>">
                                    <img src="<?= Yii::$app->glide->createSignedUrl([
                                        'glide/index',
                                        'path' => (!empty($novelty->productPhotos[0]['path'])) ? $novelty->productPhotos[0]['path'] : '',
                                        'w' => 100,
                                        'h' => 150,
                                        'fit' => 'crop',
                                        'q' => 85
                                    ], true); ?>">
                                </a>
                                <div class="caption">
                                    <div class="brand-logo" style="width: 100%;: center; display: table">
                                        <div style="vertical-align: middle; text-align: center">
                                            <a href="/brand/<?php echo $novelty->brand->slug ?>" style="font-weight: 400; font-style: normal; text-decoration: none">
                                                <span><?php echo $novelty->brand->name ?></span>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="product-category"><?php echo $novelty->category->productType->name ?></div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>
        </div>
    </div>

    <div class="mdc-layout-grid__cell">
        <div class="row banner-container brand-banners">
            <?php
            $bannerBrand = new \frontend\widgets\BannerBrand();
            $bannerBrand->viewBannerBrand($bannerBrands);
            ?>
        </div>
    </div>
</div>
