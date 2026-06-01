<?php

use backend\assets\BackendAsset;
use common\assets\MaterialIcons;
use common\helpers\CategoryHelper;
use common\models\ProductType;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use kartik\grid\GridView;
use common\models\Brand;
use common\models\Vendor;
use common\models\Category;
use common\models\Product;
use backend\assets\ChosenAsset;
use backend\assets\GridProductTableAsset;
use yii\bootstrap\ActiveForm;
use yii\bootstrap\Modal;
use common\helpers\SmartDateTimeFormatHelper;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\ProductSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $productColors \common\models\Color [] */

ChosenAsset::register($this);
GridProductTableAsset::register($this);
\backend\assets\ProductKeymasterAsset::register($this);

//$this->title = Yii::t('backend', 'Products');
$this->title = 'Товары / Модели';
$this->params['breadcrumbs'][] = $this->title;

$this->registerJs("
 $('#btnColorFilter').on('click', function () {
        $('#modal').modal('show');
    });
");

$this->registerCssFile(appendTimestamp('/css/product-index.css'), [
    'depends' => [
        BackendAsset::class,
        MaterialIcons::class
    ]
]);

?>
<div class="product-index">
    <p>
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center;">
                <?= Html::a('Новый товар', ['create'], ['class' => 'btn btn-success']) ?>

                <?php //!не использовать (если нужен - надо переделать! пакет, который использовался для этого действия
                // Denisyuk\UploadedUrl - стал выдавать 404 ошибку при обновлении композера и в связи с этим был удалён )
                // echo Html::a(Yii::t('backend', 'Load from CSV file'), ['upload'], ['class' => 'btn btn-success']) ?>

                <?php $form = ActiveForm::begin(['action' =>['index'], 'id' => 'productFilterForm', 'method' => 'get', 'options' => ['style' => 'display:inline-flex; margin-left:10px; align-items:center;']]) ?>

                <?= $form->field($searchModel, 'category_id')
                    ->dropDownList(ArrayHelper::map($category, 'id', 'name', 'parentName'), ['prompt' => ''])
                    ->label('Категория') ?>

                <?= $form->field($searchModel, 'productType', ['options' => ['style' => 'margin-left:10px; margin-bottom:15px;']])
                    ->dropDownList(ArrayHelper::map(ProductType::find()->all(),'id', 'name'), ['prompt' => ''])
                    ->label('Тип товара') ?>

                <?= $form->field($searchModel, 'brand_id', ['options' => ['style' => 'margin-left:10px; margin-bottom:15px;']])
                    ->dropDownList(ArrayHelper::map(Brand::find()->all(),'id', 'name'), ['prompt' => ''])
                    ->label('Бренд') ?>

                <?= Html::button('Фильтр по цвету', ['class' => 'btn btn-default', 'id' => 'btnColorFilter', 'style' => 'margin-left:10px;']) ?>

                <?= Html::submitButton('Найти', ['class' => 'btn', 'style' => 'margin-left:10px;']) ?>

                <?= Html::a('Сбросить фильтры', ['index'], ['class' => 'btn btn-default', 'style' => 'margin-left:10px;']) ?>

                <?php Modal::begin(['id' => 'modal', 'size' => 'modal-lg']);
                $sortedColors = \common\helpers\SortColor::sortingColors([], $productColors);
                $hexSortedList = $sortedColors[0];
                $colorNameSortedList = $sortedColors[1];

                echo $form->field($searchModel, 'productColors_ids', ['options' => ['style' => 'padding-left:30px']])->checkboxList($colorNameSortedList,[
                    'item' => function ($index, $label, $name, $checked, $value) use ($hexSortedList) {
                        $check = $checked ? ' checked="checked"' : '';
                        return "<label  style='font-weight: 400;'><input type=\"checkbox\" name=\"ProductSearch[productColors_ids][]\" value=\"$value\"$check><div style='width: 13px; height: 13px; border-radius: 7px; background-color:" . $hexSortedList[$value] . "; display: inline-block; margin:0 5px;'></div>$label</label><br>";
                    }, 'unselect' => null], ['prompt' => 'Выберите цвет...'])->label(false);

                echo Html::submitButton('Найти', ['class' => 'btn btn-success', 'style' => 'margin-left:10px;']);

                Modal::end(); ?>

                <?php ActiveForm::end(); ?>

            </div>
            <div>
                <?= Html::a('Горячие клавиши', 'javascript:void(0);', ['class' => 'btn btn-default', 'onclick' => 'showInfoAlert()']) ?>
            </div>
        </div>
    </p>
    
    <?php foreach ([100, 200, 500, 1000] as $count){
        $params = array_replace($_GET, ['pageSize' => $count]);
        if (isset($params['page'])) unset($params['page']);
        $links[] = Html::a($count, ['product/index', 'per-page' => $params['pageSize']]);
    } ?>
    <p>Выводить по: <?php echo implode(', ', $links); ?> товаров.</p>
    
    <?= GridView::widget([
        'tableOptions' => [
            'id' => 'gridProductTable',
            'class' => 'table table-striped table-bordered',
        ],
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            [
                'class' => 'yii\grid\ActionColumn',
                'controller' => 'product',
                'template' => '{copy}<br>{view}<br>{update}<br>{delete}<br>{duplicate}',
                'buttonOptions' => [
                    'style' => 'font-size: 18px;',
                ],
                'buttons' => [
                    'copy' => function ($url, $model) {
                        return Html::a('<span class="glyphicon glyphicon-copy" style="font-size: 18px;"></span>', $url, ['title' => 'Копировать']);
                    },
                    'duplicate' => function ($url, $model) {
                        return Html::a('<span class="glyphicon glyphicon-duplicate" style="font-size: 18px;"></span>', $url, ['title' => 'Быстрое копирование']);
                    },
                ],
            ],
            [
                'attribute' => 'sku',
                'format' => 'raw',
                'value' => function (Product $model) use ($categoriesArray) {
                        return Html::a($model->brand->name . ' ' . $model->sku, Yii::$app->urlManagerFrontend->createUrl(
                                [
                                    '/product/index',
                                    'slug' => $model->slug,
                                    'categoryPath' => CategoryHelper::getCategoryPath($model->category_id, $categoriesArray)
                                ]
                            ), ['target' => '_blank'])
                         . '<br><span style="color: #65a038">' . ($model->parentCategoryName . ($model->parentCategoryName ? '<br>' : '') . $model->categoryName) . '</span>';

                },
                'contentOptions' => ['class' => 'sku'],
            ],
            [
                'attribute' => 'manufacturer_color',
                'format' => 'raw',
                'value' => function (Product $model) {
                    return Html::textInput('manufacturer_color', $model->manufacturer_color, [
                        'data-id' => $model->id,
                        ]);
                },
                'contentOptions' => ['class' => 'manufacturer_color'],
            ],
            [
                'label' => 'Изображение',
                'format' => 'raw',
                'contentOptions' => ['class' => 'image'],
                'value' => function (Product $model) {
                    $pathPhoto = $model->getFirstPhotoHref(90, 120);
                    $firstPhotoSrc = rtrim(env('STORAGE_HOST_INFO'), '\/\\') . '/source/' . $model->getFirstPhoto();
                    
                    return Html::img($pathPhoto, [
                        'style' => 'cursor: pointer;',
                        'onclick' => "$.alert({title: false, useBootstrap: false, backgroundDismiss: true, content: '<img src=\'{$firstPhotoSrc}\'>',});",
                    ]);
                },
            ],

            [
                'attribute' => 'under_order_status',
                'format' => 'raw',
                'filter' => ['Нет', 'Да'],
                'value' => function (Product $model) {
                    $checked = (bool) $model->under_order_status;
                    return Html::checkbox('under_order_status', $checked, [
                            'data-id' => $model->id,
                    ]);
                },
                'visible' => Yii::$app->user->can('contentManager'),
            ],

            [
                'attribute' => 'under_order_description',
                'format' => 'raw',
                'value' => function (Product $model) {
                    return Html::textarea('under_order_description', $model->under_order_description, [
                       'data-id' => $model->id,
                       'rows' => 2,
                    ]);
                },
                'visible' => Yii::$app->user->can('contentManager'),
            ],

            [
                'label' => Yii::t('backend', 'Sizes'),
                'format' => 'raw',
                'contentOptions' => ['class' => 'groupSizeCheckboxes'],
                'value' => function (Product $model) use ($activatedSizes) {
                    $filledSizes = ArrayHelper::map($model->productSizes, 'id','value');
                    return Html::checkboxList('sizes', array_keys($filledSizes), $activatedSizes, [
                        'itemOptions' => ['data-id' => $model->id],
                        //'tag' => 'ul'
                    ]);
                },
            ],
            
            [
                'attribute' => 'price',
                'format' => 'raw',
                'contentOptions' => ['class' => 'price'],
                'value' => function ($model) {
                    return Html::textInput('price', $model->price, [
                        'data-id' => $model->id,
                        'placeholder' => '0.00',
                    ]);
                },
            ],
            
            [
                'attribute' => 'price_discount',
                'format' => 'raw',
                'contentOptions' => ['class' => 'price_discount'],
                'value' => function (Product $model) {
                    return Html::textInput('price_discount', $model->price_discount, [
                        'data-id' => $model->id,
                        'placeholder' => '0.00',
                    ]);
                },
            ],
            
            [
                'attribute' => 'price_discount_active',
                'format' => 'raw',
                'filter' => ['Нет', 'Да'],
                'contentOptions' => ['class' => 'groupPriceDiscountCheckboxes'],
                'value' => function (Product $model) {
                    $checked = (bool) $model->price_discount_active;
                    return Html::checkbox('price_discount_active', $checked, [
                        'data-id' => $model->id,
                    ]);
                },
            ],
                    
            [
                'attribute' => 'status',
                'format' => 'raw',
                'filter' => ['Нет', 'Да'],
                'contentOptions' => ['class' => 'groupStatusCheckboxes'],
                'value' => function (Product $model) {
                    $checked = (bool) $model->status;
                    return Html::checkbox('status', $checked, [
                        'data-id' => $model->id,
                    ]);
                },
            ],
            
            /**
             * Поле для комментария. Должно быть видно только контент-менеджеру.
             */
            [
                'label' => 'Комментарий',
                'attribute' => 'comment',
                'format' => 'raw',
                'contentOptions' => ['class' => 'comment', 'style' => 'max-width: 125px;'],
                'value' => function (Product $model) {
                    if ($model->category_id == Category::WITHOUT_CATEGORY) {
                        $links = explode(', ', $model->comment);
                        $linksTags = [];
                        foreach ($links as $link) {
                            $linksTags [] = Html::a($link, $link, ['target' => '_blank']);
                        }
                        return implode(', ', $linksTags);
                    } else {
                        return Html::textarea('comment', $model->comment, [
                            'data-id' => $model->id,
                            'style' => 'max-width: 100%;',
                            'rows' => 4,
                        ]);
                    }
                },
                'visible' => Yii::$app->user->can('contentManager'),
            ],
            [
                'attribute' => 'score',
                'format' => 'raw',
                'contentOptions' => ['class' => 'score', 'style' => 'max-width: 50px;'],
                'value' => function (Product $model) {
                    return Html::textInput('score', $model->score, [
                        'data-id' => $model->id,
                        'placeholder' => '0',
                        'style' => 'max-width: 100%;',
                    ]);
                },
            ],
            [
                'label' => 'Коэффициент неотправок',
                'attribute' => 'renouncement_coefficient',
                'format' => ['percent', 1],
                'hAlign' => GridView::ALIGN_RIGHT,
                'visible' => \Yii::$app->user->can('administrator'),
            ],
            [
                'label' => 'Дата добавления',
                'attribute' => 'created_at',
                'format' => 'raw',
                'value' => function (Product $model) {
                    return SmartDateTimeFormatHelper::go($model->created_at);
                },
                'hAlign' => GridView::ALIGN_RIGHT,
                'filter' => \kartik\daterange\DateRangePicker::widget([
                    'model' => $searchModel,
                    'attribute' => 'createdAtRange',
                    'convertFormat' => true,
                    'pluginOptions' => [
                        'locale' => [
                            'format' => 'd.m.Y',
                        ],
                    ],
                ]),
            ],
            [
                'label' => 'Дата обновления',
                'attribute' => 'updated_at',
                'format' => 'raw',
                'value' => function (Product $model) {
                    return SmartDateTimeFormatHelper::go($model->updated_at);
                },
                'hAlign' => GridView::ALIGN_RIGHT,
                'filter' => \kartik\daterange\DateRangePicker::widget([
                    'model' => $searchModel,
                    'attribute' => 'updatedAtRange',
                    'convertFormat' => true,
                    'pluginOptions' => [
                        'locale' => [
                            'format' => 'd.m.Y',
                        ],
                    ],
                ]),
            ],
        ],
    ]); ?>
</div>
