<?php
\frontend\assets\RelatedProductsAsset::register($this);
use yii\helpers\Url; ?>

<div id="carousel_<?=$numSlider?>" data-type="multi" class="carousel slide" data-ride="carousel" data-interval="false">
    <div class="container carousel-inner no-padding">

        <?php foreach($otherProducts as $key => $product) { ?>
            <?php $priceWithoutDiscount = $product->getFinalPriceWithoutDiscount(Yii::$app->currencyRate, Yii::$app->priceType);?>
            <div class="carousel-item <?php if($key == 0) {echo ' active';}?>">
                <div class="carousel-col">
                    <a href=<?= Url::to(['/product/index', 'slug' => $product->slug, 'categoryPath' => \common\helpers\CategoryHelper::getCategoryPath($product->category_id, $categoriesArray)]); ?>>
                                                            <img class="img-responsive" alt="<?=$product->name?>" src="<?= Yii::$app->glide->createSignedUrl([
                                                                'glide/index',
                                                                'path' => (!empty($product->productPhotos[0]['path'])) ? $product->productPhotos[0]['path'] : '',
                                                                'w' => 210,
                                                                'h' => 316,
                                                                'fit' => 'crop',
                                                                'q' => 85,
                                                            ], true) ?>">
                        <div>
                            <div class="brand-logo">
                                <span class="brand-logo__inner" style=""><?php echo $product->brand->name ?></span>
                            </div>
                            <div class="related-name"><?=$product->name;?></div>
                            <div class="caption-sku">
                                <span><?php echo Yii::t('frontend', 'Product Sku'); ?>: <?php echo $product->sku?></span>
                            </div>

                            <?php
                            $priceWithoutDiscount = $product->getFinalPriceWithoutDiscount(Yii::$app->currencyRate, Yii::$app->priceType);
                            $priceWithDiscount    = $product->getFinalPriceWithDiscount(Yii::$app->currencyRate, Yii::$app->priceType);
                             if (!$priceWithDiscount) { ?>
                                    <span class="related-price"><?php echo \Yii::$app->formatter->asCurrency($priceWithoutDiscount) ?></span>
                            <?php } else { ?>
                                    <span class="related-price"><?php echo \Yii::$app->formatter->asCurrency($priceWithDiscount) ?></span>
                                    <span class="related-price discount"><?php echo \Yii::$app->formatter->asCurrency($priceWithoutDiscount) ?></span>
                             <?php } ?>

                        </div>

                    </a>
                </div>
            </div>
        <?php } ?>

    </div>

    <!-- Controls -->
    <div class="left carousel-control">
        <a href="#carousel_<?=$numSlider?>" role="button" data-slide="prev">
            <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </a>
    </div>
    <div class="right carousel-control">
        <a href="#carousel_<?=$numSlider?>" role="button" data-slide="next">
            <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
        </a>
    </div>
</div>