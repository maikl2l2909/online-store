<?php

use common\assets\MaterialIcons;
use frontend\assets\CartAsset;
use frontend\assets\FrontendAsset;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\View;
use common\models\Size;

CartAsset::register($this);
MaterialIcons::register($this);

$this->registerCssFile(appendTimestamp('/css/cart-index.css'), [
    'depends' => FrontendAsset::class
]);

$allowCreateOrder = true;

/*$js = <<<JS
fbq('track', 'InitiateCheckout', {
    value: 0.00,
    currency: 'USD',
});
JS;
$this->regiserJs($js, View::POS_END);*/
?>
<?php if (!empty($positions)) { ?>
    <div class="cart">
        <div class="card">
            <div class="card-header card-header-rose card-header-icon">
                <div class="card-icon"><i class="material-icons">shopping_cart</i></div>
                <h1 class="card-title"><?= Yii::t('common', 'Shopping cart') ?></h1>
            </div>
            <div class="card-body">
                <div class="table-responsive" style="overflow-x: unset">
                    <?= Html::beginForm(['order/create', 'id' => 'order-form'], 'post') ?>
                    <table class="table cart_table table-shopping" id="order-form">
                        <thead>
                            <tr class="text-primary">
                                <th></th>
                                <th>Товар</th>
                                <th class="text-right">Старая цена</th>
                                <th class="text-right">Цена</th>
                                <th class="text-right">Количество</th>
                                <th class="text-right">Сумма</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($positions as $product) { ?>
                            <?php foreach ($product as $productSize) {
                               /**
                                * @var $productSize \common\models\Product
                                */
                                $notClothesStatus = empty($productSize->category->productType->productTypeSizes);
                                $productAvailableAndActiveStatus = $productSize->status === STATUS_ACTIVE && $productSize->brand->status === STATUS_ACTIVE && (in_array($productSize->size, $productSize->productSizesList($productSize->id)) || $notClothesStatus);
                            ?>
                            <tr class="cart-list__item">
                                <?= Html::hiddenInput('position-id', $productSize->id, ['class' => 'position-id'] ) ?>
                                <?= Html::hiddenInput('Product['. $productSize->id .']['. $productSize->size .'][size]', $productSize->size, ['class' => 'size']) ?>
                                <td class="flex_td">
                                    <a class="" href="<?= $productSize->getIndexHref() ?>">
                                        <img class="" src="<?= $productSize->getFirstPhotoHref(75, 100, 'crop-top') ?>">
                                    </a>
                                </td>
                                <td class="td-name">
                                    <a class="item-title-product mdc-typography mdc-typography--subtitle1" href="<?= $productSize->getIndexHref() ?>">
                                        <?= $productSize->name . ' ' ?>
                                    </a>
                                    <br>
                                    <a class="item-title-brand mdc-typography mdc-typography--subtitle1"
                                       href="<?= Url::toRoute(['brand/index', 'slug' => $productSize->brand->slug]); ?>">
                                        от <?= $productSize->brand->name ?>
                                    </a>
                                    <br>
                                    <br>
                                    <div class="options mdc-typography mdc-typography--body2">
                                        <table>
                                            <tbody>
                                            <!--<tr>
                                                <td class="option">Артикул</td>
                                                <td class="value"><?/*= $productSize->sku */?></td>
                                            </tr>-->
                                            <tr>
                                                <td class="option">Размер</td>
                                                <td class="value"><?= !$notClothesStatus ? $productSize->size : '—' ?></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <br>

                                    <div class="cart-item__action">
                                        <a class="js-cart__delete cart-delete-product"
                                           data-position-id="<?= $productSize->id; ?>" data-position-id-size="<?= $productSize->size; ?>">
                                           <?= \Yii::t('common', 'Delete') ?>
                                        </a>
                                    </div>
                                </td>
                                <td style="text-align: right">
                                    <?php
                                    $oldPrice = $productSize->price_discount_active && $productSize->price_discount ? $productSize->getFinalPriceWithoutDiscount(Yii::$app->currencyRate, Yii::$app->priceType) : null;
                                    $fictitiousPrice = Yii::$app->currencyRate ? $productSize->fictitious_price * Yii::$app->currencyRate : $productSize->fictitious_price;

                                    if ($productAvailableAndActiveStatus) {
                                        if ($fictitiousPrice || $oldPrice) {
                                            echo '<span style="text-decoration: line-through;">' . Yii::$app->formatter->asCurrency($fictitiousPrice ? $fictitiousPrice :  $oldPrice) . '</span><br>';
                                        }
                                    } else {
                                        $allowCreateOrder = false;
                                        echo 'Нет в наличии';
                                    } ?>
                                </td>
                                <td class="position-price td-number text-right">
                                    <?php $price = $productSize->getFinalPrice(Yii::$app->currencyRate, Yii::$app->priceType);
                                        if ($productAvailableAndActiveStatus) {
                                            echo Yii::$app->formatter->asCurrency($productSize->getFinalPrice(Yii::$app->currencyRate, Yii::$app->priceType));
                                            echo Html::hiddenInput('Product['. $productSize->id .']['. $productSize->size .'][price]', $productSize->getFinalPrice(Yii::$app->currencyRate, Yii::$app->priceType), ['class' => 'position-id'] );
                                        } else {
                                            $allowCreateOrder = false;
                                            echo 'Нет в наличии';
                                        } ?>
                                </td>
                                <td class="td-number">
                                    <?php if ($productAvailableAndActiveStatus) { ?>
                                        <div class="cart-item__quantity">
                                            <span data-min-value="1" data-max-value="50" class="spinput js-spinput">
                                                <span class="spinput__minus js-spinput__minus cart-quantity-decrease" data-target="#cart_product_<?= $productSize->id ?>_<?= $productSize->size ?>"></span>
                                                <input readonly maxlength="50" id="cart_product_<?= $productSize->id ?>_<?= $productSize->size ?>" class="spinput__value position-count" type="text" value="<?= $productSize->getQuantity()?>" name="Product[<?= $productSize->id ?>][<?= $productSize->size ?>][quantity]">
                                                <span class="spinput__plus js-spinput__plus cart-quantity-increase" data-target="#cart_product_<?= $productSize->id ?>_<?= $productSize->size ?>"></span>
                                            </span>
                                        </div>
                                        <?php } else { ?>
                                            <p style="text-align: center">—</p>
                                        <?php } ?>
                                </td>
                                <td class="text-right position-sum-price cart_item_price mdc-typography mdc-typography--headline6">
                                    <?php if ($productAvailableAndActiveStatus) {
                                        echo Yii::$app->formatter->asCurrency($price * $productSize->getQuantity());
                                    } else {
                                        echo 'Нет в наличии';
                                    } ?>
                                </td>
                            </tr>
                            <? } ?>
                        <? } ?>
                        <?php
                            $fictitiousPriceSum = \Yii::$app->cart->getFictitiousCost();
                            $totalPrice = \Yii::$app->cart->getCost();
                        ?>
                        <tr>
                            <td colspan="4"></td>
                            <td class="td-total mdc-typography mdc-typography--headline6">Итого</td>
                            <td id="cart_total_price" class="td-price mdc-typography mdc-typography--headline5" colspan="1"><?= \Yii::$app->formatter->asCurrency($totalPrice) ?> </td>
                        </tr>
                        <?php if ($fictitiousPriceSum && $fictitiousPriceSum != $totalPrice) { ?>
                            <tr style="font-size: 22px;">
                                <td colspan="4"></td>
                                <td class="td-total"></td>
                                <td id="cart_old_price" class="td-price" colspan="1" style="font-size: 22px; text-decoration: line-through;">
                                    <?= \Yii::$app->formatter->asCurrency($fictitiousPriceSum) ?>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="4"></td>
                                <td class="td-total"> Скидка </td>
                                <td id="cart_sale" class="td-price" colspan="1" style="font-size: 18px;">
                                    <?= '— ' . \Yii::$app->formatter->asCurrency($fictitiousPriceSum - $totalPrice) ?>
                                </td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                    <?php if ('RU' === Yii::$app->isoCode) { ?>
                        <?php if (\Yii::$app->cart->getCount() == 1) { ?>
                            <div id="discountMessageWrap" style="color: #353535;font-size: 15px;text-align: right;padding: 10px;">
                                <span id="discountMessage" style="background:#fff9b7">Добавьте ещё 1 товар и получите БЕСПЛАТНУЮ доставку</span>
                            </div>
                        <?php } ?>
                    <?php } ?>
                    <div class="cart_total_wrap">
                        <div style="width: 250px; float: right">
                            <span class="button-inner">
                                <?php echo Html::a('Перейти к оформлению',
                                    ['/cart/order'],
                                    ['class' => 'mdc-button mdc-button--unelevated place-order-button']
                                ) ?>
                            </span>
                        </div>
                    </div>
                    <?= Html::endForm(); ?>
                </div>
            </div>
        </div>
    </div>
<? } else { ?>
    <h1>Корзина пуста</h1>
<? } ?>

<div class="clearfix"></div>

<?php if ($products) { ?>
    <div class="row productViewed" style="background-color: #fff; padding-top: 1rem">
        <div class="col-md-12">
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