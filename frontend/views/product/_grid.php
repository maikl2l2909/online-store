<?php

/**
 * Created by PhpStorm.
 * User: ryhor
 * Date: 14.07.2017
 * Time: 16:11
 *
 * @var $this \yii\web\View
 * @var $products Product
 */

use common\models\Product;
use frontend\assets\CookieAsset;
use yii\helpers\Url;

CookieAsset::register($this);
\frontend\assets\LazyLoadAsset::register($this);

$this->registerJsFile(appendTimestamp('js/productMetric.js'), ['depends' => frontend\assets\FrontendAsset::class]);

/*$this->registerJs("
 $('.modalButtonProduct').on('click', function () {
        $('#modalProduct').modal('show').find('#modalContent').load($(this).attr('value'));
    });
");*/
?>
<div class="info-bar"></div>
<div class="row no-margin">
    <?php foreach ($products as $product) { ?>
        <?php
        /**
         * @var $product Product
         */
        $priceWithDiscount = $product->getFinalPriceWithDiscount(Yii::$app->currencyRate, Yii::$app->priceType);
        $fictitiousPrice = Yii::$app->currencyRate ? $product->fictitious_price * Yii::$app->currencyRate : $product->fictitious_price;
        $priceWithoutDiscount = $priceWithDiscount && $fictitiousPrice ? $fictitiousPrice : $product->getFinalPriceWithoutDiscount(Yii::$app->currencyRate, Yii::$app->priceType);

        if (!$priceWithDiscount && $fictitiousPrice) {
            $priceWithDiscount = $priceWithoutDiscount;
            $priceWithoutDiscount = $fictitiousPrice;
        }
        ?>
        <div class="cart-item" style="float:left;">
            <?php /*Класс card-product не менять т.к. он используется для подсчета посещений и расчета CTR*/?>
            <div class="card-product" data-product_id="<?= $product->id ?>">
                <div class="item-photo">
                    <div style="min-height: 1px; overflow: visible; position: relative; text-align: center;">
                        <?php if (!empty($product->productPhotos[1]['path'])) { ?>
                            <a href="<?php echo Url::to(['/product/index', 'slug' => $product->slug, 'categoryPath' => \common\helpers\CategoryHelper::getCategoryPath($product->category_id, $categoriesArray)]) ?>" class="card-image-group">
                        <?php }  else { ?>
                            <a href="<?php echo Url::to(['/product/index', 'slug' => $product->slug, 'categoryPath' => \common\helpers\CategoryHelper::getCategoryPath($product->category_id, $categoriesArray)]) ?>">
                        <?php }?>
                            <div>
                                <img class="lazy" data-src="<?= Yii::$app->glide->createSignedUrl([
                                    'glide/index',
                                    'path' => (!empty($product->productPhotos[0]['path'])) ? $product->productPhotos[0]['path'] : '',
                                    'w' => 210,
                                    'h' => 316,
                                    //'fit' => 'fill', //http://glide.thephpleague.com/1.0/api/size//#fit-fit
                                    'fit' => 'crop',
                                    'q' => 85,
                                ], true) ?>">
                            </div>
                            <?php if (!empty($product->productPhotos[1]['path'])) { ?>
                                <div class="second-photo">
                                    <img class="lazy" data-src="<?= Yii::$app->glide->createSignedUrl([
                                        'glide/index',
                                        'path' => (!empty($product->productPhotos[1]['path'])) ? $product->productPhotos[1]['path'] : '',
                                        'w' => 210,
                                        'h' => 316,
                                        //'fit' => 'fill', //http://glide.thephpleague.com/1.0/api/size//#fit-fit
                                        'fit' => 'crop',
                                        'q' => 85,
                                    ], true) ?>">
                                </div>
                            <?php } ?>
                        </a>
                        <?php if ($product->videos) { ?>
                            <div class="grid-card__youtube-label"><i class="fab fa-youtube"></i></div>
                        <?php } ?>


                        <div class="grid-card__labels">
                            <?php if ($priceWithDiscount) { ?>
                                <div class="grid-card__discount-label"><?php echo round((1-$priceWithDiscount/$priceWithoutDiscount)*-100) . ' %' ?></div>
                            <?php } ?>
                            <?php if ((new \DateTime())->diff((new DateTime())->setTimestamp($product->created_at))->days < 31 && !$priceWithDiscount) { ?>
                                <div class="grid-card__new-label"><?php echo "новинка" ?></div>
                            <?php } ?>
                        </div>
                    </div>
                    <!--<button class="quick-view btn modalButton"  data-toggle="modal" data-target="#exampleModalCenter">Быстрый просмотр</button>-->
                    <?/*= \yii\bootstrap\Html::button('Быстрый просмотр', [
                            'value' => Url::to(['/product/index-modal-ajax', 'slug' => $product->slug]),
                            'class' => 'quick-view btn modalButtonProduct',
                            'data-toggle' => "modalProduct",
                            'data-target' =>"#modalContent"
                        ]); */?>
                </div>

                <div class="caption" style="position: relative">
                    <div class="brand-logo">
                        <a href="/brand/<?php echo $product->brand->slug ?>">
                            <span class="brand-logo__inner" style=""><?php echo $product->brand->name ?></span>
                        </a>
                    </div>

                    <div>
                        <a href="<?php echo Url::to(['/product/index', 'slug' => $product->slug, 'categoryPath' => \common\helpers\CategoryHelper::getCategoryPath($product->category_id, $categoriesArray)]) ?>" title="<?php echo $product->name ?>" target="_blank" style="
                                display: block;
                                overflow: hidden;
                                text-overflow: ellipsis;
                                white-space: nowrap;
                                word-wrap: normal;
                            ">
                            <span class="caption-product-name"><?php echo $product->name ?></span>
                        </a>
                    </div>

                    <div class="caption-sku">
                        <a href="<?php echo Url::to(['/product/index', 'slug' => $product->slug, 'categoryPath' => \common\helpers\CategoryHelper::getCategoryPath($product->category_id, $categoriesArray)]) ?>" style="
                                display: block;
                                overflow: hidden;
                                text-overflow: ellipsis;
                                white-space: nowrap;
                                word-wrap: normal;
                            ">
                            <span><?php echo Yii::t('frontend', 'Product Sku'); ?>: <?php echo $product->sku?></span>
                        </a>
                    </div>
                    <div class="caption-price">
                        <?php if ($product->brand->status === STATUS_ACTIVE) { ?>
                            <?php if (!$priceWithDiscount) { ?>
                                <a href="<?php echo Url::to(['/product/index', 'slug' => $product->slug, 'categoryPath' => \common\helpers\CategoryHelper::getCategoryPath($product->category_id, $categoriesArray)]) ?>">
                                    <span><?php echo \Yii::$app->formatter->asCurrency($priceWithoutDiscount) ?></span>
                                </a>
                            <?php } else { ?>
                                <a href="<?php echo Url::to(['/product/index', 'slug' => $product->slug, 'categoryPath' => \common\helpers\CategoryHelper::getCategoryPath($product->category_id, $categoriesArray)]) ?>" class="caption-price-without-discount">
                                    <span><?php echo \Yii::$app->formatter->asCurrency($priceWithoutDiscount) ?></span>
                                </a>
                                <a href="<?php echo Url::to(['/product/index', 'slug' => $product->slug, 'categoryPath' => \common\helpers\CategoryHelper::getCategoryPath($product->category_id, $categoriesArray)]) ?>">
                                    <span><?php echo \Yii::$app->formatter->asCurrency($priceWithDiscount) ?></span>
                                </a>
                            <?php } ?>
                        <?php } else { ?>
                            <span class="price"><?= Yii::t('frontend', 'Is out of stock') ?></span>
                        <?php } ?>
                    </div>

                    <?php /* РАЗМЕРЫ */ ?>
                    <!--<div class="caption-sizes">
                        <span style="color: #878787; font-weight: 500">Size</span>
                        <span>46, 48, 50, 52, 54</span>
                    </div>-->

                    <?php if ($product->productSizes) { ?>
                        <div class="caption-size">
                        <span style="color: #878787; font-weight: 500"><?= Yii::t('frontend', 'Size') ?></span>
                        <span><?= implode(', ', \yii\helpers\ArrayHelper::map($product->productSizes, 'id', 'value')) ?></span>
                    </div>
                    <?php } ?>

                    <?php if (Yii::$app->user->can('administrator') || Yii::$app->user->can('manager')) { ?>
                        <div class="caption-admin-ctr">
                            <?= 'CTR: ' . number_format($product->ctr * 100, 2) . '%,' ?>
                            <?= 'Показов: ' . $product->impressionsTwoWeeks ?><br/>
                            <?= 'Конверсия: ' . number_format($product->conversion * 100, 3) . '%,' ?>
                            <?= 'Заказов: ' . $product->orders_count ?>
                            <?= 'Создан: ' . \common\helpers\SmartDateTimeFormatHelper::go($product->created_at); ?>
                            <?= 'Обновлен: ' .  \common\helpers\SmartDateTimeFormatHelper::go($product->updated_at); ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    <?php } ?>
</div>

<!-- Modal -->
<?php
/*\yii\bootstrap\Modal::begin([
    'header' => '<h3>Товар</h3>',
    'id' => 'modalProduct',
    'size' => 'modal-lg',
]);

echo "<div id='modalContent'></div>";

\yii\bootstrap\Modal::end();
*/?>