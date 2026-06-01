<div class="cart-widget" data-cart-widget-url="<?= yii\helpers\Url::toRoute(['cart/cart-widget']) ?>">
    <!--<span class="glyphicon glyphicon-shopping-cart" style="color: #fff;"></span>-->
    <span  style="color: #fff;"><i class="material-icons" style="font-size: 20px">shopping_cart</i></span>
    <span style="vertical-align: top;"><!--Товаров:--> <?= \Yii::$app->cart->getCount() ?></span>
    <?php
        $cost = \Yii::$app->cart->getCost();
        $oldCost = \Yii::$app->cart->getFictitiousCost();
        $sale = $oldCost - $cost;
    ?>
    <span style="display: none">на сумму: <span class="cart-widget-cost"><?= \Yii::$app->formatter->asCurrency($cost) ?></span></span>
    <span style="display: none">на сумму без скидки: <span class="cart-widget-old-cost"><?= \Yii::$app->formatter->asCurrency($oldCost) ?></span></span>
    <span style="display: none">скидка: <span class="cart-widget-sale"><?= '— ' . \Yii::$app->formatter->asCurrency($sale) ?></span></span>
</div>
