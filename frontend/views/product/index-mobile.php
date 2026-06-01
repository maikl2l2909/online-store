<?php
/**
 * @var $this yii\web\View
 * @var $price ProductController
 * @var $oldPrice ProductController
 * @var $product Product
 */


use common\models\Product;
use common\models\ProductSize;
use drmabuse\slick\SlickWidget;
use frontend\assets\FrontendAsset;
use frontend\controllers\ProductController;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use common\models\Color;
use frontend\assets\ColorAsset;
use frontend\assets\ProductAsset;
use frontend\assets\ConversionAsset;
use yii\widgets\Breadcrumbs;

ProductAsset::register($this);
ConversionAsset::register($this);
ColorAsset::register($this);
$this->registerAssetBundle('frontend\assets\SlickAsset');

$registerJs = <<<JS
(window["rrApiOnReady"] = window["rrApiOnReady"] || []).push(function() {
    try{ rrApi.view({$product->id}); } catch(e) {}
});
JS;

$this->registerJs($registerJs, \yii\web\View::POS_BEGIN);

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

$model = new ProductSize();

$this->registerCssFile(appendTimestamp('/css/product-index-mobile.css'), [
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
<?php echo Breadcrumbs::widget([
    'homeLink' => ['label' => 'Женщинам', 'url' => '/'],
    'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
]) ?>
<div class="row" style="background-color: #fff;">
    <div class="col-md-4" style="padding: 0;">
        <!-- СЛАЙДЕР -->
        <?php SlickWidget::widget([
            'container' => '.single-item',
            'settings'  => [
                'slick' => [
                    'dots' => true,
                    'infinite' =>  true,
                    'slidesToShow' => 1,
                    'centerMode' => true,
                    'centerPadding' => 600,
                    'variableWidth' => true,
                    // 'onBeforeChange' => new \yii\web\JsExpression('function(){}'),
                    // 'onAfterChange' => new \yii\web\JsExpression('function(){console.debug(this);}'),
                     'responsive' => [
                        [
                            'breakpoint'=> 768,
                            'settings'=> [
                                'arrows'=> false,
                                'centerMode'=> true,
                                'centerPadding'=> 40,
                                'slidesToShow'=> 1
                            ]
                        ]
                    ],
                ],
                // 'slickGoTo' => 3,
            ]
        ]) ?>

        <div class="slider single-item slider-phone">
            <?php foreach ($productPhotos as $productPhoto) { ?>
                <div>
                    <img src="<?php echo Yii::$app->glide->createSignedUrl([
                        'glide/index',
                        'path' => $productPhoto['path'],
                        'w'    => 425,
                        'h'    => 640,
                    ], true) ?>">
                </div>
            <?php } ?>
        </div>
        <!-- /СЛАЙДЕР -->
    </div>

    <div class="mdc-layout-grid">

        <div class="brand-price-container">
            <?php /* БРЕНД */ ?>
            <div id="titleBlock">
                <div class="mdc-typography--body2">
                    <?= Html::a($product->brand->name, ['brand/index', 'slug' => $product->brand->slug]); ?>
                </div>
            </div>

            <?php /* ЦЕНА */ ?>
            <?php $notClothesStatus = empty($product->category->productType->productTypeSizes); ?>
            <?php if ($product->status === STATUS_ACTIVE &&
                $product->brand->status === STATUS_ACTIVE &&
                (!empty($model->productSizesList($product->id)) || $notClothesStatus) &&
                $product->vendor->status === STATUS_ACTIVE) { ?>
                <div id="price" class="price-container">
                    <?php if ($oldPrice) { ?>
                        <span><?php echo Yii::t('frontend', 'Price') ?>: </span>
                        <span class="price-without-discount"><?php echo Yii::$app->formatter->asCurrency($oldPrice) ?></span><br/>
                        <span><?php echo Yii::t('frontend', 'Price Discount') ?>: </span>
                    <?php } ?>
                    <span class="price mdc-typography--headline5"><?php echo Yii::$app->formatter->asCurrency($price) ?></span>
                </div>
            <?php } ?>
        </div>

        <h1 id="title" class="mdc-typography--headline5">
            <span id="productTitle"><?php echo $product->name ?></span>
        </h1>

    </div>

    <div class="col-md-8 cart-box">
        <?php $form = ActiveForm::begin(['action' => Url::to(['cart/add-to-cart', 'id' => $product->id]), 'method' => 'post']); ?>
        <input type="hidden" name="id" value="<?= $product->id; ?>"/>
        <?php echo $form->field($model, 'product_id')->hiddenInput(['value' => $product->id])->label(false) ?>
        <div class="productContainer">
            <div class="productContainerDouble">

                <?php if ($product->status === STATUS_ACTIVE &&
                    $product->brand->status === STATUS_ACTIVE &&
                    (!empty($model->productSizesList($product->id)) || $notClothesStatus)
                    && $product->vendor->status === STATUS_ACTIVE) { ?>

                    <?php if ($product->under_order_status) { ?>
                        <div style="color:#ff9f00;">Отшивается под заказ. <?= $product->under_order_description ?></div>
                        <br>
                    <?php } ?>

                    <?php if (!$notClothesStatus) { ?>
                    <div id="twisterContainer" style="position: relative">
                        <div id="variation_size_name">
                            <div style="display: inline-block">
                                <label class="mdc-typography--subtitle2">Выберите размер</label>
                            </div>
                            <span class="text-beside-button" style="float: right">
                                <a id="size-chart-url" href="#" data-toggle="modal" data-target="#sizeModal"><?= Yii::t('common', 'Size chart'); ?></a>
                            </span>
                            <?php echo $form->field($model, 'name')->radioList($model->productSizesList($product->id),
                                [
                                    'prompt' => 'Выбрать',
                                    'class' => 'product-size-list radio-group',
                                    'item' => function ($index, $label, $name, $checked, $value) {
                                        return '<label class="sizeContainer__item">' . Html::radio($name, $checked, ['value' => $value, 'class' => 'project-status-btn']) . $label . '</label>';
                                    },
                                ])->label(false); ?>
                        </div>
                    </div>
                    <?php } ?>
                <?php } else { ?>
                    <div id="price">
                        <span class="price"><?= Yii::t('frontend', 'Is out of stock') ?></span>
                    </div><br>
                <?php } ?>

                <?php /* КНОПКА ДОБАВИТЬ В КОРЗИНУ*/ ?>
                <div class='notifications-mobile top-right' id="notifications"></div>
                <div class="mobile-panel">
                    <?php if ($product->status === STATUS_ACTIVE && $product->brand->status === STATUS_ACTIVE && $product->vendor->status === STATUS_ACTIVE) { ?>
                        <div class="productContainerPanel">
                            <div class="btn-add-to-cart btn-active">
                                <?php /* Если поставщик панда или тефии стиль (110, 10 ids) - то добавляем счётчик */
                                $reachGoalVip = ($product->vendor_id == 10 || $product->vendor_id == 110) ? "yaCounter45800370.reachGoal('ADD_TO_CART_VIP-PRODUCT');" : ''; ?>
                                <button onmousedown="try { rrApi.addToBasket(<?= $product->id ?>) } catch(e) {}"
                                        onclick="goog_report_conversion('#');ga('send', 'event', 'Button', 'Push', 'add_to_cart');yaCounter45800370.reachGoal('add_to_cart_goal');<?= $reachGoalVip ?>return true;"
                                        class="mdc-button mdc-button--unelevated"
                                        style="height: 40px"
                                        id="add-product-to-cart">
                                    <?php echo Yii::t('frontend', 'Add to Cart') ?>
                                </button>
                            </div>
                            <div class="btn-go-to-cart">
                                <a href="<?= Url::to(['cart/index']) ?>" class="button-text mdc-button mdc-button--unelevated">Перейти в корзину</a>
                            </div>
                        </div>
                    <?php } else { ?>
                        <div class="productContainerPanel">
                            <div class="btn-add-to-cart btn-active">
                                <button class="button-text" style="cursor: not-allowed; background: #e4e0e4;" disabled="disabled"><?php echo Yii::t('frontend', 'Add to Cart') ?></button>
                            </div>
                        </div>
                    <? } ?>

                    <?php
                    // Кнопка добавить в избранное
                    if (!Yii::$app->user->isGuest) {
                        $userId = Yii::$app->user->id;
                        $productId = $product->id;
                        $isAddFav = $product->isAddFav($userId, $productId); ?>

                        <div id="wishlistButtonStack">
                            <button name="add-to-favorites"
                                    class="mdc-button"
                                    style="width:100%;"
                                    data-user_id="<?= $userId ?>"
                                    data-product_id="<?= $productId ?>"
                                    data-translate-add="<?= Yii::t('frontend', 'Add to favorites'); ?>"
                                    data-translate-delete="<?= Yii::t('frontend', 'Remove from favorites'); ?>"
                                    data-action="<?= ($isAddFav) ? 'delete-favorite' : 'add-favorite'; ?>">
                                <div class="mdc-button__ripple"></div>
                                <?php if ($isAddFav) { ?>
                                    <i class="material-icons mdc-button__icon" aria-hidden="true">favorite</i>
                                    <span class="mdc-button__label"><?= Yii::t('frontend', 'Remove from favorites'); ?></span>
                                <?php } else { ?>
                                    <i class="material-icons mdc-button__icon" aria-hidden="true">favorite_border</i>
                                    <span class="mdc-button__label"><?= Yii::t('frontend', 'Add to favorites'); ?></span>
                                <?php } ?>
                            </button>
                        </div>
                    <?php } ?>
                </div>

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

                    <div class="product-about__description">
                        <?php echo Yii::$app->formatter->asNtext($product->description); ?>
                    </div>
                </div>

                <div id="hero-quick-promo-grid">
                    <hr>
                    <div>
                        <h2 class="mdc-typography--headline6">Смотрите также</h2>

                        <div style="text-align: center; display: -webkit-flex; display: flex; -webkit-justify-content: space-around; justify-content: space-around; -webkit-flex-wrap: nowrap; flex-wrap: nowrap; ">
                            <?php foreach($randomProducts as $randomProduct) { ?>
                                <div style="width: 1%; min-width: 80px">
                                    <a href="<?= Url::toRoute(['product/index', 'categoryPath' => $product->getCategoryPath(), 'slug' => $randomProduct->slug]) ?>">
                                        <img src="<?= Yii::$app->glide->createSignedUrl([
                                            'glide/index',
                                            'path' => $randomProduct->photos[0]['path'],
                                            'w' => 80,
                                            'h' => 120,
                                            'fit' => 'crop'
                                        ], true) ?>" align="left", alt="<?= $randomProduct->name ?>">
                                    </a>
                                    <br clear="all">
                                    <a href="<?= Url::toRoute(['product/index', 'categoryPath' => $product->getCategoryPath(), 'slug' => $randomProduct->slug]) ?>"><?= $randomProduct->brand->name ?></a>
                                    <span class="price"><?= Yii::$app->formatter->asCurrency($randomProduct->getFinalPrice(Yii::$app->currencyRate, Yii::$app->priceType)) ?></span>
                                </div>
                            <? } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php ActiveForm::end(); ?>
    </div>

    <ul class="mdc-list navigation-links">
        <li class="mdc-list-item" tabindex="0">Все <?php echo mb_strtolower($breadcrumbs[0]['label']) . ' ' . $product->brand->name ?>
            <span class="mdc-list-item__meta material-icons" aria-hidden="true">chevron_right</span>
            <?= Html::a('', [$breadcrumbs[0]['url']['slug'], 'brand_id[]' => $product->brand->id ]); ?>
        </li>
        <li class="mdc-list-item">Все <?php echo mb_strtolower($breadcrumbs[0]['label']) ?>
            <span class="mdc-list-item__meta material-icons" aria-hidden="true">chevron_right</span>
            <?= Html::a('', [$breadcrumbs[0]['url']['slug']]); ?>
        </li>
        <li class="mdc-list-item">Все модели <?php echo $product->brand->name ?>
            <span class="mdc-list-item__meta material-icons" aria-hidden="true">chevron_right</span>
            <?= Html::a('', ['brand/index', 'slug' => $product->brand->slug]); ?>
        </li>
    </ul>

    <br>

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
            <h2 class="mdc-typography mdc-typography--headline6 col-md-12">Ещё модели <?php echo $product->brand->name?></h2>
            <?php echo $this->render('related-products', [
                'numSlider' => 3,
                'otherProducts' => $otherProductsOfBrand,
                'categoriesArray' => $categoriesArray,
            ])
            ?>
        </div>
    </div>

    <div class="col-md-12" id="review">
        <?php if (!Yii::$app->user->isGuest) { ?>
            <?php if (Yii::$app->session->hasFlash('reviewFormSubmitted')) { ?>
                <div class="alert alert-success">
                    Ваш отзыв отправлен на модерацию
                </div>
            <?php } else { ?>
                <div class="clearfix"></div>
                <h2 class="mdc-typography--headline6">Добавить отзыв</h2>
                <?php $form = ActiveForm::begin([
                    //'options' => ['data' => ['pjax' => true]],
                    'action' =>['product/index' , 'categoryPath' => $product->getCategoryPath(), 'slug' => $product->slug],
                    'method' => 'POST',
                    'id' => 'review-form'
                ]); ?>

                <?= $form->field($reviewModel, 'product_id')->hiddenInput(['value' => $product->id])->label(false) ?>

                <?= $form->field($reviewModel, 'user_id')->hiddenInput(['value' => Yii::$app->user->id])->label(false) ?>

                <?= $form->field($reviewModel, 'review')->textarea(['rows' => 6]) ?>

                <div class="form-group">
                    <?= Html::submitButton(Yii::t('backend', 'Create'), ['class' => 'btn btn-success']) ?>
                </div>

                <?php ActiveForm::end(); ?>
            <?php } ?>
        <?php } ?>
    </div>

    <div class="col-md-12">
        <hr>
        <h2 class="mdc-typography--headline6"><?= Yii::t('frontend', 'Reviews') ?></h2>
        <?php if (!empty($reviews)) {
            echo $this->render('_reviews', ['reviews' => $reviews]);
        } else {
            echo '<p>Нет отзывов</p>';
        } ?>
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
                    <?php foreach ($model->productSizeAttributeList($product->id) as $sizeProduct) { ?>
                        <tr>
                            <td>
                                <span class="a-nowrap"><?= $sizeProduct['value'] ?></span>
                            </td>
                            <td>
                                <span class="a-nowrap"><?= $sizeProduct['chest'] ?></span>
                            </td>
                            <td>
                                <span class="a-nowrap"><?= $sizeProduct['hips'] ?></span>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>