<?php
use yii\helpers\Html;
use yii\helpers\Url;
\frontend\assets\RelatedProductsAsset::register($this);
?>
<div class="container">
    <div class="row">
        <div class="col-xs-11 col-md-10 col-centered">

            <div id="carousel_<?=$numSlider?>" class="carousel slide" data-ride="carousel" data-type="multi" data-interval="4000">
                <div class="carousel-inner">
                    <?php $i = 0;?>

                    <?php foreach($otherProducts as $product) { ?>
                        <?php $priceWithoutDiscount = $product->getFinalPriceWithoutDiscount(Yii::$app->currencyRate, Yii::$app->priceType);?>
                        <div class="item <?php if($i == 0) {echo ' active';}?>">
                            <div class="carousel-col">
                                <a href=<?= Url::to(['/product/index', 'slug' => $product->slug]); ?>>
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

                                        <div class="related-name">
                                            <span class="caption-product-name">
                                                <?php
                                                $productName = $product->name;
                                                if(mb_strlen($productName) > 15)
                                                {
                                                    $productName = mb_substr($productName, 0, 15);
                                                    $productName = mb_substr($productName, 0, mb_strrpos($productName, ' '));
                                                    $productName = $productName .'...';
                                                }
                                                echo $productName;
                                                ?>
                                            </span>
                                        </div>
                                        <div class="caption-sku">
                                                <span><?php echo Yii::t('frontend', 'Product Sku'); ?>:
                                                    <?php
                                                    $productSku = $product->sku;
                                                    if(mb_strlen($productName) > 6)
                                                    {
                                                        $productSku = mb_substr($productSku, 0, 6);
                                                    }
                                                    echo $productSku;
                                                    ?>
                                                </span>
                                        </div>
                                        <span class="related-price"><?=Yii::$app->formatter->asCurrency($priceWithoutDiscount)?></span>
                                    </div>

                                </a>
                            </div>
                        </div>
                        <?php $i++;?>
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

        </div>
    </div>
</div>