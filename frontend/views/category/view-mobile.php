<?php

use frontend\assets\FrontendAsset;
use yii\widgets\Breadcrumbs;
use yii\widgets\LinkPager;

$registerJs = <<<JS
(window["rrApiOnReady"] = window["rrApiOnReady"] || []).push(function() {
    try { rrApi.categoryView({$category->id}); } catch(e) {}
})
JS;

$this->registerJs($registerJs);

frontend\assets\UriJsAsset::register($this, \yii\web\View::POS_BEGIN);
/**
 *
 */
// Если не задан в SEO-модуле
$this->title = $category->name . ' - в интернет-магазине Модная мода';
$defaultDescription = $category->name . ' - в интернет-магазине Модная мода';
$checkDb = true;
Yii::$app->seotools->setMeta([
    'title' => $this->title,
    'description' => $defaultDescription,
], false, $checkDb);

$this->registerCssFile(appendTimestamp('/css/category-view-mobile.css'), [
    'depends' => FrontendAsset::class
]);

$breadcrumbs = $category->breadcrumbs();
$lastBreadCrumb = array_pop($breadcrumbs); // выбираем последнюю хлебную крошку, что бы сделать её текстом, а не ссылкой
foreach ($breadcrumbs as $breadcrumb) {
    $this->params['breadcrumbs'][] = [
        'label' => Yii::t('backend', $breadcrumb['label']),
        'url' => [$breadcrumb['url'][0], 'slug' => $breadcrumb['url']['slug']]
    ];
}
$this->params['breadcrumbs'][] = $lastBreadCrumb['label'];
?>
<div class="site-index-phone">

    <?php try {
        echo Breadcrumbs::widget([
            'homeLink' => ['label' => 'Женщинам', 'url' => '/'],
            'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
        ]);
    } catch (Exception $e) {
    } ?>

    <h1 class="mdc-typography--headline5"><?php echo $category->name ?></h1>

    <?php if (count($products) != 0) { ?>
        <div class="mdc-typography--caption grid-caption" style="color:rgba(0,0,0, 0.54);">(Показаны <?= ($pagination->pageSize * $pagination->page) + 1 ?>—<?= ($pagination->pageSize * $pagination->page) + count($products) ?> из <?= $pagination->totalCount ?> товаров)</div>
    <?php } else {  ?>
        <div style="color:rgba(0,0,0, 0.54); margin-bottom: 10px; margin-top: 10px;">К сожалению, товаров с выбранными вами условиями не найдено. <?= \yii\helpers\Html::a('Сбросить фильтры', [Yii::$app->controller->route, 'slug' => $categorySlug], ['style' => 'color:#ef976b; text-decoration:underline;']) ?></div>
    <?php } ?>

    <?php echo $this->render('/layouts/grid-header-mobile.php', [
        'title' => $category->name,
    ]); ?>

    <div>
        <?php if (!empty($products)) {
            echo $this->render('/product/_grid-mobile', [
                'products' => $products,
                'categoriesArray' => $categoriesArray,
            ]);
        } else {
            echo 'Нет товаров';
        }
        ?>
    </div>

    <!-- Pagination -->
    <div class="category-view-phone">
        <div class='row pagination-hide' style="text-align: center; padding-left: 12px;">
            <?= LinkPager::widget(['pagination' => $pagination, 'maxButtonCount' => 7]) ?>
        </div>
    </div>
</div>
