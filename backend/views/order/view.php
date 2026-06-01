<?php

use backend\assets\{BackendAsset, JquerySuggestionAsset, OrderAsset};
use common\assets\MaterialIcons;
use common\enums\{Country, CourierStatus, PaymentMethod, PaymentStatus, VendorContactMethod};
use common\enums\PriceType;
use common\models\ArchivedOrder;
use common\models\Delivery;
use common\models\ExchangeRate;
use common\models\Order;
use common\models\OrderArchiveReason;
use common\models\OrderProduct;
use common\models\OrderSource;
use common\models\OrderStatus;
use common\models\Payment;
use common\models\TransportCompany;
use common\models\User;
use shifrin\noty\NotyAsset;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\web\View;
use yii\widgets\DetailView;
use yii\bootstrap\Modal;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\Order */

NotyAsset::register($this);
$this->registerJs('
    $("select[name=\'order_status_id\']").on("change", function (e) {
        var optionSelected = $("option:selected", this);
        var valueSelected = this.value;
        if (valueSelected == '. OrderStatus::ARCHIVED . ') {
             $(\'#modal\').modal(\'show\');
        }
    });
    
    $("#archive-reason-form").on("beforeSubmit", function(e) {
        e.preventDefault();
        
        $(this).find("button[type=\'submit\']").attr("disabled", true);
    
        $.ajax({
            url: $(this).attr(\'action\'),
            type: \'POST\',
            data: $(this).serialize(),
            success: function() { 
                noty({text: \'Заказ архивирован\', type: \'success\', timeout: 10000});
                location.href = location.href;
            },
            error: function () { alert(\'Ошибка\'); }
        });
    
        $(\'#modal\').modal(\'hide\');
        return false;
    });
');
OrderAsset::register($this);

if (Country::RUSSIA == ($model->delivery->country ?? null)) {
    JquerySuggestionAsset::register($this);
}

$orderStatusList = OrderStatus::getOrderStatusColumn();
$priceTypeList = PriceType::getAll();
// $deliveryList = Delivery::getDeliveryColumn();
// $paymentList = Payment::getPaymentColumn();

$deliveryList = ArrayHelper::map(Delivery::findAll(['active' => true]), 'id', function ($model) {
    return sprintf('[%s] %s', Country::getNameById($model->country), $model->name);
});

$paymentList = ArrayHelper::map(Payment::find()->where(['active' => true])->orderBy('country')->all(), 'id', function ($model) {
    return trim(strip_tags(sprintf('[%s] %s', Country::getNameById($model->country), $model->name)));
});

$currencyCodeList = ExchangeRate::getCurrencyCodeList();
$transportCompanyList = TransportCompany::getAll();
$userManagerList = ArrayHelper::map(User::findByRole(User::ROLE_MANAGER), 'id', 'username');
$userCourierList = User::getCouriersColumn();

    if ($model->order_status_id === OrderStatus::ADOPTED || $model->order_status_id === OrderStatus::AVAILABILITY_REQUESTED) {
        $orderStatusOptionsParams = [
                OrderStatus::PROCESSING => [
                    'disabled' => true,
                    'style' => 'color: rgba(0, 0, 0, 0.54)',
                ],
                OrderStatus::ORDER_IS_COLLECTED => [
                    'disabled' => true,
                    'style' => 'color: rgba(0, 0, 0, 0.54)',
                ]
        ];
    } else {
        $orderStatusOptionsParams = [
            OrderStatus::ORDER_IS_COLLECTED => [
                'disabled' => true,
                'style' => 'color: rgba(0, 0, 0, 0.54)',
            ]
        ];
    }

$this->title = sprintf('Заказ #%d от %s', $model->id, Yii::$app->formatter->asDatetime($model->created_at));
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Orders'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$this->registerJs("function copyToClipboard(orderProductID) {
        var dummyContent = orderProductID;
        var dummy = $('<input>').val(dummyContent).appendTo('body').select()
        document.execCommand('Copy');
        alert('Добавлено в буфер обмена: ' + orderProductID)
    }",
    View::POS_BEGIN);

$this->registerCssFile(appendTimestamp('/css/order-view.css'), [
    'depends' => [
        BackendAsset::class,
        MaterialIcons::class
    ]
]);
?>
<div class="order-view">
    <div class="row" id="orderViewNew">

        <div class="col-lg-4">
            <div class="row">
                <p class="col-xs-12 col-sm-6 col-md-4 col-lg-6 form-group">
                    <label><?= Yii::t('common', 'Order Status ID') ?></label>
                    <?php echo Html::dropDownList('order_status_id', $model->order_status_id, $orderStatusList, [
                        'prompt' => '',
                        'data-id' => $model->id,
                        'class' => 'orderField form-control',
                        'style' => 'width: 100%',
                        'options' => $orderStatusOptionsParams,
                    ]) ?>
                </p>
                <p class="col-xs-12 col-sm-6 col-md-4 col-lg-6">
                    <?php if (isset($model->responsible)) { ?>
                        <label>Ответственный:</label>
                        <br>
                        <?php echo isset($model->responsible['userProfile']['fullname']) ? $model->responsible['userProfile']['fullname'] : $model->responsible['username'];
                    } else {
                        echo Html::a('Взять в работу', ['set-responsible', 'id' => $model->id], ['class' => 'btn btn-primary']);
                    } ?>
                </p>
                <div class="clearfix"></div>
                <div class="col-xs-12 col-md-7 col-lg-12 form-group">
                    <div class="mdc-card mdc-card--outlined">
                        <ul class="mdc-list">
                            <li class="mdc-list-item">
                                <span class="mdc-list-item__graphic material-icons" aria-hidden="true">person</span>
                                <?= Html::textInput('name', $model->name, [
                                    'data-id' => $model->id,
                                    'class' => 'orderField form-control',
                                ]) ?>
                            </li>
                            <li class="mdc-list-item" tabindex="0">
                                <span class="mdc-list-item__graphic material-icons" aria-hidden="true">phone</span>
                                <?php echo $model->phone ?>
                            </li>
                            <li class="mdc-list-item">
                                <span class="mdc-list-item__graphic material-icons" aria-hidden="true">email</span>
                                <?= Html::textInput('email', $model->email, [
                                    'data-id' => $model->id,
                                    'class' => 'orderField form-control',
                                ]) ?>
                            </li>
                            <li class="mdc-list-item">
                                <span class="mdc-list-item__text">
                                    <span>Индекс</span>
                                    <?= Html::textInput('postal_code', $model->postal_code, [
                                        'data-id' => $model->id,
                                        'class' => 'orderField form-control',
                                        'style' => 'display: inline-block'
                                    ]) ?>
                                </span>
                            </li>
                        </ul>
                        <ul class="mdc-list mdc-list--two-line">
                            <li class="mdc-list-item" title="Адрес доставки">
                                <span class="mdc-list-item__graphic material-icons" aria-hidden="true">location_on</span>
                                <?= Html::textarea('address', Yii::$app->formatter->format($model->address, 'ntext'), [
                                    'data-id' => $model->id,
                                    'class' => 'orderField form-control',
                                ]) ?>
                            </li>
                            <span class="mdc-typography--caption">
                                <?php if (Country::RUSSIA == ($model->delivery->country ?? null)) { ?>
                                    <?php if (null !== $model->dadata_address_qc) {
                                        /** @see https://dadata.ru/api/clean/ */
                                        echo (0 == $model->dadata_address_qc)
                                            ? "<span class=\"text-success\">Адрес распознан уверенно</span>"
                                            : ((2 == $model->dadata_address_qc)
                                                ? "<span class=\"text-warning\">Адрес пустой или заведомо мусорный</span>"
                                                : "<span class=\"text-danger\">Необходима ручная проверка</span>");
                                    } ?>

                                    <?php if (null !== $model->dadata_address_qc_complete) {
                                        /** @see https://dadata.ru/api/clean/ */
                                        switch ($model->dadata_address_qc_complete) {
                                            case 0:  echo "<span class=\"text-success\">Пригоден для почтовой отправки</span>";                             break;
                                            case 10: echo "<span class=\"text-warning\">Отправка под вопросом: дома нет в ФИАС</span>";                     break;
                                            case 5:  echo "<span class=\"text-warning\">Отправка под вопросом: нет квартиры</span>";                        break;
                                            case 8:  echo "<span class=\"text-warning\">Отправка под вопросом: не подходит для курьерской доставки</span>"; break;
                                            case 9:  echo "<span class=\"text-warning\">Отправка под вопросом: проверьте адрес</span>";                     break;
                                            case 1:  echo "<span class=\"text-danger\">Нет региона</span>";                                                 break;
                                            case 2:  echo "<span class=\"text-danger\">Нет города</span>";                                                  break;
                                            case 3:  echo "<span class=\"text-danger\">Нет улицы</span>";                                                   break;
                                            case 4:  echo "<span class=\"text-danger\">Нет дома</span>";                                                    break;
                                            case 6:  echo "<span class=\"text-danger\">Адрес неполный</span>";                                              break;
                                            case 7:  echo "<span class=\"text-danger\">Иностранный адрес</span>";                                           break;
                                        }
                                    } ?>

                                    <?php if (null !== $model->dadata_address_qc_house) {
                                        /** @see https://dadata.ru/api/clean/ */
                                        echo (3 == $model->dadata_address_qc_house)
                                            ? "<span class=\"text-warning\">Средняя вероятность доставки: в ФИАС найден похожий дом</span>"
                                            : ((4 == $model->dadata_address_qc_house)
                                                ? "<span class=\"text-warning\">Средняя вероятность доставки: дом найден в ФИАС по диапазону</span>"
                                                : ((10 == $model->dadata_address_qc_house)
                                                    ? "<span class=\"text-danger\">Низкая вероятность доставки: дом не найден в ФИАС</span>"
                                                    : null));
                                    } ?>
                                <?php } ?>
                            </span>
                        </ul>
                        <ul class="mdc-list">
                            <li class="mdc-list-item" tabindex="0" title="Геолокация">
                                <span class="mdc-list-item__graphic material-icons" aria-hidden="true">my_location</span>
                                <?php echo $model->regionDefinition['country_name'] ?> <?php echo $model->regionDefinition['city_name'] ?>
                            </li>
                            <li class="mdc-list-item">
                                <span>Источник заказа</span>
                                <?php echo Html::dropDownList(
                                    'order_source_id',
                                    $model->order_source_id,
                                    ArrayHelper::map(OrderSource::find()->all(), 'id', 'name'), [
                                        'data-id' => $model->id,
                                        'class' => 'orderField form-control',
                                        'style' => 'width: 100%',
                                        'prompt' => '',
                                    ]
                                ) ?>
                            </li>
                        </ul>
                    </div>
                </div>

                <?php /* ПРИВАТНЫЙ КОММЕНТАРИЙ */ ?>
                <div class="col-xs-12 form-group">
                    <div class="mdc-card mdc-card--outlined card" style="padding: 0 16px 16px">
                        <h3 class="mdc-typography--headline6">Приватный комментарий</h3>
                        <div class="mdc-typography--body2" style="color: #70757a">
                            <?= Html::textarea('comment_private', $model->comment_private, [
                                'data-id' => $model->id,
                                'rows' => 5,
                                'class' => 'orderField form-control'
                            ]) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php /* СОБЫТИЯ */ ?>
        <div class="col-xs-12 col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h2><?= 'События' ?></h2>
                </div>
                <section class="card-body">
                    <?php
                    /** @var $orderEvents \common\events\EventModel */
                    foreach ($orderEvents as $orderEvent) {
                        if ($orderEvent->message) {
                            $orderEventMessage = $orderEvent->message;
                            $orderEventDate = \Yii::$app->formatter->asDateTime($orderEvent->created_at, 'short'); ?>
                            <div class="event-item">
                                <div class="event-header">
                                    <div class="event-date">
                                        <?php echo $orderEventDate ?>
                                    </div>
                                    <?php if (isset($orderEvent->responsible->username)) { ?>
                                        <div class="event-responsible">
                                            <?php echo  $orderEvent->responsible->username ?>&nbsp;
                                        </div>
                                    <?php } ?>
                                    <div class="event-message">
                                        <?php echo $orderEventMessage ?>
                                    </div>
                                </div>
                            </div>
                        <?php }

                        // next logic
                    } ?>
                </section>
            </div>
        </div>

        <div class="clearfix"></div>

        <?php /* ОПЛАТА */ ?>
        <div class="col-md-4">
            <div class="mdc-card mdc-card--outlined card" style="padding: 0 16px 16px">

                <h3 class="mdc-typography--headline6">Оплата</h3>

                <?php /* СПОСОБ ОПЛАТЫ */ ?>
                <div class="form-group">
                    <?php echo $model->payment_status ? '<fieldset disabled>' : ''; // Если заказ уже оплачен ?>
                    <label><?= Yii::t('common', 'Payment Method') ?></label>
                    <?php echo Html::dropDownList('payment_id', $model->payment_id, $paymentList, [
                        'prompt' => '',
                        'data-id' => $model->id,
                        'class' => 'orderField form-control',
                        'style' => 'width: 100%'
                    ]) ?>
                    <?php echo $model->payment_status ? '</fieldset>' : '' ?>
                </div>

                <?php /* ВАЛЮТА */ ?>
                <div class="form-group">
                    <label><?= Yii::t('common', 'Currency') ?></label>
                    <?php echo Html::dropDownList('currency_code', $model->currency_code, $currencyCodeList, [
                        'data-id' => $model->id,
                        'class' => 'form-control',
                        'style' => 'width: 100%',
                    ]) ?>
                    <div style="padding: 2px 16px; font-size: 12px; color: rgba(0, 0, 0, 0.54);"><?= $model->time_of_order_code ?? '' ?></div>
                </div>

                <?php /* КУРС */ ?>
                <div class="form-group mdc-text-field">
                    <label class="mdc-floating-label mdc-floating-label--float-above">Курс к USD</label>
                    <?php echo Html::textInput('currency_rate', $model->currency_rate, [
                        'data-id' => $model->id,
                        'class' => 'form-control mdc-text-field__input',
                        'style' => 'width: 100%',
                    ]) ?>
                    <div style="padding: 2px 13px; font-size: 12px; color: rgba(0, 0, 0, 0.54);"><?= $model->time_of_order_rate?? '' ?></div>
                </div>

                <?php /* СКИДКА */ ?>
                <div class="form-group mdc-text-field">
                    <label class="mdc-floating-label mdc-floating-label--float-above">Скидка, %</label>
                    <?php echo Html::textInput('sale', $model->sale, [
                        'data-id' => $model->id,
                        'class' => 'form-control orderField orderMoneyField mdc-text-field__input',
                        'style' => 'width: 100%',
                        'type' => 'number',
                    ]) ?>
                </div>

            </div>
        </div>

        <?php /* ДОСТАВКА */ ?>
        <div class="col-md-4">
            <div class="mdc-card mdc-card--outlined card">

                <div class="mdc-layout-grid">

                    <h3 class="mdc-typography--headline6" style="padding-top: 0;">Доставка</h3>

                    <div class="mdc-layout-grid__inner">

                        <div class="mdc-layout-grid__cell--span-12">
                            <div class="form-group">
                                <label style="overflow: hidden"><?= Yii::t('common', 'Delivery Method') ?></label>
                                <?php echo Html::dropDownList('delivery_id', $model->delivery_id, $deliveryList, [
                                    'prompt' => '',
                                    'data-id' => $model->id,
                                    'class' => 'orderField form-control',
                                ]) ?>
                            </div>
                        </div>

                        <div class="mdc-layout-grid__cell--span-12">
                            <div class="form-group">
                                <label style="overflow: hidden; -ms-text-overflow: ellipsis; text-overflow: ellipsis; white-space: nowrap;"><?= Yii::t('common', 'Transport Company') ?></label>
                                <?php echo Html::dropDownList('transport_company_id', $model->transport_company_id, $transportCompanyList, [
                                    'prompt' => '',
                                    'data-id' => $model->id,
                                    'class' => 'orderField form-control',
                                ]) ?>
                            </div>
                        </div>

                        <div class="mdc-layout-grid__cell--span-12">
                            <div class="form-group mdc-text-field mdc-text-field--with-trailing-icon" style="width: 100%;">
                                <label class="mdc-floating-label mdc-floating-label--float-above"><?= Yii::t('common', 'Track Code') ?></label>
                                <?php echo Html::textInput('track_code', $model->track_code, [
                                    'data-id' => $model->id,
                                    'class' => 'orderField form-control mdc-text-field__input orderField',
                                ]) ?>
                                <i class="mdc-text-field__icon far fa-copy material-icons" tabindex="0" role="button" onclick="copyToClipboard('<?= $model->track_code ?>')"></i>
                            </div>
                            <?php if (isset($model->track_code) && $model->transportCompany) { ?>
                                <div><?php
                                    echo Html::a(
                                        $model->transportCompany->name,
                                        $model->transportCompany->tracking_url . $model->track_code,
                                        ['target' => '_blank']
                                    ) ?></div>
                            <?php } ?>
                        </div>

                        <div class="mdc-layout-grid__cell--span-6">
                            <div class="form-group">
                                <label title="Стоимость доставки, объявленная клиенту на этапе заказа">Стоимость для клиента (в&nbsp;валюте заказа)</label>
                                <?php if ($model->delivery_cost) {
                                    echo Html::textInput('delivery_cost', Yii::$app->formatter->asCommaSeparatedFloat($model->delivery_cost), [
                                        'data-id' => $model->id,
                                        'class' => 'orderMoneyField form-control',
                                        'style' => 'width: 100%; text-align: right'
                                    ]);
                                } else {
                                    echo Html::textInput('delivery_cost', $model->delivery_cost, [
                                        'data-id' => $model->id,
                                        'class' => 'orderMoneyField form-control',
                                        'style' => 'width: 100%; text-align: right',
                                    ]);
                                } ?>
                            </div>
                        </div>

                        <div class="mdc-layout-grid__cell--span-6">
                            <div class="form-group">
                                <label><?= Yii::t('common', 'Delivery Cost RU') . ', ₽' ?></label>
                                <?php if ($model->delivery_cost_ru) {
                                    echo Html::textInput('delivery_cost_ru', Yii::$app->formatter->asCommaSeparatedFloat($model->delivery_cost_ru), [
                                        'data-id' => $model->id,
                                        'class' => 'orderMoneyField form-control',
                                        'style' => 'width: 100%; text-align: right'
                                    ]);
                                } else {
                                    echo Html::textInput('delivery_cost_ru', $model->delivery_cost_ru, [
                                        'data-id' => $model->id,
                                        'class' => 'orderMoneyField form-control',
                                        'style' => 'width: 100%; text-align: right',
                                    ]);
                                } ?>
                            </div>
                        </div>

                        <div class="mdc-layout-grid__cell--span-6">
                            <div class="form-group">
                                <label><?= Yii::t('common', 'Delivery Cost BY') . ', BYN' ?></label>
                                <?php if ($model->delivery_cost_by) {
                                    echo Html::textInput('delivery_cost_by', Yii::$app->formatter->asCommaSeparatedFloat($model->delivery_cost_by), [
                                        'data-id' => $model->id,
                                        'class' => 'orderMoneyField form-control',
                                        'style' => 'width: 100%; text-align: right'
                                    ]);
                                } else {
                                    echo Html::textInput('delivery_cost_by', $model->delivery_cost_by, [
                                        'data-id' => $model->id,
                                        'class' => 'orderMoneyField form-control',
                                        'style' => 'width: 100%; text-align: right',
                                    ]);
                                } ?>
                            </div>
                        </div>

                        <div class="mdc-layout-grid__cell--span-6">
                            <div class="form-group">
                                <label><?= Yii::t('common', 'Delivery Cost US') ?></label>
                                <?php if ($model->delivery_cost_us) {
                                    echo Html::textInput('delivery_cost_us', Yii::$app->formatter->asCommaSeparatedFloat($model->delivery_cost_us), [
                                        'data-id' => $model->id,
                                        'class' => 'orderMoneyField form-control',
                                        'style' => 'width: 100%; text-align: right'
                                    ]);
                                } else {
                                    echo Html::textInput('delivery_cost_us', $model->delivery_cost_us, [
                                        'data-id' => $model->id,
                                        'class' => 'orderMoneyField form-control',
                                        'style' => 'width: 100%; text-align: right',
                                    ]);
                                } ?>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

        <div class="col-md-4">
            <div class="mdc-card mdc-card--outlined card" style="padding: 16px">
                <?php try {
                    echo DetailView::widget([
                        'id' => 'orderView',
                        'model' => $model,
                        'options' => [
                            'class' => 'table table-bordered detail-view',
                        ],

                        'attributes' => [
                            // 'id',
                            // 'created_at:datetime',
                            [
                                'label' => Yii::t('common', 'Price Type'),
                                'format' => 'raw',
                                'value' => function (Order $order) use ($priceTypeList) {
                                    return Html::dropDownList('price_type', $order->price_type, $priceTypeList, [
                                        'data-id' => $order->id,
                                        'class' => 'orderMoneyField',
                                    ]);
                                },
                            ],
                            [
                                'attribute' => 'changed_wholesale_price_type',
                                'label' => Yii::t('common', 'Changed Wholesale Price Type'),
                                'format' => 'boolean',
                            ],
                            // 'name',
                            // 'phone',
                            // 'address:ntext',
                            /*[
                                'label' => Yii::t('common', 'Email'),
                                'format' => 'raw',
                                'value' => function (Order $order) {
                                    return Html::textInput('email', $order->email, [
                                        'data-id' => $order->id,
                                        'class' => 'orderField',
                                    ]);
                                },
                            ],*/
                            [
                                'label' => Yii::t('common', 'Delivery Cost Total'),
                                'format' => 'commaSeparatedFloat',
                                'value' => function (Order $order) {
                                    return $order->delivery_cost_total;
                                },
                            ],
                            [
                                'label' => Yii::t('common', 'Manager'),
                                'format' => 'raw',
                                'value' => function (Order $order) use ($userManagerList) {
                                    return Html::dropDownList('manager_id', $order->manager_id, $userManagerList, [
                                        'prompt' => '',
                                        'data-id' => $order->id,
                                        'class' => 'orderField',
                                    ]);
                                },
                            ],
                            [
                                'label' => Yii::t('common', 'Payment status'),
                                'format' => 'raw',
                                'value' => function (Order $order) {
                                    return Html::dropDownList('payment_status', $order->payment_status, PaymentStatus::listData(), [
                                        'data-id' => $order->id,
                                        'class' => 'orderField',
                                    ]);
                                },
                            ],
                        ],
                    ]);
                } catch (Exception $e) {
                } ?>
            </div>
        </div>
    </div>

    <hr style="border-style: dashed; border-color: rgba(0, 0, 0, .38)">

    <h2><?= Yii::t('backend', 'Products') ?></h2>

    <p>
        <?= Html::a('<i class="fas fa-cart-plus"></i> ' . Yii::t('backend', 'Add'),
            ['order/add', 'id' => $model->id],
            ['class' => 'mdc-button']) ?>

        <?php if (Yii::$app->user->can('topManager')) {
            echo Html::a(Yii::t('backend', 'Print check'),
                ['order/print-check', 'id' => $model->id],
                ['class' => 'mdc-button']
            );

            in_array(null, $model->getAttributes(['name', 'address', 'phone', 'payment_id', 'delivery_id'])) ? $classDisabled = "disabled" : $classDisabled = '';

            if (isset($model->delivery->country) && $model->delivery->country == Country::BELARUS) {
               echo Html::a(Yii::t('backend', 'Print Belpost form'),
                   ['order/create-postal-sending-form', 'order_id' => $model->id],
                   ['class' => 'mdc-button' . $classDisabled, 'style' => 'margin-left:5px;']);
            }
        } ?>

        <span class="mdc-button"
            onclick="copyToClipboard('<?php echo
                date("d.m.Y")
                . '\t\t\t\t\t'
                . $model->name
                . '\t'
                . $model->address
                . '\t\t'
                . $model->transportCompany['name']
                . '\t\t'
                . '№ ' . $model->salesReceipt['check_number'] . ' от ' . date('d.m.Y', $model->salesReceipt['created_at'])
            ?>')">Скопировать для Иры
        </span>
    </p>
    
    <div id="orderProductTarget">
        <div id="orderProductContainer">
            <?php try {
                echo GridView::widget([
                    'id' => 'orderProductView',
                    'summary' => false,
                    'dataProvider' => $dataProvider,
                    'rowOptions' => function (OrderProduct $orderProduct) {
                        switch ($orderProduct->courier_status) {
                            case CourierStatus::NOT_IN_STOCK:
                                return ['class' => 'danger'];
                                break;
                            /**
                             * @see https://bitbucket.org/ryhor123/online-store/commits/80eb2192544578b34a172bb38d4bd6a1c8281d13#chg-common/enums/CourierStatus.php
                             * @see https://prnt.sc/j79hwk
                             */
                            // case CourierStatus::WAITING:
                            //     return ['class' => 'warning'];
                            //     break;
                            /*case CourierStatus::OTHER_COLOR:
                                return ['class' => 'info'];
                                break;*/
                            case CourierStatus::STAFFED:
                                return ['class' => 'success'];
                                break;
                            case CourierStatus::IN_STOCK:
                                return ['class' => 'success'];
                                break;
                            case CourierStatus::SENT_TO_CLIENT:
                                return ['class' => 'success'];
                                break;
                        }
                    },
                    'tableOptions' => [
                        'id' => 'orderProductTable',
                        'class' => 'table table-bordered',
                    ],

                    'columns' => [
                       /* [
                            'label' => 'yii\grid\ActionColumn',
                            'template' => '{update}',
                            'buttons' => [
                                'update' => function ($model) {
                                    return Html::a('<span class="glyphicon glyphicon-pencil"></span>', ['product/update', 'id' => $model->product_id]);
                                },
                            ],
                        ],*/
                        [
                            'label' => 'Изображение',
                            'format' => 'raw',
                            'value' => function (OrderProduct $orderProduct) {
                                $pathPhoto = $orderProduct->product->getFirstPhotoHref(90, 120);
                                return Html::img($pathPhoto);
                            },
                        ],
                        [
                            'label' => 'Название',
                            'value' => function (OrderProduct $orderProduct) {
                                $buttons = Html::a('<i class="material-icons">file_copy</i>', null, [
                                        'onclick' => 'copyToClipboard("'
                                            . $orderProduct->product->brand->name . ' ' . $orderProduct->product->sku . ', размер ' . $orderProduct->size . ', '
                                            . $orderProduct->product->getFirstPhotoHref() . ' наличие и отложить.'
                                            . '")',
                                        'class' => 'mdc-button',
                                        'style' => 'margin-bottom:5px;'
                                    ]
                                );

                                if ($orderProduct->product->vendor->contact_method) {
                                    switch ($orderProduct->product->vendor->contact_method) {
                                        case VendorContactMethod::SKYPE :
                                            {
                                                if (isset($orderProduct->product->vendor->skype)) {
                                                    $buttons .= '<div id="SkypeButton_Call_'
                                                        . $orderProduct->product->vendor->skype
                                                        . $orderProduct->id
                                                        . '" class="skype-button-wrapper mdc-button">
                                                            <script type="text/javascript">
                                                                Skype.ui({
                                                                    "name": "chat",
                                                                    "element": "SkypeButton_Call_' . $orderProduct->product->vendor->skype . $orderProduct->id . '",
                                                                    "participants": ["' . $orderProduct->product->vendor->skype . '"]
                                                                    //"imageSize": 24
                                                                });
                                                            </script>
                                                        </div>';
                                                }
                                            };
                                            break;
                                        case VendorContactMethod::VIBER :
                                            {
                                                if (isset($orderProduct->product->vendor->viber)) {
                                                    $buttons .= '<div class="btn btn-default">
                                                            <a href="viber://chat?number=' . $orderProduct->product->vendor->viber . '" style="color:#8A2BE2;"><i class="fab fa-viber""></i> Viber</a>
                                                         </div>';
                                                }
                                            };
                                            break;
                                    }
                                } elseif (isset($orderProduct->product->vendor->skype)) { // если тип связи с поставщиком не выбран, но есть скайп
                                    $buttons .= '<div id="SkypeButton_Call_' . $orderProduct->product->vendor->skype . $orderProduct->id . '" class="skype-button-wrapper mdc-button">
                                                    <script type="text/javascript">
                                                        Skype.ui({
                                                            "name": "chat",
                                                            "element": "SkypeButton_Call_' . $orderProduct->product->vendor->skype . $orderProduct->id . '",
                                                            "participants": ["' . $orderProduct->product->vendor->skype . '"]
                                                            //"imageSize": 24
                                                        });
                                                    </script>
                                                </div>';
                                }

                                $buttons .= Html::a('<i class="material-icons">edit</i>',
                                    ['product/update', 'id' => $orderProduct->product_id],
                                    ['class' => 'mdc-button']
                                );

                                return '<div>' . $orderProduct->product->brand->name . ' ' . $orderProduct->product->sku . ' ' . $orderProduct->product->manufacturer_color
                                    . '<span style="color: rgba(0, 0, 0, 0.54); padding-left: 8px" data-toggle="tooltip" title="Размер">' . $orderProduct->size . '</span></div>' . ($buttons ?? '');

                            },
                            'format' => 'raw',
                        ],
                        /*[
                            'label' => 'Размер',
                            'value' => 'size',
                        ],
                        [
                            'label' => 'Количество',
                            'format' => 'raw',
                            'value' => 'quantity',
                        ],
                        [
                            'label' => 'Дата поступления товара на склад',
                            'format' => 'raw',
                            'value' => function (OrderProduct $orderProduct) {
                                return DatePicker::widget([
                                    'name' => 'stocked_at',
                                    'value' => ($orderProduct->stocked_at)
                                        ? date('Y-m-d', $orderProduct->stocked_at)
                                        : null,
                                    'type' => DatePicker::TYPE_INPUT,
                                    'pluginOptions' => [
                                        'autoclose' => true,
                                        'format' => 'yyyy-mm-dd',
                                    ],
                                    'options' => [
                                        'data-id' => $orderProduct->id,
                                    ],
                                ]);
                            },
                        ],*/
                        [
                            'header' => 'Цена /<br>Скидка /<br>Цена со скидкой',
                            'headerOptions' => ['style' => 'text-align: end'],
                            'value' => function (OrderProduct $orderProduct) use (&$totalPrice, &$totalSafePrice, $model) {
                                $safeFinalPrice = $orderProduct->getSafeFinalPrice($model->currency_rate, $model->price_type);
                                $finalPrice = $orderProduct->getFinalPrice($model->currency_rate, $model->price_type);

                                static $totalPrice;
                                static $totalSafePrice;
                                $totalPrice += $finalPrice;
                                $totalSafePrice += $safeFinalPrice;

                                return '<div>'
                                    . Yii::$app->formatter->asCurrency($safeFinalPrice, $model->currency_code)
                                    . '</div>'
                                    . '<div>'
                                    . ($orderProduct->sale ? ($orderProduct->sale . ' %') : '—')
                                    . '</div>'
                                    . '<div>'
                                    . Yii::$app->formatter->asCurrency($finalPrice, $model->currency_code)
                                    . '</div>';
                            },
                            'format' => 'raw',
                            'contentOptions' => ['style' => 'text-align: end']
                        ],
                        /*[
                            'label' => 'Скидка',
                            'value' => function (OrderProduct $orderProduct) {
                                return $orderProduct->sale ? ($orderProduct->sale . '%') : '—';
                            },
                        ],
                        [
                            'label' => 'Цена со скидкой',
                            'value' => function (OrderProduct $orderProduct) use (&$totalPrice, &$totalSafePrice, $model) {
                                $orderProduct->priceFinal = $orderProduct->getFinalPrice($model->currency_rate, $model->price_type);
                                static $totalPrice;
                                static $totalSafePrice;
                                $totalPrice += $orderProduct->priceFinal;
                                $totalSafePrice += $orderProduct->getSafeFinalPrice($model->currency_rate, $model->price_type);
                                return Yii::$app->formatter->asCurrency($orderProduct->priceFinal, $model->currency_code);
                            },
                        ],*/
                        /*[
                            'label' => 'Стоимость',
                            'value' => function (OrderProduct $orderProduct) use (&$totalPrice, $model) {
                                $orderProductFinalPrice = $orderProduct->priceFinal * $orderProduct->quantity;
                                static $totalPrice;
                                $totalPrice += $orderProductFinalPrice;
                                return Yii::$app->formatter->asCurrency($orderProductFinalPrice, $model->currency_code);
                            },
                        ],*/
                        [
                            'label' => 'Статус товара',
                            'format' => 'raw',
                            'value' => function (OrderProduct $orderProduct) use ($model) {
                                switch ($orderProduct->courier_status) {
                                    case CourierStatus::ORDERED: // Товар заказан
                                        $buttons = Html::button('Отсутствует у поставщика', [
                                            'name' => 'courier_status',
                                            'class' => 'btn btn-default orderProductField',
                                            'style' => 'width: 50%; overflow: hidden; -ms-text-overflow: ellipsis; text-overflow: ellipsis;',
                                            'data-id' => $orderProduct->id,
                                            'value' => CourierStatus::NOT_IN_STOCK,
                                        ]);
                                        $buttons .= Html::button('Резерв', [
                                            'name' => 'courier_status',
                                            'class' => 'btn btn-success orderProductField',
                                            'style' => 'width: 50%; overflow: hidden; -ms-text-overflow: ellipsis; text-overflow: ellipsis;',
                                            'data-id' => $orderProduct->id,
                                            'value' => CourierStatus::RESERVE,
                                        ]);
                                        break;
                                    case CourierStatus::RESERVE: // Заказ согласован с клиентом
                                        if ($orderProduct->order->order_status_id === OrderStatus::PROCESSING) {
                                            $buttons = Html::button('Снять с резерва', [
                                                'name' => 'courier_status',
                                                'class' => 'btn btn-default orderProductField',
                                                'style' => 'width: 50%; overflow: hidden; -ms-text-overflow: ellipsis; text-overflow: ellipsis;',
                                                'data-id' => $orderProduct->id,
                                                'value' => CourierStatus::REMOVE_RESERVE,
                                            ]);

                                            // если предоплата
                                            if (in_array($model->payment_id, Payment::getTypesPrepayment())) {
                                                // если оплачено
                                                if ($model->payment_status == PaymentStatus::PAID) {
                                                    $buttons .= Html::button('Забираем 100 %', [
                                                        'name' => 'courier_status',
                                                        'class' => 'btn btn-success orderProductField',
                                                        'style' => 'width: 50%; overflow: hidden; -ms-text-overflow: ellipsis; text-overflow: ellipsis;',
                                                        'data-id' => $orderProduct->id,
                                                        'value' => CourierStatus::IN_PROCESSING,
                                                    ]);
                                                } else { // не оплачено
                                                    $buttons .= Html::button('Забираем 99 %', [
                                                        'name' => 'courier_status',
                                                        'class' => 'btn btn-success orderProductField',
                                                        'style' => 'width: 50%; overflow: hidden; -ms-text-overflow: ellipsis; text-overflow: ellipsis;',
                                                        'data-id' => $orderProduct->id,
                                                        'value' => CourierStatus::TAKE_AWAY,
                                                    ]);
                                                }
                                            } else { // если наложенный платёж
                                                $buttons .= Html::button('Забираем 100 %', [
                                                    'name' => 'courier_status',
                                                    'class' => 'btn btn-success orderProductField',
                                                    'style' => 'width: 50%; overflow: hidden; -ms-text-overflow: ellipsis; text-overflow: ellipsis;',
                                                    'data-id' => $orderProduct->id,
                                                    'value' => CourierStatus::IN_PROCESSING,
                                                ]);
                                            }
                                        } else {
                                            $buttons = '';
                                        }
                                        break;
                                    default:
                                        $buttons = '';
                                };

                                in_array($orderProduct->courier_status, [CourierStatus::ORDERED, CourierStatus::RESERVE]) ? $disabledOption = 'disabled' : $disabledOption = '';

                                // если никто из менеджеров не взял заказ, то не показываем кнопки
                                $model->responsible ?: $buttons = '';

                                return Html::dropDownList('courier_status', $orderProduct->courier_status, CourierStatus::listData(), [
                                        'prompt' => '',
                                        'data-id' => $orderProduct->id,
                                        'class' => 'orderProductField form-control',
                                        'style' => 'width: auto',
                                        $disabledOption => '',
                                    ])
                                    . $buttons;
                            },
                        ],
                        [
                            'label' => 'Комментарий',
                            'format' => 'raw',
                            'value' => function (OrderProduct $orderProduct) {
                                return Html::textarea('courier_comment', $orderProduct->courier_comment, [
                                    'data-id' => $orderProduct->id,
                                    'class' => 'orderProductField form-control',
                                ]);
                            },
                        ],
                        [
                            'label' => 'Платёж поставщику',
                            'format' => 'raw',
                            'value' => function (OrderProduct $orderProduct) {
                                return Html::dropDownList('payment_method', $orderProduct->payment_method, PaymentMethod::listData(), [
                                    'prompt' => '',
                                    'data-id' => $orderProduct->id,
                                    'class' => 'orderProductField form-control',
                                    'style' => 'width: auto'
                                ]);
                            },
                        ],
                        [
                            'label' => Yii::t('common', 'Vendor Status'),
                            'value' => function (OrderProduct $orderProduct) {
                                return isset($orderProduct->vendor_status) ? \common\enums\OrderProductVendorStatus::getLabel($orderProduct->vendor_status) : '';
                            },
                        ],
                        [
                            'label' => Yii::t('common', 'Vendor Comment'),
                            /*'value' => 'vendor_comment',*/
                            'value' => function (OrderProduct $orderProduct) {
                                return isset($orderProduct->vendor_comment) ? $orderProduct->vendor_comment : '';
                            }
                        ],
                        [
                            'class' => 'yii\grid\ActionColumn',
                            'template' => '{view} {delete}',

                            'buttons' => [
                                'view' => function ($url, $model, $key) {
                                    return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['product/view', 'id' => $model->product_id]);
                                },

                                'update' => function ($url, $model, $key) {
                                    return Html::a('<span class="glyphicon glyphicon-pencil"></span>', ['product/update', 'id' => $model->product_id]);
                                },

                                'delete' => function ($url, $model, $key) {
                                    return Html::a('<span class="glyphicon glyphicon-trash"></span>', ['order-product/delete', 'id' => $key, 'order_id' => $model->order_id], [
                                        'data' => [
                                            'confirm' => Yii::t('backend', 'Are you sure you want to delete this item?'),
                                            'method' => 'post',
                                        ],
                                    ]);
                                },
                            ],
                        ],
                    ],
                ]);
            } catch (Exception $e) {
            } ?>

            <div class="row">
                <div class="order-totals col-md-3" style="display: flex; flex-direction: column; float: right">
                    <span id="orderProductTotal" style="display: flex; justify-content: space-between;">
                        <span>Стоимость товаров:</span>
                        <span><?= Yii::$app->formatter->asCurrency($totalSafePrice, $model->currency_code) ?></span>
                    </span>
                    <div id="orderProductTotal" style="display: flex; justify-content: space-between;">
                        <span>Скидка:</span>
                        <span><?= Yii::$app->formatter->asCurrency($totalSafePrice - $totalPrice, $model->currency_code) ?></span>
                    </div>
                    <div id="orderProductTotal" style="display: flex; justify-content: space-between;">
                        <span>Стоимость со скидкой:</span>
                        <span><?= Yii::$app->formatter->asCurrency($totalPrice, $model->currency_code) ?></span>
                    </div>
                    <div id="orderProductTotal" style="display: flex; justify-content: space-between;">
                        <span>Доставка:</span>
                        <span><?= Yii::$app->formatter->asCurrency($model->delivery_cost, $model->currency_code) ?></span>
                    </div>
                    <hr style="width: 100%">
                    <div id="orderProductTotal" style="display: flex; justify-content: space-between;">
                        <span>Итого со скидкой и доставкой:</span>
                        <span><?= Yii::$app->formatter->asCurrency($totalPrice + $model->delivery_cost, $model->currency_code) ?></span>
                    </div>
                </div>
            </div>

            <hr style="border-style: dashed; border-color: rgba(0, 0, 0, .38)">

            <div>
                <h2 class="mdc-typography--headline6">Удалённые товары</h2>
                <div>
                    <?= GridView::widget([
                        'id' => 'deleteOrderProductView',
                        'summary' => false,
                        'dataProvider' => $dataProviderDeleteOrderProducts,
                        'rowOptions' => function (OrderProduct $orderProduct) {
                            switch ($orderProduct->courier_status) {
                                case CourierStatus::NOT_IN_STOCK:
                                    return ['class' => 'danger'];
                                    break;
                                case CourierStatus::STAFFED:
                                    return ['class' => 'success'];
                                    break;
                                case CourierStatus::IN_STOCK:
                                    return ['class' => 'success'];
                                    break;
                                case CourierStatus::SENT_TO_CLIENT:
                                    return ['class' => 'success'];
                                    break;
                            }
                        },
                        'tableOptions' => [
                            'id' => 'deleteOrderProductTable',
                            'class' => 'table table-bordered',
                        ],

                        'columns' => [
                            [
                                'label' => 'Изображение',
                                'format' => 'raw',
                                'value' => function (OrderProduct $orderProduct) {
                                    $pathPhoto = $orderProduct->product->getFirstPhotoHref(90, 120);
                                    return Html::img($pathPhoto);
                                },
                            ],
                            [
                                'label' => 'Название',
                                'value' => function (OrderProduct $orderProduct) {
                                    $buttons = Html::a('<span class="glyphicon glyphicon-copy"></span>&nbsp;Копировать', null, [
                                            'onclick' => 'copyToClipboard("'
                                                . $orderProduct->product->brand->name . ' ' . $orderProduct->product->sku  . ', размер ' . $orderProduct->size . ', '
                                                . $orderProduct->product->getFirstPhotoHref() . ' наличие и отложить.'
                                                . '")',
                                            'class' => 'btn btn-default',
                                            'style' => 'width: 100%; overflow: hidden; -ms-text-overflow: ellipsis; text-overflow: ellipsis; display:block; margin-bottom:5px;'
                                        ]
                                    );

                                    if ($orderProduct->product->vendor->contact_method) {
                                        switch ($orderProduct->product->vendor->contact_method) {
                                            case VendorContactMethod::SKYPE :
                                                {
                                                    if (isset($orderProduct->product->vendor->skype)) {
                                                        $buttons .= '<div id="SkypeButton_Call_' . $orderProduct->product->vendor->skype . $orderProduct->id . '" class="skype-button-wrapper btn btn-default">
                                                            <script type="text/javascript">
                                                                Skype.ui({
                                                                    "name": "chat",
                                                                    "element": "SkypeButton_Call_' . $orderProduct->product->vendor->skype . $orderProduct->id . '",
                                                                    "participants": ["' . $orderProduct->product->vendor->skype . '"]
                                                                    //"imageSize": 24
                                                                });
                                                            </script>
                                                        </div>';
                                                    }
                                                };
                                                break;
                                            case VendorContactMethod::VIBER :
                                                {
                                                    if (isset($orderProduct->product->vendor->viber)) {
                                                        $buttons .= '<div class="btn btn-default">
                                                            <a href="viber://chat?number=' . $orderProduct->product->vendor->viber . '" style="color:#8A2BE2;"><i class="fab fa-viber""></i> Viber</a>
                                                         </div>';
                                                    }
                                                };
                                                break;
                                        }
                                    } elseif (isset($orderProduct->product->vendor->skype)) { // если тип связи с поставщиком не выбран, но есть скайп
                                        $buttons .= '<div id="SkypeButton_Call_' . $orderProduct->product->vendor->skype . $orderProduct->id . '" class="skype-button-wrapper btn btn-default">
                                                            <script type="text/javascript">
                                                                Skype.ui({
                                                                    "name": "chat",
                                                                    "element": "SkypeButton_Call_' . $orderProduct->product->vendor->skype . $orderProduct->id . '",
                                                                    "participants": ["' . $orderProduct->product->vendor->skype . '"]
                                                                    //"imageSize": 24
                                                                });
                                                            </script>
                                                        </div>';
                                    }

                                    return '<div>' . $orderProduct->product->brand->name . ' ' . $orderProduct->product->sku . ' ' . $orderProduct->product->manufacturer_color
                                        . '<span style="color: rgba(0, 0, 0, 0.54); padding-left: 8px" data-toggle="tooltip" title="Размер">' . $orderProduct->size . '</span></div>' . ($buttons ?? '');
                                },
                                'format' => 'raw',
                            ],
                            [
                                'label' => 'Цена',
                                'value' => function (OrderProduct $orderProduct) use ($model) {
                                    $orderProduct->priceFinal = $orderProduct->getSafeFinalPrice($model->currency_rate, $model->price_type);
                                    return Yii::$app->formatter->asCurrency($orderProduct->priceFinal, $model->currency_code);
                                },
                            ],
                            [
                                'label' => 'Скидка',
                                'value' => function (OrderProduct $model) {
                                    return $model->sale ? ($model->sale . '%') : '—';
                                },
                            ],
                            [
                                'label' => 'Цена со скидкой',
                                'value' => function (OrderProduct $orderProduct) use (&$totalPrice, &$totalSafePrice, $model) {
                                    $orderProduct->priceFinal = $orderProduct->getFinalPrice($model->currency_rate, $model->price_type);
                                    return Yii::$app->formatter->asCurrency($orderProduct->priceFinal, $model->currency_code);
                                },
                            ],
                            [
                                'label' => 'Статус товара',
                                'format' => 'raw',
                                'value' => function (OrderProduct $orderProduct) use ($model) {
                                     return CourierStatus::getLabel($orderProduct->courier_status);
                                },
                            ],
                            [
                                'label' => 'Комментарий',
                                'format' => 'raw',
                                'value' => function (OrderProduct $orderProduct) {
                                    return $orderProduct->courier_comment;
                                },
                            ],
                            [
                                'label' => 'Платёж поставщику',
                                'format' => 'raw',
                                'value' => function (OrderProduct $orderProduct) {
                                    return PaymentMethod::getLabel($orderProduct->payment_method);
                                },
                            ],
                            [
                                'label' => Yii::t('common', 'Vendor Status'),
                                'value' => function (OrderProduct $orderProduct) {
                                    return isset($orderProduct->vendor_status) ? \common\enums\OrderProductVendorStatus::getLabel($orderProduct->vendor_status) : '';
                                },
                            ],
                            [
                                'label' => Yii::t('common', 'Vendor Comment'),
                                'value' => function (OrderProduct $orderProduct) {
                                    return isset($orderProduct->vendor_comment) ? $orderProduct->vendor_comment : '';
                                }
                            ],
                            [
                                'class' => 'yii\grid\ActionColumn',
                                'template' => '{revert}',
                                'buttons' => [
                                    'revert' => function ($url, $model, $key) {
                                        return Html::a('<span class="glyphicon glyphicon-repeat"></span>', ['order-product/revert', 'id' => $key, 'order_id' => $model->order_id], [
                                            'data' => [
                                                'confirm' => 'Вернуть в заказ удалённый товар?',
                                                'method' => 'post',
                                            ],
                                        ]);
                                    },
                                ],
                            ],
                        ],
                    ]); ?>
                </div>
            </div>

        </div>
    </div>
</div>

<?php
Modal::begin([
    'header' => '<h3>Причина архивации заказа</h3>',
    'id' => 'modal',
    'size' => 'modal-lg',
]);

$form = ActiveForm::begin([
    'id' => 'archive-reason-form',
    'action' => 'archive-order',
]); ?>
 <?php $archiveModel = new ArchivedOrder(); ?>
    <?= $form->field($archiveModel, 'order_archive_reason_id')
        ->radioList(ArrayHelper::map(OrderArchiveReason::find()->where(['active' => STATUS_ACTIVE])->all(),'id','name'),[
            'item' => function ($index, $label, $name, $checked, $value) {
                return "<label><input type=\"radio\" name=\"ArchivedOrder[order_archive_reason_id]\" value=\"$value\">&nbsp;$label</label><br>";
            }], ['maxlength' => true])
        ->label(false);
    ?>
    <?= $form->field($archiveModel, 'order_id')->hiddenInput(['value' => $model->id])->label(false) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

<?php Modal::end();
?>

