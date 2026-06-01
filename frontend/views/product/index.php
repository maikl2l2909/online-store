<?php
/* @var $this yii\web\View */
/* @var $product Product */
/* @var $reviews Review [] */
/* @var $productPhotos ProductPhoto */
/* @var $price float */
/* @var $oldPrice ProductController */

use backend\assets\UriJsAsset;
use common\components\cdek\CalculatePriceDeliveryCdek;
use common\helpers\SmartDateTimeFormatHelper;
use common\helpers\YoutubeHelper;
use common\models\Product;
use common\models\ProductPhoto;
use common\models\ProductSize;
use common\models\Review;
use frontend\assets\CookieAsset;
use frontend\assets\FrontendAsset;
use frontend\controllers\ProductController;
use himiklab\yii2\recaptcha\ReCaptcha;
use lesha724\youtubewidget\Youtube;
use yii\base\InvalidConfigException;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use common\models\Color;
use frontend\assets\ColorAsset;
use frontend\assets\ProductAsset;
use frontend\assets\ConversionAsset;
use yii\widgets\Breadcrumbs;
use frontend\assets\EkkoLightBoxAsset;

ProductAsset::register($this);
ConversionAsset::register($this);
ColorAsset::register($this);
EkkoLightBoxAsset::register($this);
UriJsAsset::register($this);

CookieAsset::register($this);
$this->registerJsFile(appendTimestamp('js/productMetric.js'), ['depends' => frontend\assets\FrontendAsset::class]);

$offerIdsYML = [];

$productColor = $product->getProductColors()->one() ? $product->getProductColors()->one()->id : null;
foreach ($product->productSizesList($product->id) as $sizeId => $size) {
    $offerIdsYML [] = (int)($product->id . $productColor . $sizeId);
}
$offerIdsYML = json_encode($offerIdsYML);

$registerJs = <<<JS
(window["rrApiOnReady"] = window["rrApiOnReady"] || []).push(function() {
    try{ rrApi.groupView({$offerIdsYML}); } catch(e) {}
});
JS;

$this->registerJs($registerJs, \yii\web\View::POS_BEGIN);

