<?php

use common\models\Delivery;
use frontend\assets\FrontendAsset;
use yii\bootstrap\ActiveForm;
use yii\helpers\Html;
use frontend\assets\CartAsset;
use common\enums\Country;

CartAsset::register($this);

$this->registerCssFile(appendTimestamp('/css/cart-order.css'), [
    'depends' => FrontendAsset::class
]);
?>
<?php if (!empty($positions)) { ?>
    <p id="SubmitSuccessBlock" class="bg-success" style="padding: 8px; display: none;">Ваш заказ оформляется.</p>
    
    <div class="cart">
        <?php $form = ActiveForm::begin(['action' => ['order/create'], 'id' => 'order-form', 'method' => 'post']); ?>

        <?php foreach ($positions as $product) { ?>
            <?php foreach ($product as $productSize) { ?>
                <?= Html::hiddenInput('position-id', $productSize->id, ['class' => 'position-id'] ) ?>
                <?= Html::hiddenInput('Product['. $productSize->id .']['. $productSize->size .'][size]', $productSize->size, ['class' => 'size']) ?>
                <?php $price = $productSize->getFinalPrice(Yii::$app->currencyRate); ?>
                <?= Html::hiddenInput('Product['. $productSize->id .']['. $productSize->size .'][price]', $productSize->getFinalPrice(Yii::$app->currencyRate), ['class' => 'position-id'] ) ?>
                <input id="cart_product_<?= $productSize->id ?>_<?= $productSize->size ?>" class="spinput__value position-count" style="display: none;" type="text" value="<?= $productSize->getQuantity()?>" name="Product[<?= $productSize->id ?>][<?= $productSize->size ?>][quantity]">
            <?php } ?>
        <?php } ?>


        <h1></h1>
        <div class="row client-info">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">

                        <h2 class="mdc-typography mdc-typography--headline4"><?php echo Yii::t('frontend', 'Location'); ?></h2>
                        <div class="location">
                            <?php foreach ($country as $countryKey => $countryName) { ?>

                                <?= Html::radio('location', (Country::RUSSIA === $countryKey),
                                    [
                                        'label' => $countryName,
                                        'value' => $countryKey,
                                        'labelOptions' => [
                                            'class' => 'tab mdc-typography--body1'
                                        ]
                                    ]); ?>

                            <?php } ?>
                        </div>

                        <h2 class="mdc-typography mdc-typography--headline4"><?php echo Yii::t('frontend', 'Delivery method'); ?></h2>
                        <div class="delivery-method">
                            <?= Html::input('hidden', 'OrderForm[deliveryId]', '') ?>

                            <?php foreach ($country as $key => $countryName) { ?>
                                <div id="orderform-deliveryid" class="delivery-radio-label" data-delivery-country-id="<?= $key ?>" style="display: block;">
                                    <?php foreach (Delivery::getDeliveryForCountryColumn($key) as $index => $value) { ?>

                                        <?= Html::label(
                                            Html::input('radio', 'OrderForm[deliveryId]', $index) . ' ' . $value,
                                            null,
                                            ['class' => 'tab mdc-typography--body1']
                                        ) ?>

                                    <?php } ?>
                                </div>
                            <?php } ?>
                        </div>

                        <h2 class="mdc-typography mdc-typography--headline4"><?php echo Yii::t('frontend', 'Payment method'); ?></h2>
                        <div class="payment-method">
                            <?= Html::input('hidden', 'OrderForm[paymentId]', '') ?>

                            <?php foreach ($country as $key => $countryName) { ?>
                                <div id="orderform-paymentid" class="payment-radio-label" data-payment-country-id="<?= $key ?>" style="display: block;">
                                    <?php foreach (\common\models\Payment::getPaymentsForCountryColumn($key) as $index => $value) { ?>

                                        <?= Html::label(
                                            Html::input('radio', 'OrderForm[paymentId]', $index) . ' ' . $value,
                                            null,
                                            ['class' => 'tab mdc-typography--body1']
                                        ) ?>
                                        <br>
                                    <?php } ?>
                                </div>
                            <?php } ?>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <h2 class="mdc-typography mdc-typography--headline4">Ваши данные</h2>
                
                <?php
                
                $placeholder = [
                    'RU' => [
                        'phone' => '+7 (999) 999 99 99',
                        'address' => 'ул. Тверская 1, кв. 24, Москва',
                        'email' => 'ivan.ivanov@yandex.ru',
                    ],
                    'BY' => [
                        'phone' => '+375 (99) 999 99 99',
                        'address' => 'ул. Карла Маркса 36, кв. 1, Минск',
                        'email' => 'ivan.ivanov@tut.by',
                    ],
                    'UA' => [
                        'phone' => '+380 (99) 999 99 99',
                        'address' => 'ул. Карла Маркса 36, кв. 1, Киев',
                        'email' => 'ivan.ivanov@gmail.com',
                    ],
                    'KZ' => [
                        'phone' => '+7 (7) 999 99 99',
                        'address' => 'ул. Карла Маркса 36, кв. 1, Астана',
                        'email' => 'ivan.ivanov@gmail.com',
                    ],
                ];
                
                $isoCode = Yii::$app->isoCode ?? 'RU';
                
                ?>
                
                <?= $form->field($model, 'name')->textInput(['maxlength' => true, 'placeholder' => 'Иванов Иван Иванович']) ?>
                <?= $form->field($model, 'phone')->textInput(['maxlength' => true, 'placeholder' => $placeholder[$isoCode]['phone']]) ?>
                <?= $form->field($model, 'address')->textInput(['maxlength' => true, 'placeholder' => $placeholder[$isoCode]['address']]) ?>
                <?/*= $form->field($model, 'email')->textInput(['maxlength' => true, 'type' => 'email', 'placeholder' => $placeholder[$isoCode]['email']]) */?>
                
                <div class="mdc-typography--caption"><i class="fa fa-check" style="font-size: 12px;"></i> Я согласен с условиями <a target="_blank" href="/page/terms-of-use">Публичной оферты</a>.</div>

                <?/*= $form->field($model, 'mailingStatus')->checkbox()->label('Я согласен получать новости и уведомления об акциях и скидках') */?>
                
                <div style="float: left; margin-top: 15px">
                    <?= Html::submitButton('Доставить по этому адресу', [
                        'class' => 'button-text deliver-to-the-address-button',
                        'style' => 'width:100%'
                    ]) ?>
                </div>
            </div>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
<?php } else { ?>
    <h1>Корзина пуста</h1>
<?php } ?>
