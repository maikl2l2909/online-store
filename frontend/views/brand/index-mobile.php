<?php

use frontend\assets\FrontendAsset;
use yii\helpers\Html;
use yii\widgets\Breadcrumbs;
use yii\widgets\LinkPager;

frontend\assets\UriJsAsset::register($this);

// Если не задан в SEO-модуле
$this->title = $brand->name . ' - в интернет-магазине Модная мода';
$defaultDescription = $brand->name . ' - в интернет-магазине Модная мода';
$checkDb = true;
Yii::$app->seotools->setMeta([
    'title' => $this->title,
    'description' => $defaultDescription,
], false, $checkDb );

$this->params['breadcrumbs'][] = $brand->name;

$this->registerCssFile(appendTimestamp('/css/brand-index-mobile.css'), [
    'depends' => FrontendAsset::class
]);
?>
<div class="site-index-phone">

    <?php try {
        echo Breadcrumbs::widget([
            'homeLink' => ['label' => 'Женщинам', 'url' => '/'],
            'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
        ]);
    } catch (Exception $e) {
    } ?>

    <h1 class="mdc-typography--headline5">Бренд <?= $brand->name ?></h1>

    <?php if (count($products) != 0) { ?>
        <div class="mdc-typography--caption" style="color:rgba(0,0,0, 0.54); margin-bottom: 10px; margin-top: 10px;">(Показаны <?= ($pagination->pageSize * $pagination->page) + 1 ?>—<?= ($pagination->pageSize * $pagination->page) + count($products) ?> товары из <?= $pagination->totalCount ?> товаров)</div>
    <?php } else {  ?>
        <div style="color:rgba(0,0,0, 0.54); margin-bottom: 10px; margin-top: 10px;">К сожалению, товаров с выбранными вами условиями не найдено. <?= Html::a('Сбросить фильтры', [Yii::$app->controller->route, 'slug' => $brandSlug], ['style' => 'color:#ef976b; text-decoration:underline;']) ?></div>
    <?php } ?>

    <?php echo $this->render('/layouts/grid-header-mobile.php', [
        'title' => $brand->name,
    ]); ?>

    <div>
        <?php echo $this->render('/product/_grid-mobile', [
            'products' => $products,
            'categoriesArray' => $categoriesArray,
        ]); ?>
    </div>

    <!-- Pagination -->
    <div class="brand-index-phone">
        <div class='row pagination-hide' style="text-align: center; padding-left: 12px;">
            <?php try {
                echo LinkPager::widget(['pagination' => $pagination, 'maxButtonCount' => 7]);
            } catch (Exception $e) {
            } ?>
        </div>
    </div>
</div>