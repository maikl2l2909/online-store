<?php

use backend\assets\BackendAsset;
use common\assets\MaterialIcons;
use common\helpers\SmartDateTimeFormatHelper;
use trntv\filekit\widget\Upload;
use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\bootstrap\ActiveForm;
use yii\web\JsExpression;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use backend\assets\ChosenAsset;
use backend\assets\StorageApi;
use common\enums\VendorContactMethod;

$js = <<<JS
$(document).ready(function () {
    $('#product-category_id').change(function () {
        window.location.replace('/vendor/view?id={$model->id}&category_id=' + $(this).val() + '#add');
    });
});
JS;
//end
        
$this->registerJs($js);

ChosenAsset::register($this);
StorageApi::register($this);

/* @var $this yii\web\View */
/* @var $model common\models\Vendor */

$this->title = 'Поставщик ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Vendors'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$this->registerCssFile(appendTimestamp('/css/vendor-view.css'), [
    'depends' => [
        BackendAsset::class,
        MaterialIcons::class
    ]
]);
?>
<style>
    label {
        color: rgba(0, 0, 0, 0.54);
        font-weight: 400;
    }
</style>
<div class="vendor-view mdc-layout-grid">

    <div class="mdc-layout-grid__inner">
        <div class="mdc-layout-grid__cell--span-12">
            <p><?= Html::a(Yii::t('backend', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-default']) ?></p>
        </div>

        <div class="mdc-layout-grid__cell--span-3-desktop">
            <div class="mdc-layout-grid__inner">
                <div class="mdc-layout-grid__cell--span-12">
                    <div class="mdc-card mdc-card--outlined card">
                        <ul class="mdc-list">
                            <li class="mdc-list-item" tabindex="0">
                                <span class="mdc-list-item__graphic material-icons" aria-hidden="true">phone</span>
                                <?php echo $model->phone ?>
                            </li>
                            <li class="mdc-list-item">
                                <span class="mdc-list-item__graphic material-icons" aria-hidden="true"><i class="fab fa-skype"></i></span>
                                <a href="skype:<?php echo $model->skype ?>?chat"><?php echo $model->skype ?></a>
                            </li>
                            <li class="mdc-list-item">
                                <span class="mdc-list-item__graphic material-icons" aria-hidden="true"><i class="fab fa-viber"></i></span>
                                <a href="viber://chat?number=<?= $model->viber ?>"><?= $model->viber ?></a>
                            </li>
                            <li class="mdc-list-item">
                                <label>Метод связи: </label>
                                <?php switch ($model->contact_method) {
                                    case VendorContactMethod::SKYPE : echo VendorContactMethod::getLabel(VendorContactMethod::SKYPE) ; break;
                                    case VendorContactMethod::VIBER : echo VendorContactMethod::getLabel(VendorContactMethod::VIBER) ; break;
                                } ?>
                            </li>
                            <li class="mdc-list-item">
                                <div id="SkypeButton_Call_<?php echo $model->skype ?>_1">
                                    <script type="text/javascript">
                                        Skype.ui({
                                            "name": "chat",
                                            "element": "SkypeButton_Call_<?php echo $model->skype ?>_1",
                                            "participants": ["<?php echo $model->skype ?>"]
                                        });
                                    </script>
                                </div>
                            </li>
                            <li class="mdc-list-item">
                                <span class="mdc-list-item__graphic material-icons" aria-hidden="true">email</span>
                                <?php echo Yii::$app->formatter->asEmail($model->email) ?>
                            </li>
                            <li class="mdc-list-item">
                                <label>Район:</label>
                                <?php echo $model->neighbourhood['name'] ?>
                            </li>
                            <li class="mdc-list-item">
                                <label>Коэффициент неотправок:</label>
                                <?php echo \Yii::$app->formatter->asPercent($model->renouncement_coefficient, 1); ?>
                            </li>
                            <li class="mdc-list-item">
                                <div>Cклад: </div>
                                <div>
                                    <?php
                                    echo isset($model->address) ? $model->address : '';
                                    echo isset($model->city->name) ? ', ' . $model->city->name : '';
                                    echo isset($model->country->name) ? ', ' . $model->country->name : '';
                                    echo isset($model->lat) && isset($model->lon) ? ' (' . $model->lat . ', ' . $model->lon . ')' : '';
                                    ?>
                                </div>
                            </li>
                            <li class="mdc-list-item">
                                <label>Статус: </label>
                                <?php echo $model->status ? 'да' : 'нет'; ?>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="mdc-layout-grid__cell--span-12">
                    <div class="mdc-card mdc-card--outlined card" style="padding: 0 16px 16px">
                        <h3 class="mdc-typography--headline6">Информация</h3>
                        <div class="mdc-typography--body2" style="color: #70757a">
                            <?php echo Yii::$app->formatter->asNtext($model->comment) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mdc-layout-grid__cell--span-9-desktop">
            <!-- Nav tabs -->
            <ul class="nav nav-tabs" role="tablist">
                <li role="presentation" class="active"><a href="#order-products" aria-controls="order-products" role="tab" data-toggle="tab">Заказанные товары</a></li>
                <li role="presentation"><a href="#models" aria-controls="models" role="tab" data-toggle="tab">Модели</a></li>
            </ul>

            <!-- Tab panes -->
            <div class="tab-content">

                <div role="tabpanel" class="tab-pane active" id="order-products">
                    <h1 class="mdc-typography--headline6">Заказанные товары</h1>

                    <?php try {
                        echo GridView::widget([
                            'dataProvider' => $orderProductDataProvider,
                            'filterModel' => $orderProductSearchModel,
                            /*'options' => [
                                'class' => 'grid-view table-responsive'
                            ],*/
                            'rowOptions' => function ($model) {
                                if ($model->order->order_status_id == 6) { // Статус заказа - "В архиве"
                                    return [
                                        'style' => 'color: rgba(0,0,0,.38);',
                                    ];
                                }
                            },
                            'columns' => [
                                [
                                    'attribute' => 'order_id',
                                    'label' => 'Заказ',
                                    'value' => function ($model) {
                                        return Html::a($model->order_id, ['order/view', 'id' => $model->order_id]);
                                    },
                                    'format' => 'raw',
                                    'headerOptions' => ['style' => 'text-align: right'],
                                    'contentOptions' => ['style' => 'text-align: right'],
                                ],
                                [
                                    'label' => 'Дата заказа',
                                    'attribute' => 'orderCreatedAt',
                                    'headerOptions' => ['style' => 'text-align: right'],
                                    'contentOptions' => ['style' => 'text-align: right'],
                                    'value' => function ($model) {
                                        return SmartDateTimeFormatHelper::go($model->order->created_at);
                                    }
                                ],
                                [
                                    'attribute' => 'stocked_at',
                                    'label' => 'Поступление на склад',
                                    'value' => function ($model) {
                                        return SmartDateTimeFormatHelper::go($model->stocked_at);
                                    },
                                    'format' => 'raw',
                                ],
                                [
                                    'label' => 'Модель / Размер',
                                    'attribute' => 'productShortName',
                                    'value' => function ($model) {
                                        return Html::a(sprintf('%s %s %s',$model->product->category->productType->name,  $model->product->brand->name, $model->product->sku),
                                                ['product/view', 'id' => $model->product->id],
                                                [/*'style' => 'color:rgba(0, 0, 0, 0.87)'*/]
                                            )
                                            . '<span style="color:rgba(0, 0, 0, 0.54); padding-left: 8px">' . $model->size . '</span>';
                                    },
                                    'format' => 'raw',
                                ],
                                [
                                    'attribute' => 'courier_status',
                                    'label' => 'Статус курьера',
                                    'value' => function (\common\models\OrderProduct $orderProduct) {
                                        return \common\enums\CourierStatus::getLabel($orderProduct->courier_status);
                                    },
                                    'filter' => \common\enums\CourierStatus::listData(),
                                ],

                                [
                                    'label' => 'Статус товара',
                                    'attribute' => 'status',
                                    'value' => function ($model) {
                                        return \common\enums\OrderProductStatus::getLabel($model->status);
                                    },
                                ],

                                ['class' => 'yii\grid\ActionColumn']
                            ]
                        ]);
                    } catch (Exception $e) {
                    } ?>
                </div>

                <div role="tabpanel" class="tab-pane" id="models">
                    <h2 class="mdc-typography--headline6">Модели</h2>

                    <?php try {
                        echo GridView::widget([
                            'dataProvider' => $dataProvider,
                            'options' => [
                                'class' => 'grid-view table-responsive'
                            ],
                            'columns' => [
                                [
                                    'attribute' => 'id',
                                    'contentOptions' => ['class' => 'text-right'],
                                    'headerOptions' => ['class' => 'text-right']
                                ],
                                // 'vendor_id',
                                'sku',
                                [
                                    'label' => 'Тип товара',
                                    'attribute' => 'category.productType.name'
                                ],
                                /*[
                                    'label' => 'Надкатегория',
                                    'attribute' => 'category.parentCategory.name'
                                ],*/
                                /*[
                                    'label' => 'Категория',
                                    'attribute' => 'category.name'
                                ],*/
                                // 'name',
                                // 'slug',
                                [
                                    'attribute' => 'price',
                                    'contentOptions' => ['class' => 'text-right'],
                                    'headerOptions' => ['class' => 'text-right'],
                                    'format' => ['currency', 'USD'],
                                ],
                                [
                                    'attribute' => 'status',
                                    'label' => 'Показывать на сайте',
                                    'contentOptions' => ['class' => 'text-right'],
                                    'headerOptions' => ['class' => 'text-right']
                                ],
                                [
                                    'attribute' => 'created_at',
                                    'headerOptions' => ['style' => 'text-align: right'],
                                    'contentOptions' => ['style' => 'text-align: right'],
                                    'value' => function ($model) {
                                        return SmartDateTimeFormatHelper::go($model->created_at);
                                    }
                                ],
                                //'updated_at:datetime',
                                //'created_by',
                                //'updated_by',
                                [
                                    'class' => 'yii\grid\ActionColumn',
                                    'template' => '{view} {update} {delete}',
                                    'urlCreator' => function ($action, $model, $key, $index) {
                                        if ($action === 'view') {
                                            return Url::toRoute(['product/view', 'id' => $model->id]);
                                        }
                                        if ($action === 'update') {
                                            return Url::toRoute(['product/update', 'id' => $model->id]);
                                        }
                                        if ($action === 'delete') {
                                            return Url::toRoute(['product/delete', 'id' => $model->id]);
                                        }
                                    }
                                ],
                            ],
                        ]);
                    } catch (Exception $e) {
                    } ?>

                    <hr/>

                    <h2 class="mdc-typography--headline6" id="add"><?= Yii::t('backend', 'Add a new product') ?></h2>

                    <div id="vendorCreateForm" style="min-width: 720px; width: 55%;">
                        <?php $form = ActiveForm::begin(); ?>

                        <?= $form->field($modelProduct, 'category_id')
                            ->dropDownList(ArrayHelper::map($category, 'id', 'name'), ['prompt' => ''])->label(false); ?>

                        <?= $form->field($modelProduct, 'vendor_id')->hiddenInput(['value' => $model->id])->label(false); ?>
                        <?= $form->field($modelProduct, 'brand_id')->dropDownList(ArrayHelper::map($brand, 'id', 'name'), ['prompt' => ''])->label(false); ?>
                        <?= $form->field($modelProduct, 'sku')->textInput(['maxlength' => true, 'class' => 'form-control session-storage']) ?>
                        <?= $form->field($modelProduct, 'name')->textInput(['maxlength' => true, 'class' => 'form-control session-storage']) ?>
                        <?= $form->field($modelProduct, 'slug')->textInput(['maxlength' => true, 'class' => 'form-control session-storage']) ?>
                        <?= $form->field($modelProduct, 'price')->textInput(['maxlength' => true, 'class' => 'form-control session-storage']) ?>
                        <?= $form->field($modelProduct, 'price_discount')->textInput(['maxlength' => true, 'class' => 'form-control session-storage']) ?>
                        <?= $form->field($modelProduct, 'price_discount_active')->checkbox() ?>
                        <?= $form->field($modelProduct, 'description')->textarea(['rows' => 5, 'class' => 'form-control session-storage']) ?>
                        <?= $form->field($productSize, 'size_id')->inline()->checkboxList($sizes) ?>

                        <?= $this->render('/product/_dynamic-form', [
                            'form' => $form,
                            'attributeDynamicModel' => $attributeDynamicModel,
                            'attributes' => $attributes,
                        ]) ?>

                        <?= $form->field($modelProduct, 'status')->checkbox() ?>
                        <?= $form->field($modelProduct, 'photos')->widget(
                            Upload::className(),
                            [
                                'url' => ['/file-storage/upload'],
                                'sortable' => true,
                                'acceptFileTypes' => new JsExpression('/(\.|\/)(gif|jpe?g|png)$/i'),
                                'maxFileSize' => 10000000, // 10 MiB
                                'maxNumberOfFiles' => 30
                            ])->label(Yii::t('backend','Photos'));
                        ?>

                        <div class="form-group">
                            <?= Html::submitButton($modelProduct->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Save'), ['class' => $modelProduct->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
                        </div>

                        <?php ActiveForm::end(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
