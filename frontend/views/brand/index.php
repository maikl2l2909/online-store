<?php

use frontend\assets\FrontendAsset;
use yii\widgets\Breadcrumbs;

// Если не задан в SEO-модуле
$this->title = $brand->name . ' - в интернет-магазине Модная мода';
$defaultDescription = $brand->name . ' - в интернет-магазине Модная мода';
$checkDb = true;
Yii::$app->seotools->setMeta([
    'title' => $this->title,
    'description' => $defaultDescription,
], false, $checkDb );

$this->params['breadcrumbs'][] = $brand->name;

$this->registerCssFile(appendTimestamp('/css/brand-index.css'), [
    'depends' => FrontendAsset::class
]);
?>
<div class="site-index">

    <?php echo $this->render('@frontend/views/layouts/sidebar.php', [
        'categories' => $categories,
        'products' => $products,
        'brands' => $brands,
        'brandSlug' => $brandSlug ?? null,
        'activeSizeList' => $activeSizeList,
        'allSizes' => $allSizes,
        'allColors' => $allColors
    ]);
    ?>

    <div class="col-right">
        <div class="col-right-header">
            <?php try {
                echo Breadcrumbs::widget([
                    'homeLink' => ['label' => 'Женщинам', 'url' => '/'],
                    'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
                ]);
            } catch (Exception $e) {
            } ?>

            <?php if (count($products) != 0) { ?>
                <div class="main-header">
                    <h1 class="mdc-typography--headline5">Бренд <?= $brand->name ?></h1>
                    <div class="main-header-caption mdc-typography--caption">(Показаны <?= ($pagination->pageSize * $pagination->page) + 1 ?>—<?= ($pagination->pageSize * $pagination->page) + count($products) ?> товары из <?= $pagination->totalCount ?> товаров)</div>
                </div>
            <?php } else {  ?>
                <div style="color:rgba(0, 0, 0, 0.54); margin-bottom: 10px; margin-top: 10px;">К сожалению, товаров с выбранными вами условиями не найдено. <?= \yii\helpers\Html::a('Сбросить фильтры', [Yii::$app->controller->route, 'slug' => $brandSlug], ['style' => 'color:#ef976b; text-decoration:underline;']) ?></div>
            <?php } ?>

            <?php echo $this->render('@frontend/views/layouts/sidebar--chips.php', [
                'brands' => $brands,
                'allSizes' => $allSizes,
                'allColors' => $allColors
            ]); ?>

            <?php echo $this->render('/layouts/grid-header.php', [
                //'title' => $brand->name,
            ]); ?>
        </div>

        <div class="col-right-grid">
            <?php echo $this->render('/product/_grid', [
                'products' => $products,
                'categoriesArray' => $categoriesArray,
            ]); ?>
        </div>
    </div>

    <!-- Pagination -->
    <div class='row pagination-hide' style="text-align: center;">
        <?php try {
            echo \yii\widgets\LinkPager::widget(['pagination' => $pagination]);
        } catch (Exception $e) {
        } ?>
    </div>

</div>