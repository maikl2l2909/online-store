<?php

use yii\helpers\Html;

$js = <<<JS
$(document).ready(function () {
    $('#product-category_id').change(function () {
        window.location.replace('/product/create?category_id=' + $(this).val());
    });
});
JS;
//end

$this->registerJs($js);

/* @var $this yii\web\View */
/* @var $product common\models\Product */

$this->title = 'Новый товар';
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Products'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-create">

    <?= $this->render('_form', [
        'product'  => $product,
        'category' => $category,
        'brand'    => $brand,
        'vendor'   => $vendor,
        'sizes'    => $sizes,
        'productSize'    => $productSize,
        'colorNameSortedList' => $colorNameSortedList,
        'hexSortedList' => $hexSortedList,
        'modelVideo' => $modelVideo,

        // Динамические аттрибуты
        'attributeDynamicModel' => $attributeDynamicModel,
        'attributes' => $attributes,
    ]) ?>

</div>
