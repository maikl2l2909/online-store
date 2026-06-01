<?php

/** @var $this \yii\web\View */

use common\models\Size;
use yii\helpers\Html;
use frontend\assets\CartAsset;
use frontend\assets\CookieAsset;
use yii\helpers\Url;
use common\enums\Country;

CartAsset::register($this);

$this->registerCssFile(appendTimestamp('/css/cart-index-mobile.css'), [
    'depends' => CartAsset::class
]);
?>
<?php if (!empty($positions)) { ?>
    <div class="cart">
        <h1 class="mdc-typography--headline5"><?= Yii::t('common', 'Shopping cart') ?></h1>
        <?= Html::beginForm(['order/create', 'id' => 'order-form'], 'post') ?>
        <div class="table cart_table mdc-list mdc-list--two-line" style="background-color: white" id="order-form">
            <?php foreach ($positions as $product) { ?>
                <?php foreach ($product as $productSize) {
                    /**
                     * @var $productSize \common\models\Product
                     */
                    $notClothesStatus = empty($productSize->category->productType->productTypeSizes);
                    ?>
                    <div class="phone-cart-item cart-list__item">
                        <?= Html::hiddenInput('position-id', $productSize->id, ['class' => 'position-id'] ) ?>
                        <?= Html::hiddenInput('Product['. $productSize->id .']['. $productSize->size .'][size]', $productSize->size, ['class' => 'size']) ?>
                        <div class="phone-cart-item-photo">
                            <img class="" src="<?= $productSize->getFirstPhotoHref(90, 120, 'crop-top') ?>">
                        </div>
                        <div class="phone-cart-item-info cart_product_info">
                            <span class="mdc-list-item__text">
                                <span class="mdc-list-item__primary-text" >
                                    <a href="<?= $productSize->getIndexHref() ?>"><?= $productSize->name ?></a>
                                </span>
                                <span class="mdc-list-item__secondary-text">
                                    <span><?= $productSize->brand->name ?></span>
                                    <br>
                                    <br>
                                    <div class="options mdc-typography mdc-typography--body2">
                                        <table>
                                            <tbody>
                                            <tr>
                                                <td class="option">Артикул</td>
                                                <td class="value"><?= $productSize->sku ?></td>
                                            </tr>
                                            <tr>
                                                <td class="option"><?= \Yii::t('common', 'Size') ?></td>
                                                <td class="value"><?= !$notClothesStatus ? $productSize->size : '—' ?></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </span>
                            </span>
                            <?php
                            $oldPrice = $productSize->price_discount_active && $productSize->price_discount ? $productSize->getFinalPriceWithoutDiscount(Yii::$app->currencyRate, Yii::$app->priceType) : null;
                            $fictitiousPrice = Yii::$app->currencyRate ? $productSize->fictitious_price * Yii::$app->currencyRate : $productSize->fictitious_price;

                            if ($fictitiousPrice || $oldPrice) { ?>
                                <div style="text-decoration: line-through; font-size: 0.9em;">
                                    <?=  Yii::$app->formatter->asCurrency($fictitiousPrice ? $fictitiousPrice :  $oldPrice) ?>
                                </div>
                            <?php } ?>

                            <div class="position-price cart_item_price">
                                <?php $price = $productSize->getFinalPrice(Yii::$app->currencyRate, Yii::$app->priceType);
                                echo Yii::$app->formatter->asCurrency($productSize->getFinalPrice(Yii::$app->currencyRate, Yii::$app->priceType)); ?>
                                <?= Html::hiddenInput('Product['. $productSize->id .']['. $productSize->size .'][price]', $productSize->getFinalPrice(Yii::$app->currencyRate, Yii::$app->priceType), ['class' => 'position-id'] ) ?>
                            </div>

                            <div class="cart-item__action">
                                <a class="js-cart__delete cart-delete-product"
                                   data-position-id="<?= $productSize->id; ?>" data-position-id-size="<?= $productSize->size; ?>">
                                    <?= \Yii::t('common', 'Delete') ?>
                                </a>
                            </div>

                        </div>

                        <div class="phone-cart-item-quantity">
                            <div class="cart-item__quantity">
                                <span data-min-value="1" data-max-value="99" class="spinput js-spinput">
                                    <span class="spinput__minus js-spinput__minus cart-quantity-decrease" data-target="#cart_product_<?= $productSize->id ?>_<?= $productSize->size ?>"></span>
                                    <input id="cart_product_<?= $productSize->id ?>_<?= $productSize->size ?>" class="spinput__value position-count" type="text" value="<?= $productSize->getQuantity()?>" name="Product[<?= $productSize->id ?>][<?= $productSize->size ?>][quantity]">
                                    <span class="spinput__plus js-spinput__plus cart-quantity-increase" data-target="#cart_product_<?= $productSize->id ?>_<?= $productSize->size ?>"></span>
                                </span>
                            </div>
                        </div>
                        <div class="phone-cart-item-price">
                            <div class="position-sum-price cart_item_price">
                                <?= Yii::$app->formatter->asCurrency($price * $productSize->getQuantity()) ?>
                            </div>
                        </div>
                    </div>
                    <li role="separator" class="mdc-list-divider"></li>
                <? } ?>
            <? } ?>
        </div>

        <?php
        $fictitiousPriceSum = \Yii::$app->cart->getFictitiousCost();
        $totalPrice = \Yii::$app->cart->getCost();
        ?>

        <div class="cart_total_wrap">
            <span class="mdc-typography mdc-typography--headline6">Итого</span>
            <span id="cart_total_price" class="cart-total mdc-typography--headline5">
                <?= \Yii::$app->formatter->asCurrency($totalPrice) ?>
            </span>
        </div>

        <?php if ($fictitiousPriceSum && $fictitiousPriceSum != $totalPrice) { ?>
        <div class="cart_total_wrap">
            <span class="mdc-typography--subtitle2"></span>
            <span id="cart_old_price" class="mdc-typography--headline5" style="text-decoration: line-through; font-size: 1em;">
                <?= \Yii::$app->formatter->asCurrency($fictitiousPriceSum) ?>
            </span>
        </div>

        <div class="cart_total_wrap">
            <span class="mdc-typography--subtitle2">Скидка</span>
            <span id="cart_sale" class="mdc-typography--headline5" style="font-size: 0.9em;">
                <?= '— ' . \Yii::$app->formatter->asCurrency($fictitiousPriceSum - $totalPrice) ?>
            </span>
        </div>
        <?php } ?>

        <div class="mobile-panel">
            <div class="cartContainerPanel">
                <?php echo Html::a('Перейти к оформлению',
                    ['/cart/order'],
                    ['style' => 'width: 100%; background-color: darkorange;', 'class'=>'mdc-button mdc-button--unelevated']
                ) ?>
            </div>
        </div>

        <?= Html::endForm(); ?>
    </div>
<? } else { ?>
    <h1>Корзина пуста</h1>
<? } ?>

