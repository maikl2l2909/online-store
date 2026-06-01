<?php

use yii\widgets\DetailView;
use common\models\Product;


/* @var $this yii\web\View */
/* @var $model common\models\Product */
/* @var $searchModel \backend\models\search\ReviewSearch */
/* @var $dataProvider \yii\data\ActiveDataProvider */
/* @var $dataProviderSku \yii\data\ActiveDataProvider */

$this->title = Yii::t('common', 'Product') . ': ' . $model->brand->name . ' ' . $model->sku;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Products'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="product-view">

    <!-- Tab panels -->
    <div class="tab-content">
        <?php // Информация ?>
        <div id="product-view-home">
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    // категорию не показываем, т.к задаём сами (без категории) как характеристику нового товара
                    /*[
                        'label' => 'Категория',
                        'attribute' => 'category_id',
                        'value' => function ($model) {
                            return $model->category->name;
                        },
                        'format' => 'raw',
                    ],*/
                    [
                        'label' => 'Поставщик',
                        'attribute' => 'vendor_id',
                        'value' => function ($model) {
                            return $model->vendor->name;
                        },
                        'format' => 'raw',
                    ],
                    [
                        'label' => 'Бренд',
                        'attribute' => 'brand_id',
                        'value' => function ($model) {
                            return $model->brand->name;
                        },
                        'format' => 'raw',
                    ],
                    'sku',
                    'manufacturer_color',
                    'name',
                    [
                        'attribute' => 'price',
                        'label' => 'Цена',
                    ],
                    [
                        'attribute' => 'price_discount',
                        'label' => 'Цена со скидкой',
                    ],
                    'price_discount_active:boolean',
                    [
                        'label' => 'Размеры',
                        'attribute' => 'size',
                        'value' => function ($product) {
                            return $product->sizes ? implode(', ', $product->productSizesList()) : null;
                        }

                    ],
                    [
                        'label' => 'Под заказ',
                        'attribute' => 'under_order_status',
                        'format' => 'boolean'
                    ],
                    [
                        'label' => 'Цвета для поиска по фильтрам',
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
                    'created_at:datetime',
                ],
            ]) ?>
        </div>

    </div>

</div>
