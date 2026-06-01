<?php

use yii\helpers\Html;

\backend\assets\KeymasterAsset::register($this);
\backend\assets\JqueryConfirmAsset::register($this);

$previousUrl = \yii\helpers\Url::previous() ?? '/product/index';

$js = <<<JS
//$(function () {
//    $('#product-category_id').change(function () {
//        window.location.replace('/product/update?id={$product->id}&category_id=' + $(this).val());
//    });
//});

key('esc', function() {
    location.href = '{$previousUrl}';
});
    
$(function () {
    $('.upload-kit-item img').on('click', function () {
        $.alert({
            title: false,
            useBootstrap: false,
            backgroundDismiss: true,
            content: '<img src=' + $(this).attr('src') + '>'
        });
    });
});
JS;
//end

$this->registerJs($js);

$this->registerJsFile('js/jquery.checkboxes.js', ['depends' => \backend\assets\BackendAsset::class]);
$this->registerJs("$('.ProductFromCheckboxSelector').checkboxes('range', true);");
$this->registerJsFile('js/product-update-keymaster.js', ['depends' => \backend\assets\ProductKeymasterAsset::class]);

/* @var $this yii\web\View */
/* @var $product common\models\Product */

$this->title = 'Редактировать модель: ' . $product->brand->name . ' ' . $product->sku;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Products'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $product->brand->name . ' ' . $product->sku, 'url' => ['view', 'id' => $product->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="product-update">

    <?= $this->render('_form', [
        'product'  => $product,
        'category' => $category,
        'brand'    => $brand,
        'vendor'   => $vendor,
        'sizes'    => $sizes,
        'sizeList'    => $sizeList,
        'productSize'    => $productSize,
        'colorNameSortedList' => $colorNameSortedList,
        'hexSortedList' => $hexSortedList,
        'modelVideo' => $modelVideo,

        // Динамические аттрибуты
        'attributeDynamicModel' => $attributeDynamicModel,
        'attributes' => $attributes,
    ]) ?>

</div>
