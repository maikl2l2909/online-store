<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use common\models\Category;
use common\models\Product;
use backend\assets\GridProductTableAsset;
use shifrin\noty\NotyAsset;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\ProductSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

GridProductTableAsset::register($this);
NotyAsset::register($this);

//$this->title = Yii::t('backend', 'Products');
$this->title = 'Модели';
$this->params['breadcrumbs'][] = $this->title;

$this->registerCssFile('/css/product.css', ['depends' => [\shipper\assets\ShipperAsset::class]]);

$this->registerJs("
$('.modalButtonProduct').on('click', function () {
    $('#modalProduct').modal('show').find('#modalContentForm').load($(this).attr('value'));
});

$('.modalLinkProduct').on('click', function () {
    event.preventDefault(); 
    $('#modalProduct').modal('show').find('#modalContentForm').load($(this).attr('href'));
});
");
?>

<?= \yii\bootstrap\Html::button('Добавить товар', [
    'value' => \yii\helpers\Url::to(['/product/create-ajax']),
    'class' => 'quick-view btn modalButtonProduct',
    'data-toggle' => "modalProduct",
    'data-target' => "#modalContentForm"
]); ?>
<div class="product-index">
    
    <?php try {
        echo GridView::widget([
            'tableOptions' => [
                'id' => 'gridProductTable',
            ],
            'striped' => false,
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'columns' => [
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
                    'attribute' => 'sku',
                    'format' => 'raw',
                    'value' => function (Product $model) {
                        return $model->sku . '<br><span style="color: #65a038">' . ($model->parentCategoryName . ($model->parentCategoryName ? '<br>' : '') . $model->categoryName) . '</span>';
                    },
                    'contentOptions' => ['class' => 'sku'],
                ],
                [
                    'label' => Yii::t('common', 'Brands'),
                    'attribute' => 'brand_id',
                    'value' => function ($model) {
                        return $model->brand->name;
                    },
                    'format' => 'raw',
                    'filter' => '',
                    'contentOptions' => ['class' => 'brand'],
                ],

                [
                    'label' => Yii::t('backend', 'Sizes'),
                    'format' => 'raw',
                    'contentOptions' => ['class' => 'groupSizeCheckboxes'],
                    'value' => function (Product $model) {
                        if (empty($model->category->productType->productTypeSizes)) {
                            return '';
                        }
                        $filledSizes = $model->getFilledSizes();
                        $activatedSizes = $model->getActivatedSizes();
                        return Html::checkboxList('sizes', array_keys($filledSizes), $activatedSizes, [
                            'itemOptions' => ['data-id' => $model->id],
                        ]);
                    },
                ],

                [
                    'label' => 'Наличие',
                    'attribute' => 'status',
                    'format' => 'raw',
                    'filter' => ['Нет', 'Да'],
                    'contentOptions' => ['class' => 'groupStatusCheckboxes'],
                    'value' => function (Product $model) {
                        $checked = (bool)$model->status;
                        return Html::checkbox('status', $checked, [
                            'data-id' => $model->id,
                        ]);
                    },
                ],
                [
                    'label' => 'Прошел модерацию',
                    'value' => function (Product $model) {
                        return $model->category_id == Category::WITHOUT_CATEGORY ? 'нет' : 'да';
                    },
                    'contentOptions' => ['style' => 'text-align:center'],
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{view}{update-ajax}',
                    'buttons' => [
                        'view' => function ($url) {
                            return Html::a('<i class="glyphicon glyphicon-eye-open"></i>', $url, [
                                'title' => 'Просмотреть',
                                'class' => 'modalLinkProduct',
                                'data-toggle' => "modalProduct",
                                'data-target' => "#modalContentForm"
                            ]);
                        },
                        'update-ajax' => function ($url) {
                            return Html::a('<i class="glyphicon glyphicon-pencil"></i>', $url, [
                                'title' => 'Редактировать',
                                'class' => 'modalLinkProduct',
                                'data-toggle' => "modalProduct",
                                'data-target' => "#modalContentForm"
                            ]);
                        },
                    ],
                ],
            ],
        ]);
    } catch (Exception $e) {
    } ?>
</div>

<!-- Modal -->
<?php
\yii\bootstrap\Modal::begin([
    'header' => '<h3>Товар</h3>',
    'id' => 'modalProduct',
    'size' => 'modal-lg',
]);

echo "<div id='modalContentForm'></div>";

\yii\bootstrap\Modal::end();
?>