$this->registerJs('
$("#productsize-name input").on("click", function() {
  $("#add-product-to-cart").attr("onmousedown", "try { rrApi.addToBasket(' . $product->id . $productColor. '" + (this).value + ") } catch(e) {}")
});
');

$this->registerJs('
$(".youtubeBtn").on("click", function() {
    $(".pictureBlock").hide();
  $(".youtubeBlock").show();
});

$(".xzoom-thumbs a").on("click", function() {
        
    $(".youtube-video").each(function(){
        this.contentWindow.postMessage(\'{"event":"command","func":"pauseVideo","args":""}\', \'*\')
    });
    
    $(".youtubeBlock").hide();
    $(".pictureBlock").show();
});
');

// Если не задан в SEO-модуле
$this->title = $product->name . ' - в интернет-магазине Модная мода';
$defaultDescription = $product->name . ' - в интернет-магазине Модная мода';
$checkDb = true;
Yii::$app->seotools->setMeta([
    'title' => $this->title,
    'description' => $defaultDescription,
], false, $checkDb );

$breadcrumbs = $product->breadcrumbs();
foreach ($breadcrumbs as $breadcrumb) {
    $this->params['breadcrumbs'][] = ['label' => Yii::t('backend', $breadcrumb['label']), 'url' => [$breadcrumb['url'][0], 'slug' => $breadcrumb['url']['slug']]];
}
//$this->params['breadcrumbs'][] = $this->title;

$this->registerCssFile(appendTimestamp('/css/product-index.css'), [
    'depends' => FrontendAsset::class
]);

/* Open Graph Metadata */
$this->registerMetaTag(['property' => 'og:title', 'content' => $product->name]);
$this->registerMetaTag(['property' => 'og:description', 'content' => $product->description]);
$this->registerMetaTag(['property' => 'og:url', 'content' => Yii::$app->request->absoluteUrl]);
$oGImage = Yii::$app->glide->createSignedUrl([
    'glide/index',
    'path' => $productPhotos[0]['path'],
    'w' => 600,
    'h' => 900,
    'fit' => 'crop'
], true);
$this->registerMetaTag(['property' => 'og:image', 'content' => $oGImage]);
$this->registerMetaTag(['property' => 'product:brand', 'content' => $product->brand->name]);
$this->registerMetaTag(['property' => 'product:availability', 'content' => 'available for order']); //todo Значение content заменить на реальные данные
$this->registerMetaTag(['property' => 'product:condition', 'content' => 'new']);
$this->registerMetaTag(['property' => 'product:price:amount', 'content' => Yii::$app->formatter->asDecimal($price, 2)]);
$this->registerMetaTag(['property' => 'product:price:currency', 'content' => Yii::$app->formatter->currencyCode]);
$this->registerMetaTag(['property' => 'product:retailer_item_id', 'content' => $product->id]);
/* End Open Graph Metadata */
?>
<div class="product-index">

    <div class="mdc-layout-grid__inner">
        <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-12">
            <?php try {
                echo Breadcrumbs::widget([
                    'homeLink' => ['label' => 'Женщинам', 'url' => '/'],
                    'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
                ]);
            } catch (Exception $e) {
            } ?>
        </div>

        <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-5">
            <section id="magnific">
                <div class="row">
                    <div class="xzoom-container">
                        <?php if ($product->videos) { ?>

                            <div class="col-md-2 col-sm-3 youtube-thumbnail" style="float: left;">
                                <div class="youtube-thumbnail-image-wrapper">
                                    <?php // парсим ссылку на видео Youtube и извлекаем id видео, чтобы получить картинку превью
                                    $youtubeVideoID = (new YoutubeHelper())->getVideoId($product->getVideos()->one()->link);
                                    ?>
                                    <img class="youtubeBtn xactive" width="140" height="120" style="margin-bottom: 10px; cursor: pointer; height: 100%; max-width: unset" src="//img.youtube.com/vi/<?= $youtubeVideoID ?>/mqdefault.jpg">
                                </div>
                            </div>
                            <div class="col-md-10 col-sm-9 youtubeBlock" style="float: right;">
                                <?= Youtube::widget([
                                    'video'=>$product->getVideos()->one()->link,
                                    'iframeOptions'=>[ /*for container iframe*/
                                        'class'=>'youtube-video'
                                    ],
                                    'divOptions'=>[ /*for container div*/
                                        'class'=>'carousel-image youtube-video-div'
                                    ],
                                    'height'=>'600',
                                    'width'=>'400',
                                    'playerVars'=>[
                                        /*https://developers.google.com/youtube/player_parameters?playerVersion=HTML5&hl=ru#playerapiid*/
                                        /*	Значения: 0, 1 или 2. Значение по умолчанию: 1. Этот параметр определяет, будут ли отображаться элементы управления проигрывателем. При встраивании IFrame с загрузкой проигрывателя Flash он также определяет, когда элементы управления отображаются в проигрывателе и когда загружается проигрыватель:*/
                                        'controls' => 1,
                                        /*Значения: 0 или 1. Значение по умолчанию: 0. Определяет, начинается ли воспроизведение исходного видео сразу после загрузки проигрывателя.*/
                                        'autoplay' => 0,
                                        /*Значения: 0 или 1. Значение по умолчанию: 1. При значении 0 проигрыватель перед началом воспроизведения не выводит информацию о видео, такую как название и автор видео.*/
                                        'showinfo' => 0,
                                        /*Значение: положительное целое число. Если этот параметр определен, то проигрыватель начинает воспроизведение видео с указанной секунды. Обратите внимание, что, как и для функции seekTo, проигрыватель начинает воспроизведение с ключевого кадра, ближайшего к указанному значению. Это означает, что в некоторых случаях воспроизведение начнется в момент, предшествующий заданному времени (обычно не более чем на 2 секунды).*/
                                        'start'   => 0,
                                        /*Значение: положительное целое число. Этот параметр определяет время, измеряемое в секундах от начала видео, когда проигрыватель должен остановить воспроизведение видео. Обратите внимание на то, что время измеряется с начала видео, а не со значения параметра start или startSeconds, который используется в YouTube Player API для загрузки видео или его добавления в очередь воспроизведения.*/
                                        'end' => 0,
                                        /*Значения: 0 или 1. Значение по умолчанию: 0. Если значение равно 1, то одиночный проигрыватель будет воспроизводить видео по кругу, в бесконечном цикле. Проигрыватель плейлистов (или пользовательский проигрыватель) воспроизводит по кругу содержимое плейлиста.*/
                                        'loop ' => 0,
                                        /*тот параметр позволяет использовать проигрыватель YouTube, в котором не отображается логотип YouTube. Установите значение 1, чтобы логотип YouTube не отображался на панели управления. Небольшая текстовая метка YouTube будет отображаться в правом верхнем углу при наведении курсора на проигрыватель во время паузы*/
                                        'modestbranding'=>  1,
                                        /*Значения: 0 или 1. Значение по умолчанию 1 отображает кнопку полноэкранного режима. Значение 0 скрывает кнопку полноэкранного режима.*/
                                        'fs'=>1,
                                        /*Значения: 0 или 1. Значение по умолчанию: 1. Этот параметр определяет, будут ли воспроизводиться похожие видео после завершения показа исходного видео.*/
                                        'rel'=>0,
                                        'disablekb'=>0,
                                        'enablejsapi'=>1
                                    ],
                                ]); ?>
                            </div>
                        <?php } ?>

                        <div class="col-md-10 col-sm-9 pictureBlock" style="float:right; <?php if ($product->videos) { ?> display: none; <?php } ?>">
                            <?php if ($productPhotos[0]['image_width'] < 960 || $productPhotos[0]['image_height'] < 1200) {
                                $w = 600;
                                $h =  900;
                            } else {
                                $w = 1200;
                                $h =  1800;
                            } ?>
                            <img class="xzoom5" id="xzoom-magnific" src="<?= Yii::$app->glide->createSignedUrl([
                                'glide/index',
                                'path' => $productPhotos[0]['path'],
                                'w' => 600,
                                'h' => 900,
                                'fit' => 'crop'
                            ], true) ?>" xoriginal="<?= Yii::$app->glide->createSignedUrl([
                                'glide/index',
                                'path' => $productPhotos[0]['path'],
                                'w' => $w,
                                'h' => $h,
                                'fit' => 'crop'
                            ], true) ?>"  alt=""/>
                            <div class="image-caption">
                                <span style="font-size: 12px"><?php echo Yii::t('frontend', 'Roll over image to zoom') ?></span>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-3" style="float:left;">
                            <div class="xzoom-thumbs slick-vertical">
                                <?php  // Первый слайдер заполняем фотографиями цвета первой фотографии продукта
                                $firstColor  = $productPhotos[0]['color_id']; ?>
                                <? foreach ($productPhotos as $productPhoto) { ?>
                                    <?php if($productPhoto['color_id'] == $firstColor) : ?>
                                        <a href="<?= Yii::$app->glide->createSignedUrl([
                                            'glide/index',
                                            'path' => $productPhoto['path'],
                                            'w' => 600,
                                            'h' => 900,
                                            'fit' => 'crop'
                                        ], true) ?>" data-gallery="product-gallery" data-toggle="lightboxGallery">
                                            <img class="xzoom-gallery5" src="<?= Yii::$app->glide->createSignedUrl([
                                                'glide/index',
                                                'path' => $productPhoto['path'],
                                                'w' => 160,
                                                'h' => 240,
                                                'fit' => 'crop'
                                            ], true) ?>"  xpreview="<?= Yii::$app->glide->createSignedUrl([
                                                'glide/index',
                                                'path' => $productPhoto['path'],
                                                'w' => 600,
                                                'h' => 900,
                                                'fit' => 'crop'
                                            ], true) ?>" title="The description goes here" alt="">
                                        </a>
                                    <?php endif; } ?>
                            </div>

                            <div id="color_photos" style="display: none">
                                <?php foreach ($productPhotos as $productPhoto) { ?>
                                    <a href="<?php try {
                                        echo Yii::$app->glide->createSignedUrl([
                                            'glide/index',
                                            'path' => $productPhoto['path'],
                                            'w' => 600,
                                            'h' => 900,
                                            'fit' => 'crop'
                                        ], true);
                                    } catch (InvalidConfigException $e) {
                                    } ?>" class="color_<?php if ($productPhoto['color_id']) {echo $productPhoto['color_id'];} else {echo '0';}?>">
                                        <img class="xzoom-gallery5" src="<?php try {
                                            echo Yii::$app->glide->createSignedUrl([
                                                'glide/index',
                                                'path' => $productPhoto['path'],
                                                'w' => 160,
                                                'h' => 240,
                                                'fit' => 'crop'
                                            ], true);
                                        } catch (InvalidConfigException $e) {
                                        } ?>" xpreview="<?php try {
                                            echo Yii::$app->glide->createSignedUrl([
                                                'glide/index',
                                                'path' => $productPhoto['path'],
                                                'w' => 600,
                                                'h' => 900,
                                                'fit' => 'crop'
                                            ], true);
                                        } catch (InvalidConfigException $e) {
                                        } ?>" title="The description goes here" alt="">
                                    </a>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-7">
            <?php $form = ActiveForm::begin(['action' => Url::to(['cart/add-to-cart', 'id' => $product->id]), 'method' => 'post']); ?>
            <input type="hidden" name="id" value="<?= $product->id; ?>"/>
            <?php
            $model = new ProductSize();
            echo $form->field($model, 'product_id')->hiddenInput(['value' => $product->id])->label(false);
            ?>
            <div class="productContainer">
                <div class="productContainerDouble">
                    <div id="titleBlock">
                        <div>
                            <?= Html::a($product->brand->name, ['brand/index', 'slug' => $product->brand->slug]); ?>
                        </div>
                        <div>
                            <div>
                                <h1 id="title">
                                    <span id="productTitle"><?php echo $product->name ?></span>
                                </h1>
                            </div>
                            <?php if (!empty($reviews)) { ?>
                                <div id="averageCustomerReviews">
                                    <a id="acrCustomerWriteReviewLink" href="#review">
                                        <span id="acrCustomerWriteReviewText"><?= Yii::t('frontend', 'Reviews') ?></span>
                                    </a>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                    <br>

                    <?php $notClothesStatus = empty($product->category->productType->productTypeSizes);

                        if ($product->status === STATUS_ACTIVE &&
                            $product->brand->status === STATUS_ACTIVE &&
                            (!empty($model->productSizesList($product->id)) || $notClothesStatus) &&
                            $product->vendor->status === STATUS_ACTIVE ) { ?>
                        <div id="price" class="price-container">
                            <?php if ($oldPrice) { ?>
                                <span class="price-without-discount"><?php echo Yii::$app->formatter->asCurrency($oldPrice) ?></span>
                                <br/>
                                <span><?php echo Yii::t('frontend', 'Price Discount') ?>: </span>
                            <?php } ?>
                            <span class="price mdc-typography--headline5"><?php echo Yii::$app->formatter->asCurrency($price) ?></span>
                        </div>

                        <?php if ($product->under_order_status) { ?>
                            <div style="color:#ff9f00;">Отшивается под заказ. <?= $product->under_order_description ?></div>
                            <br>
                        <?php } ?>

                        <?php if (!$notClothesStatus) { ?>
                            <?php // класс sizes-container не убирать! используется в store.js ?>
                            <div class="sizes-container" id="twisterContainer" style="position: relative">
                                <div id="variation_size_name">
                                    <div class="mdc-typography--subtitle2" style="display: inline-block">Выберите размер</div>
                                    <span class="text-beside-button" style="float: right">
                                <a id="size-chart-url" href="#" data-toggle="modal" data-target="#sizeModal"><?= Yii::t('common', 'Size chart') ?></a>
                            </span>
                                    <?php echo $form->field($model, 'name')->radioList($model->productSizesList($product->id),
                                        [
                                            'prompt' => 'Выбрать',
                                            'class' => 'product-size-list radio-group',
                                            'item' => function ($index, $label, $name, $checked, $value) {
                                                return
                                                    '<label class="sizeContainer__item">' . Html::radio($name, $checked, ['value' => $value, 'class' => 'project-status-btn']) . $label . '</label>';
                                            },
                                        ])->label(false) ?>
                                </div>
                            </div>
                        <?php } ?>
                    <?php } else { ?>
                        <div id="price">
                            <span class="price"><?= Yii::t('frontend', 'Is out of stock') ?></span>
                        </div><br>
                    <?php } ?>

                    <div class="product-about">
                        <div class="attribute-list">
                            <ul class="list-unstyled">
                                <li>
                                    <span class="attribute-list__name"><?php echo Yii::t('frontend', 'Product Sku')?>:</span>
                                    <span class="attribute-list__value"><?php echo $product->sku; ?></span>
                                </li>
                                <?php foreach ($attributes as $name => $value) { ?>
                                    <li>
                                        <span class="attribute-list__name"><?php echo $name; ?>:</span>
                                        <span class="attribute-list__value"><?php echo $value; ?></span>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>

                        <div class="product-about__description" style="margin-top: 16px">
                            <h2 class="mdc-typography--headline6">Описание</h2>
                            <div class="mdc-typography--body2"><?php echo Yii::$app->formatter->asNtext($product->description); ?></div>
                            <div style="display: flex; align-items: baseline;">
                                <h3 class="mdc-typography--subtitle2">Производитель:</h3>
                                <span style="margin-left: 8px"><?php echo $product->getVendor()->one()->name ?> (Беларусь)</span>
                            </div>
                        </div>
                    </div>

                    <!--<div id="hero-quick-promo-grid">
                        <hr>
                        <div>
                            <div style="text-align: center; margin-bottom: 16px;">
                                <h5 style="font-size: 15px; font-weight: 400;">Смотрите также</h5>
                            </div>

                            <div style="text-align: center; display: -webkit-flex; display: flex; -webkit-justify-content: space-around; justify-content: space-around; -webkit-flex-wrap: nowrap; flex-wrap: nowrap; ">
                                <?php /*foreach($randomProducts as $randomProduct) { */?>
                                    <div style="width: 1%; min-width: 80px">
                                        <a href="<?/*= \yii\helpers\Url::toRoute(['product/index', 'categoryPath' => $product->getCategoryPath(), 'slug' => $randomProduct->slug]) */?>">
                                            <img src="<?/*= Yii::$app->glide->createSignedUrl([
                                                'glide/index',
                                                'path' => $randomProduct->photos[0]['path'],
                                                'w' => 80,
                                                'h' => 120,
                                                'fit' => 'crop'
                                            ], true) */?>" align="left", alt="<?/*= $randomProduct->name */?>">
                                        </a>
                                        <br clear="all">
                                        <a href="<?/*= \yii\helpers\Url::toRoute(['product/index', 'categoryPath' => $product->getCategoryPath(), 'slug' => $randomProduct->slug]) */?>"><?/*= $randomProduct->brand->name */?></a>
                                        <span class="price"><?/*= Yii::$app->formatter->asCurrency($randomProduct->getFinalPrice(Yii::$app->currencyRate, Yii::$app->priceType)) */?></span>
                                    </div>
                                <?/* } */?>
                            </div>
                        </div>
                    </div>-->
                </div>
                <?php if ($product->status === STATUS_ACTIVE || !Yii::$app->user->isGuest) { ?>
                    <div class="productContainerPanel">
                        <?php /* ?>
                    <div id="tell-a-friend">
                        <a class="email" title="Share via e-mail" href="#">
                            <i class="fa fa-envelope-o" aria-hidden="true"></i>
                        </a>
                        <a id="facebook" title="Share on Facebook" href="#">
                            <i class="fa fa-facebook-official" aria-hidden="true" aria-label="Facebook"></i>
                        </a>
                        <a id="twitter" title="Share on Twitter" href="#">
                            <i class="fa fa-twitter" aria-hidden="true" aria-label="Twitter"></i>
                        </a>
                    </div>
                    <?php */ ?>

                        <?php
                        if ($product->brand->prepayment)
                            echo '<div id="size-chart-url" class="prepayment">Заказ осуществляется по 100% предоплате!</div>';
                        ?>

                        <div class="buybox" style="margin-bottom: 18px!important;">

                            <div style="position: unset;">
                                <div class='notifications' id="notifications"></div>
                                <div class="box-inner">
                                    <?php if ($product->status === STATUS_ACTIVE && $product->brand->status === STATUS_ACTIVE && $product->vendor->status === STATUS_ACTIVE) { ?>
                                        <div class="button-stack">
                                            <span class="btn-add-to-cart btn-active">
                                                <?php /* Если поставщик панда или тефии стиль (110, 10 ids) - то добавляем счётчик */
                                                $reachGoalVip = ($product->vendor_id == 10 || $product->vendor_id == 110) ? "yaCounter45800370.reachGoal('ADD_TO_CART_VIP-PRODUCT');" : ''; ?>
                                                <button onmousedown="try { rrApi.addToBasket(<?= $product->id ?>) } catch(e) {}"
                                                        onclick="goog_report_conversion('#');ga('send', 'event', 'Button', 'Push', 'add_to_cart');yaCounter45800370.reachGoal('add_to_cart_goal');<?= $reachGoalVip ?>return true;"
                                                        class="mdc-button mdc-button--raised"
                                                        style="background-color: rgb(255, 159, 0); width: 100%; height: 48px"
                                                        id="add-product-to-cart">
                                                    <?php echo Yii::t('frontend', 'Add to Cart') ?>
                                                </button>
                                            </span>
                                            <span class="btn-go-to-cart">
                                                <a class="mdc-button mdc-button--raised"
                                                   style="background-color: rgb(255, 159, 0); width: 100%; height: 48px"
                                                   href="<?php echo Url::to(['cart/index']) ?>">Перейти в корзину</a>
                                            </span>
                                        </div>
                                    <?php } else { ?>
                                        <div class="button-stack" style="cursor: not-allowed;">
                                            <span class="bt2n">
                                                <span class="button-inner-not-active" disabled="disabled">
                                                    <button class="add-to-cart-button button-text" style="cursor: not-allowed;" disabled="disabled">
                                                        <i class="fas fa-shopping-cart"></i><?php echo Yii::t('frontend', 'Add to Cart') ?>
                                                    </button>
                                                </span>
                                            </span>
                                        </div>
                                    <?php } ?>

                                    <?php if ($product->status === STATUS_ACTIVE && !Yii::$app->user->isGuest) {
                                        echo '<br>';
                                    } ?>

                                    <?php
                                    // Кнопка добавить в избранное
                                    if (!Yii::$app->user->isGuest) {
                                        $userId = Yii::$app->user->id;
                                        $productId = $product->id;
                                        $isAddFav = $product->isAddFav($userId, $productId); ?>

                                        <div id="wishlistButtonStack">
                                            <button name="add-to-favorites"
                                                    class="btn btn-default"
                                                    style="width:100%; font-size:13px;"
                                                    data-user_id="<?= $userId ?>"
                                                    data-product_id="<?= $productId ?>"
                                                    data-translate-add="<?= Yii::t('frontend', 'Add to favorites'); ?>"
                                                    data-translate-delete="<?= Yii::t('frontend', 'Remove from favorites'); ?>"
                                                    data-action="<?= ($isAddFav) ? 'delete-favorite' : 'add-favorite'; ?>">
                                                <?php if ($isAddFav) { ?>
                                                    <i style="color: orange;" class="fa fa-star"></i>
                                                    <?= Yii::t('frontend', 'Remove from favorites'); ?>
                                                <?php } else { ?>
                                                    <i style="color: gray;" class="fa fa-star-o"></i>
                                                    <?= Yii::t('frontend', 'Add to favorites'); ?>
                                                <?php } ?>
                                            </button>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>

                        </div>

                        <?php /*======= СТОИМОСТЬ ДОСТАВКИ ====================================================*/
                        try {
                        // Получаем из cookie данные о выбранном/автоопределённом городе в системе DaData
                        $cityData = json_decode(Yii::$app->request->cookies->getValue('city-data', (isset($_COOKIE['city-data']))? $_COOKIE['city-data']: 'city-data'));

                        if ($cityData) {
                            $cityName = urldecode($cityData->cityName ?? '');
                            $countryName = urldecode($cityData->countryName ?? '');
                            $regionName = urldecode($cityData->region ?? '');
                            $postalCode = $cityData->postalCode ?? '';

                            /**
                             * @var $calc CalculatePriceDeliveryCdek
                             */
                            $calc = Yii::$app->cdek;

                            /*===== Определяем город выбранный/автоопределённый сервисом DaData в системе CDEK ====*/
                            $successFindCity = $calc::cityList($cityName, $countryName, $regionName);

                            // устанавливаем город-получатель
                            if (isset($successFindCity) && $successFindCity->cityCode) { // если смогли определить город в cdek
                                $calc->setReceiverCityId($successFindCity->cityCode);
                            } elseif ($postalCode) {
                                $calc->setReceiverCityPostCode($postalCode); // используем индекс города, определённый DaData
                            }

                            $currencyRateRUB = \common\models\ExchangeRate::findOne(['code' => 'RUB'])->value ?? null;
                            $priceTypeRUB = $product->getFinalPriceWithDiscount($currencyRateRUB, Yii::$app->priceType);
                            $oldPriceTypeRUB = $product->getFinalPriceWithoutDiscount($currencyRateRUB, Yii::$app->priceType);

                            // устанавливаем цену товара для расчёта страховки
                            $calc->setServiceInsurancePrice($priceTypeRUB ? $priceTypeRUB : $oldPriceTypeRUB);

                            $calc->setTariffId(CalculatePriceDeliveryCdek::IM_TARIFF_C_C_ID);
                            $calc->calculate() ? $resultStock = $calc->getResult() : $resultStock = $calc->getError();

                            $calc->setTariffId(CalculatePriceDeliveryCdek::IM_TARIFF_C_D_ID);
                            $calc->calculate() ? $resultDoor = $calc->getResult() : $resultDoor = $calc->getError(); ?>

                            <?php if (isset($resultStock['result']) || isset($resultDoor['result'])) { ?>
                                <?php
                                $additional_days_min = Yii::$app->keyStorage->get('additional_days_min_for_delivery_cdek');
                                $additional_days_max = Yii::$app->keyStorage->get('additional_days_max_for_delivery_cdek');
                                ?>
                                <div class="shippings" style="padding: 10px">
                                    <style>
                                        .shippings a {
                                            color: #00ABB8;
                                            border-bottom: 1px dashed #00ABB8;
                                        }
                                        ul {
                                            padding-left: 30px;
                                        }
                                    </style>
                                    <div class="mdc-typography mdc-typography--subtitle2">Доставка почтой России</div>
                                    <ul>
                                        <li>
                                            <div class="mdc-typography">Стоимость доставки до отделения &#8212; от <b>194 &#8381</b>.</div>
                                        </li>
                                    </ul>
                                    <br>

                                    <div class="mdc-typography mdc-typography--subtitle2">Доставка CDEK г. <?= $cityName ?></div>
                                    <ul>
                                        <?php if (isset($resultDoor['result'])) { ?>
                                            <li>
                                                <?php
                                                $minDate = (new DateTime($resultDoor['result']['deliveryDateMin']))->modify("+ $additional_days_min days");
                                                $maxDate = (new DateTime($resultDoor['result']['deliveryDateMax']))->modify("+ $additional_days_max days");
                                                ?>
                                                <div>По адресу курьером —</div>
                                                <div style="font-size: 0.8em; font-style: italic">
                                                    <?= "Будет доставлено между <br/>" .
                                                    ($minDate->format('m') == $maxDate->format('m') ?
                                                        "{$minDate->format('d')} — {$maxDate->format('d')} " . \Yii::$app->formatter->asDate($maxDate->format('Y-m-d'), 'php:F') :
                                                        $minDate->format('d') . " " . \Yii::$app->formatter->asDate($minDate->format('Y-m-d'), 'php:F') . " — " .
                                                        $maxDate->format('d') . " " . \Yii::$app->formatter->asDate($maxDate->format('Y-m-d'), 'php:F'))
                                                    ?>
                                                </div>
                                                <div>
                                                    <b>
                                                        <?= $resultDoor['result']['price'] - Yii::$app->keyStorage->get('shipping_compensation_cdek') . ' &#8381;' // . $resultDoor['result']['currency'] ?>
                                                    </b>
                                                </div>
                                            </li>
                                        <?php } ?>

                                        <?php if (isset($resultStock['result'])) { ?>
                                            <li>
                                                <?php
                                                $minDate = (new DateTime($resultStock['result']['deliveryDateMin']))->modify("+ $additional_days_min days");
                                                $maxDate = (new DateTime($resultStock['result']['deliveryDateMax']))->modify("+ $additional_days_max days");
                                                ?>
                                                <div>В пункт выдачи заказов —</div>
                                                <div style="font-size: 0.8em; font-style: italic">
                                                    <?= "Будет доставлено между <br/>" .
                                                    ($minDate->format('m') == $maxDate->format('m') ?
                                                        "{$minDate->format('d')} — {$maxDate->format('d')} " . \Yii::$app->formatter->asDate($maxDate->format('Y-m-d'), 'php:F') :
                                                        $minDate->format('d') . " " . \Yii::$app->formatter->asDate($minDate->format('Y-m-d'), 'php:F') . " — " .
                                                        $maxDate->format('d') . " " . \Yii::$app->formatter->asDate($maxDate->format('Y-m-d'), 'php:F'))
                                                    ?>
                                                </div>
                                                <div>
                                                    <b>
                                                        <?= $resultStock['result']['price'] - Yii::$app->keyStorage->get('shipping_compensation_cdek') . ' &#8381;' // . $resultStock['result']['currency'] ?>
                                                    </b>
                                                </div>
                                            </li>
                                        <?php } ?>
                                    </ul>
                                </div>
                            <?php }
                        }
                        } catch (Exception $exception) {

                        }  /*========= конец блока СТОИМОСТЬ ДОСТАВКИ  ===================================*/ ?>

                        <!--<div class="shippings">
                            <ul>
                                <li><a href="#">Курьером</a> по Москве <br>
                                    послезавтра <b>149 &#8381;</b>
                                </li>
                                <li style="/* display:none; */"><a href="#" onclick="getInfo('pickup');dataLayer.push({event: 'otherEvents', action: 'infoPopup', label: 'pickup'});return false;">
                                        Самовывоз                                                         </a> м.Полежаевская <br>завтра <b>Бесплатно<br></b>
                                </li>
                                <li><a href="#" onclick="getInfo('box');dataLayer.push({event: 'otherEvents', action: 'infoPopup', label: 'box'});return false;">Доставка почтой</a><br>
                                    <b>149 <span class="rubsign"></span> </b>

                                </li>
                                <li class="flippost">Экспресс-доставка от<br>
                                    <b>1229 руб.</b>

                                </li>
                                <li class="boxbery"> Доставка в
                                    <a href="#" class="city_pull" data-city="Brest" onclick="getInfo('boxberry');dataLayer.push({event: 'otherEvents', action: 'infoPopup', label: 'boxberry'});return false;">
                                        пункт выдачи
                                    </a> в Brest                                            от  <b>319 руб.</b>
                                </li>
                                <li class="no-mobile"><a href="javascript:void(0);" class="altasib_geobase_link_city">Выбрать другой город</a></li>
                            </ul>
                        </div>-->


                        <?php
                        $parseUrlData = explode(".", parse_url(Url::base(true), PHP_URL_HOST));
                        $topLevelDomain = end($parseUrlData); // by/ru/com
                        if (urldecode($cityData->countryName) == 'Беларусь' && $topLevelDomain == 'by') { ?>
                            <div class="PaymentCardShowHelpBlock">
                                <p>Этот товар можно оплатить карточками рассрочки:</p>
                                <img src="/img/cashalot.jpg" width="30%" alt="">
                                <img src="/img/fun.png" width="30%" alt="">
                                <img src="/img/magnit.png" width="30%" alt="Магнит">
                                <img src="/img/pokupok.png" width="30%" alt="Карта покупок">
                                <img src="/img/mmbank.jpg" width="30%" alt="">
                                <img src="/img/cards_master_halva_chip.png" width="30%" alt="">
                            </div>
                        <?php } ?>

                        <?php if (Yii::$app->user->can('administrator') || Yii::$app->user->can('manager')) { ?>
                            <br>
                            <div class="box-inner">
                                <a style="width:100%; white-space:unset; color: #72afd2; font-size: 13px;" target="blank" href=<?= Yii::$app->urlManagerBackend->createUrl(['product/view', 'id'=>$product->id]) ?>>
                                    Ссылка на карточку товара в backend
                                </a>
                            </div>

                            <br>
                            <div class="caption-admin-ctr">
                                <?= 'Создан: ' . SmartDateTimeFormatHelper::go($product->created_at); ?>
                                <?= 'Обновлен: ' .  SmartDateTimeFormatHelper::go($product->updated_at); ?>
                            </div>
                        <?php } ?>

                    </div>
                <?php } ?>
            </div>
            <?php ActiveForm::end(); ?>
        </div>

    </div>

    <!-- всплывающее окно таблицы размеров -->
    <!-- Modal -->
    <div class="modal fade" id="sizeModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="myModalLabel"><?= Yii::t('common', 'Size chart'); ?></h4>
                </div>
                <div class="modal-body">
                    <table id="size-chart-table-1" class="a-bordered">
                        <tbody>
                        <tr>
                            <th class="a-align-center">
                                <?= Yii::t('common', 'Size'); ?>
                                <br>
                            </th>
                            <th class="a-align-center">
                                <?= Yii::t('common', 'Chest (cm)'); ?>
                                <br>
                            </th>
                            <th class="a-align-center">
                                <?= Yii::t('common', 'Hips (cm)'); ?>
                                <br>
                            </th>
                        </tr>
                        <?php foreach ($model->productSizeAttributeList($product->id) as $productSize) { ?>
                            <tr>
                                <td>
                                    <span class="a-nowrap"><?= $productSize['value'] ?></span>
                                </td>
                                <td>
                                    <span class="a-nowrap"><?= $productSize['chest'] ?></span>
                                </td>
                                <td>
                                    <span class="a-nowrap"><?= $productSize['hips'] ?></span>
                                </td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <h2 class="mdc-typography mdc-typography--headline6 col-md-12">Ещё <?= mb_strtolower($breadcrumbs[0]['label']) . ' ' . $product->brand->name ?></h2>
        <?php echo $this->render('related-products', [
            'numSlider' => 1,
            'otherProducts' => $otherProductsOfBrandAndCategory,
            'categoriesArray' => $categoriesArray,
        ])
        ?>
    </div>
    <div class="col-md-12">
        <h2 class="mdc-typography mdc-typography--headline6 col-md-12">Ещё <?= mb_strtolower($breadcrumbs[0]['label']) ?></h2>
        <?php echo $this->render('related-products', [
            'numSlider' => 2,
            'otherProducts' => $otherProductsOfCategory,
            'categoriesArray' => $categoriesArray
        ])
        ?>
    </div>
    <div class="col-md-12">
        <h2 class="mdc-typography mdc-typography--headline6 col-md-12">Ещё модели <?= $product->brand->name ?></h2>
        <?php echo $this->render('related-products', [
            'numSlider' => 3,
            'otherProducts' => $otherProductsOfBrand,
            'categoriesArray' => $categoriesArray,
        ])
        ?>
    </div>
</div>

<div class="mdc-layout-grid__inner col-md-12">
    <?php /* ОТЗЫВЫ */ ?>
    <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-12" id="review">
        <?php if (!Yii::$app->user->isGuest) { ?>

            <?php if (Yii::$app->session->hasFlash('reviewFormSubmitted')) { ?>
                <div class="alert alert-success">Ваш отзыв отправлен на модерацию</div>
            <?php } else { ?>
                <div class="clearfix"></div>
                <h1><?= Yii::t('frontend', 'Create Review')?></h1>
                <?php $form = ActiveForm::begin([
                    //'options' => ['data' => ['pjax' => true]],
                    'action' =>['product/index' , 'categoryPath' => $product->getCategoryPath(), 'slug' => $product->slug],
                    'method' => 'POST',
                    'id' => 'review-form'
                ]); ?>

                <?= $form->field($reviewModel, 'product_id')->hiddenInput(['value' => $product->id])->label(false) ?>

                <?= $form->field($reviewModel, 'user_id')->hiddenInput(['value' => Yii::$app->user->id])->label(false) ?>

                <?php
                // не используйте ->hiddeninput(...) для передачи
                // пользовательских данных, их можно подменить. с одной строны
                // решение лёгкое, не нужно париться, а с другой — небезопасное
                ?>

                <?= $form->field($reviewModel, 'phone')/*реально не нужна маска?*/ ?>

                <?= $form->field($reviewModel, 'review')->textarea(['rows' => 6]) ?>

                <?= $form->field($reviewModel, 'reCaptcha')
                    ->widget(ReCaptcha::class, [
                        'size' => ReCaptcha::SIZE_INVISIBLE,
                    ])
                    ->label(false); ?>

                <div class="form-group">
                    <?= Html::submitButton(Yii::t('backend', 'Create'),
                        ['class' => 'mdc-button mdc-button--unelevated']) ?>
                </div>

                <?php ActiveForm::end(); ?>

            <? } ?>

        <? } ?>
    </div>

    <div class="mdc-layout-grid__cell mdc-layout-grid__cell--span-9">
        <h2 class="mdc-typography mdc-typography--headline6"><?= Yii::t('frontend', 'Reviews') ?></h2>
        <?php if (!empty($reviews)) {
            echo $this->render('_reviews', ['reviews' => $reviews]);
        } else {
            echo '<p>Нет отзывов</p>';
        } ?>
    </div>
</div>