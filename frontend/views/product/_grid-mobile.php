<?php

/**
 * Created by PhpStorm.
 * User: ryhor
 * Date: 14.07.2017
 * Time: 16:11
 *
 * @var $this \yii\web\View
 */

use frontend\assets\CookieAsset;
use yii\base\InvalidConfigException;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;

CookieAsset::register($this);
\frontend\assets\LazyLoadAsset::register($this);

$this->registerJsFile(appendTimestamp('js/productMetric.js'), ['depends' => frontend\assets\FrontendAsset::class]);

?>
<div class="mdc-layout-grid__inner">
    <?php foreach ($products as $product) { ?>
        <?php
        /**
         * @var $product \common\models\Product
         */
        $priceWithDiscount = $product->getFinalPriceWithDiscount(Yii::$app->currencyRate, Yii::$app->priceType);
        $fictitiousPrice = Yii::$app->currencyRate ? $product->fictitious_price * Yii::$app->currencyRate : $product->fictitious_price;
        $priceWithoutDiscount = $priceWithDiscount && $fictitiousPrice ? $fictitiousPrice : $product->getFinalPriceWithoutDiscount(Yii::$app->currencyRate, Yii::$app->priceType);

        if (!$priceWithDiscount && $fictitiousPrice) {
            $priceWithDiscount = $priceWithoutDiscount;
            $priceWithoutDiscount = $fictitiousPrice;
        }

        ?>
        <div class="mdc-layout-grid__cell--span-2">
            <div class="grid-card" data-product_id="<?= $product->id ?>">
                <div class="mdc-card__primary-action grid-card__primary-action">

                    <?php try {
                        $backgroundImageURL = Yii::$app->glide->createSignedUrl([
                            'glide/index',
                            'path' => (!empty($product->productPhotos[0]['path'])) ? $product->productPhotos[0]['path'] : '',
                            'w' => 246, // У Вайлдберриз 246 x 328
                            'h' => 328,
                            'fit' => 'crop-top', //http://glide.thephpleague.com/1.0/api/size//#fit-fit
                            'q' => 90,  // У Вайлдберриз 90
                        ], true);
                    } catch (InvalidConfigException $e) {
                    } ?>
                    <!--<div class="mdc-card__media mdc-card__media--3-4 grid-card__media lazy" style="background-image: url('<?php /*echo $backgroundImageURL */?>')">-->
                    <div class="mdc-card__media mdc-card__media--3-4 grid-card__media lazy" data-src="<?= $backgroundImageURL ?>">
                        <?php if ((new \DateTime())->diff((new DateTime())->setTimestamp($product->created_at))->days < 31 && !$priceWithoutDiscount) { ?>
                            <div class="grid-card__new-label"><?php echo "новинка" ?></div>
                        <?php } ?>
                    </div>
                    <!--<div class="item-photo">
                        <div style="min-height: 1px; overflow: visible; position: relative; text-align: center;">
                            <?php /*if (!empty($product->productPhotos[1]['path'])) { */?>
                                <a href="<?php /*echo Url::to(['/product/index', 'slug' => $product->slug, 'categoryPath' => $product->getCategoryPath()]) */?>" class="card-image-group">
                            <?php /*}  else { */?>
                                <a href="<?php /*echo Url::to(['/product/index', 'slug' => $product->slug, 'categoryPath' => $product->getCategoryPath()]) */?>">
                            <?php /*}*/?>
                                <div>
                                    <img src="<?/*= Yii::$app->glide->createSignedUrl([
                                        'glide/index',
                                        'path' => (!empty($product->productPhotos[0]['path'])) ? $product->productPhotos[0]['path'] : '',
                                        'w' => 237,
                                        'h' => 316,
                                        //'fit' => 'fill', //http://glide.thephpleague.com/1.0/api/size//#fit-fit
                                        'q' => 85,
                                    ], true) */?>">
                                </div>
                                <?php /*if (!empty($product->productPhotos[1]['path'])) { */?>
                                    <div class="second-photo">
                                        <img src="<?/*= Yii::$app->glide->createSignedUrl([
                                            'glide/index',
                                            'path' => (!empty($product->productPhotos[1]['path'])) ? $product->productPhotos[1]['path'] : '',
                                            'w' => 237,
                                            'h' => 316,
                                            //'fit' => 'fill', //http://glide.thephpleague.com/1.0/api/size//#fit-fit
                                            'q' => 85,
                                        ], true) */?>">
                                    </div>
                                <?php /*} */?>
                            </a>
                        </div>
                        <?php /*if ($priceWithDiscount) { */?>
                            <div class="discount-label"><?php /*echo round((1-$priceWithDiscount/$priceWithoutDiscount)*-100) . ' %' */?></div>
                        <?php /*} */?>
                    </div>-->

                    <div class="grid-card__primary">
                        <?php if ($product->brand->status === STATUS_ACTIVE) { ?>
                            <?php if (!$priceWithDiscount) { ?>
                                <div class="mdc-typography--headline6">
                                    <?php echo Yii::$app->formatter->asCurrency($priceWithoutDiscount) ?>
                                </div>
                            <?php } else { ?>
                                <div>
                                    <span class="mdc-typography--subtitle1 grid-card__old-price"><?php echo Yii::$app->formatter->asCurrency($priceWithoutDiscount) ?></span>
                                    <span class="grid-card__discount-label"><?php echo '&minus;' . round((1-$priceWithDiscount/$priceWithoutDiscount)*100) . ' %' ?></span>
                                </div>
                                <div class="mdc-typography--headline6"><?php echo Yii::$app->formatter->asCurrency($priceWithDiscount) ?></div>
                            <?php } ?>
                        <?php } else { ?>
                            <span class="price"><?= Yii::t('frontend', 'Is out of stock') ?></span>
                        <?php } ?>

                        <h2 class="grid-card__title mdc-typography mdc-typography--subtitle1"><?php echo $product->brand->name ?></h2>

                        <h3 class="grid-card__subtitle mdc-typography mdc-typography--body2"><?php echo $product->name ?></h3>

                        <!--<div class="caption-sku">
                            <div style="display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; word-wrap: normal;">
                                <span><?php /*echo Yii::t('frontend', 'Product Sku'); */?>: <?php /*echo $product->sku*/?></span>
                            </div>
                        </div>-->

                        <?php /* РАЗМЕРЫ */ ?>
                        <!--<div class="caption-sizes">
                            <span style="color: #878787; font-weight: 500">Size</span>
                            <span>46, 48, 50, 52, 54</span>
                        </div>-->
                    </div>

                    <div class="grid-card__secondary mdc-typography mdc-typography--body2">Размеры <?= implode(', ', ArrayHelper::map($product->productSizes, 'id', 'value')) ?></div>
                    <a href="<?php echo Url::to(['/product/index', 'slug' => $product->slug, 'categoryPath' => \common\helpers\CategoryHelper::getCategoryPath($product->category_id, $categoriesArray)]) ?>"></a>
                </div>

                <?php if (Yii::$app->user->can('administrator')) { ?>
                    <div class="caption-admin-ctr">
                        <?= 'CTR: ' . number_format($product->ctr * 100, 2) . '%,' ?>
                        <?= 'Показов: ' . $product->impressionsTwoWeeks ?><br/>
                        <?= 'Конверсия: ' . number_format($product->conversion * 100, 3) . '%,' ?>
                        <?= 'Заказов: ' . $product->orders_count ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    <?php } ?>
</div>
