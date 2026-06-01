<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\grid\GridView;
use yii\widgets\Pjax;
use yii\helpers\Url;
use common\models\Product;
use common\models\User;

/* @var $this yii\web\View */
/* @var $model common\models\Product */
/* @var $searchModel \backend\models\search\ReviewSearch */
/* @var $dataProvider \yii\data\ActiveDataProvider */
/* @var $dataProviderSku \yii\data\ActiveDataProvider */

$this->title = Yii::t('common', 'Product') . ': ' . $model->brand->name . ' ' . $model->sku;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Products'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?php if (Yii::$app->session->hasFlash('error')) {
    echo \yii\bootstrap\Alert::widget([
        'body' => \yii\helpers\ArrayHelper::getValue(Yii::$app->session->getFlash('error'), 'body'),
        'options' => [
            'class' => 'alert-error',
        ],
    ]);
} ?>

<?php if (Yii::$app->session->hasFlash('success')) {
    echo \yii\bootstrap\Alert::widget([
        'body' => \yii\helpers\ArrayHelper::getValue(Yii::$app->session->getFlash('success'), 'body'),
        'options' => [
            'class' => 'alert-success',
        ],
    ]);
} ?>

<div class="product-view">
    <!-- Nav tabs -->
    <ul class="nav nav-tabs" role="tablist">
        <li role="presentation" class="active"><a href="#product-view-home" aria-controls="product-view-home" role="tab" data-toggle="tab">Информация</a></li>
        <li role="presentation"><a href="#product-view-review" aria-controls="product-view-review" role="tab" data-toggle="tab">Отзывы</a></li>
        <li role="presentation"><a href="#product-view-sku" aria-controls="product-view-sku" role="tab" data-toggle="tab">Sku</a></li>
    </ul>

    <!-- Tab panels -->
    <div class="tab-content">
        <?php // Информация ?>
        <div role="tabpanel" class="tab-pane active" id="product-view-home">
            <br>
            <p>
                <?= Html::a(Yii::t('backend', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
                <?= Html::a(Yii::t('backend', 'Delete'), ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-danger',
                    'data' => [
                        'confirm' => Yii::t('backend', 'Are you sure you want to delete this item?'),
                        'method' => 'post',
                    ],
                ]) ?>
            </p>

            <?php echo Html::a('Ссылка на карточку товара во frontend',
                Yii::$app->urlManagerFrontend->createUrl([
                        '/product/index', 'slug' => $model->slug,
                        'categoryPath' => \common\helpers\CategoryHelper::getCategoryPath($model->category_id, $categoriesArray)
                ]),
                ['target' => '_black']) ?>

            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    // 'category_id',
                    [
                        'label' => 'Категория',
                        'attribute' => 'category_id',
                        'value' => function ($model) {
                            return $model->category->name;
                        },
                        'format' => 'raw',
                    ],
                    'status:boolean',
                    'sale_view:boolean',
                    // 'vendor_id',
                    [
                        'label' => 'Поставщик',
                        'attribute' => 'vendor_id',
                        'value' => function ($model) {
                            return Html::a($model->vendor->name, ['vendor/view', 'id' => $model->vendor->id]);
                        },
                        'format' => 'raw',
                    ],
                    // 'brand_id',
                    [
                        'label' => 'Бренд',
                        'attribute' => 'brand_id',
                        'value' => function ($model) {
                            return Html::a($model->brand->name, ['brand/view', 'id' => $model->brand->id]);
                        },
                        'format' => 'raw',
                    ],
                    'sku',
                    'name',
                    'slug',
                    'price',
                    'price_discount',
                    'price_discount_active:boolean',
                    'price_retail_final',
                    'price_wholesale_final',
                    [
                        'label' => 'Размеры',
                        'attribute' => 'size',
                        'value' => function ($product) {
                            return $product->sizes ? implode(', ', $product->productSizesList()) : null;
                        }

                    ],
                    [
                        'attribute' => 'productColors_ids',
                        'value' => function (Product $product) {
                           $colors = \yii\helpers\ArrayHelper::map($product->getProductColors()->all(), 'name', 'hex');
                           if ($colors) {
                               $result = '';
                               foreach ($colors as $colorName  => $colorHex) {
                                   $result .=  "<div style='width: 13px; height: 13px; background-color:" . $colorHex . "; display: inline-block; margin-right: 5px;' data-toggle='tooltip' title=" . $colorName ."></div>";
                               }
                           } else {
                               $result = null;
                           }

                           return  $result;
                        },
                        'format' => 'raw',
                    ],
                    'description:ntext',
                    'created_at:datetime',
                    [
                        'attribute' => Yii::t('backend', 'Created by'),
                        'value' => function (Product $product) {
                            return $product->getCreatedOrUpdatedUserInfo($product->created_by);
                        },
                    ],
                    'updated_at:datetime',
                    [
                        'attribute' => Yii::t('backend', 'Updated by'),
                        'value' => function (Product $product) {
                            return $product->getCreatedOrUpdatedUserInfo($product->updated_by);
                        },
                    ],
                    [
                        'label' => 'Коэффициент неотправок',
                        'attribute' => 'renouncement_coefficient',
                        'format' => ['percent', 1],

                    ],
                    [
                        'label' => 'Ссылка на видео (youtube.com)',
                        'value' => function ($model) {
                            if(isset($model->videos[0]) && $model->videos[0]->link != '') {
                                $link = $model->videos[0]->link;
                            } else {
                                $link = 'нет';
                            }

                            return $link;
                        }
                    ],
                ],
            ]) ?>
        </div>
        <div role="tabpanel" class="tab-pane" id="product-view-review">
            <?php Pjax::begin(); ?>
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'columns' => [
                    //['class' => 'yii\grid\SerialColumn'],

                    'id',
                    //'product_id',
                    'user_id',
                    'review:ntext',
                    'status',
                    'rating',
                    'created_at:datetime',

                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template'=>'{view} {update} {delete}',
                        'urlCreator' => function ($action, $model, $key, $index) {
                            if ($action === 'view') {
                                return Url::toRoute(['review/view', 'id' => $model->id]);
                            }
                            if ($action === 'update') {
                                return Url::toRoute(['review/update', 'id' => $model->id]);
                            }
                            if ($action === 'delete') {
                                return Url::toRoute(['review/delete', 'id' => $model->id]);
                            }
                        }
                    ],
                ],
            ]); ?>
            <?php Pjax::end(); ?>
        </div>

        <div role="tabpanel" class="tab-pane" id="product-view-sku">
            <br>
            <!--<p>
                <?/*= Html::a(Yii::t('backend', 'Create'), ['sku/create', 'product_id' => $model->id], ['class' => 'btn btn-primary']) */?>
            </p>-->

            <p>
                <div class="box box-success collapsed-box">
                    <div class="box-header with-border">
                        <h3 class="box-title">Добавить sku</h3>
                        <div class="box-tools pull-right">
                            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i></button>
                        </div>
                    </div>
                    <div class="box-body">

                        <?php echo $this->render('/sku/_product-view-form', [
                            'model' => $newSkuModelTemplate,
                            'sizes' => $sizes,
                        ]) ?>
                    </div>
                </div>
            </p>

            <?= GridView::widget([
                'dataProvider' => $dataProviderSku,
                'columns' => [
                    //'barcode',
                    [
                        'attribute' => 'product_id',
                        'value' => function ($modelSku) {
                            return Html::a($modelSku->product_id, ['product/view', 'id' => $modelSku->product_id]);
                        },
                        'format' => 'raw',
                    ],
                    [
                        'attribute' => 'brand_id',
                        'label' => 'Бренд',
                        'value' => function ($modelSku) {
                            return $modelSku->brand->name ?? '';
                        },
                    ],
                    'vendor_code',
                    'manufacturer_color',
                    [
                        'attribute' => 'size_id',
                        'value' => function ($modelSku) {
                            return $modelSku->size->value ?? '';
                        }
                    ],
                    'quantity_in_stock',
                    'quantity_manufacturer',
                    'quantity_reserved_stock',
                    'manufacturer_price',

                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template'=>'{view}{update}{delete}',
                        'controller' => 'sku',
                    ],
                ],
            ]); ?>
        </div>
    </div>

</div>