<div class="clearfix"></div>

<?php if ($products) { ?>
    <div class="row productViewed">
        <div class="rhf-divider"></div>
        <div class="col-md-12" style="padding: 0">
            <ul class="list-unstyled list-inline productViewed__container">
                <li class="productViewed__title"><?= Yii::t('frontend', 'You viewed') ?>:</li>

                <?php foreach ($products as $product) { ?>
                    <li class="productViewed__item">
                        <a class="productViewed__link" href="<?= $product->getIndexHref() ?>">
                            <img class="productViewed__cover" src="<?= $product->getFirstPhotoHref(50, 50, 'crop-top') ?>">
                        </a>
                    </li>
                <?php } ?>
            </ul>
            <div class="paragraph-end"></div>
        </div>
    </div>
<?php } ?>

<?php if (!empty($positions)) { ?>
    <?php foreach ($positions as $products) { ?>
        <?php foreach ($products as $product) {
            $offerId [] = (int)($product->id .
                ($product->getProductColors()->one() ? $product->getProductColors()->one()->id : '') .
                (Size::find()->where(['value' => $product->size])->one() ? Size::find()->where(['value' => $product->size])->one()->id : ''));
        } ?>
    <?php } ?>
    <div data-retailrocket-markup-block="5bec0ab697a5253b903ad68b" data-products-id="<?= implode(',', $offerId); ?>"></div>
<?php } ?>