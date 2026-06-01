<?php

use frontend\assets\FrontendAsset;
use yii\widgets\Breadcrumbs;

/**
 *
 */

$registerJs = <<<JS
(window["rrApiOnReady"] = window["rrApiOnReady"] || []).push(function() {
    try { rrApi.categoryView({$category->id}); } catch(e) {}
})
JS;

$this->registerJs($registerJs, \yii\web\View::POS_BEGIN);

// Если не задан в SEO-модуле
$this->title = $category->name . ' - в интернет-магазине Модная мода';
$defaultDescription = $category->name . ' - в интернет-магазине Модная мода';
$checkDb = true;
Yii::$app->seotools->setMeta([
    'title' => $this->title,
    'description' => $defaultDescription,
], false, $checkDb);

$this->registerCssFile(appendTimestamp('/css/category-view.css'), [
    'depends' => FrontendAsset::class
]);

$breadcrumbs = $category->breadcrumbs();
// выбираем последнюю хлебную крошку, что бы сделать её текстом, а не ссылкой
$lastBreadCrumb = array_pop($breadcrumbs);
foreach ($breadcrumbs as $breadcrumb) {
    $this->params['breadcrumbs'][] = ['label' => Yii::t('backend', $breadcrumb['label']), 'url' => [$breadcrumb['url'][0], 'slug' => $breadcrumb['url']['slug']]];
}
$this->params['breadcrumbs'][] = $lastBreadCrumb['label'];
?>
<div class="site-index">
    <?php echo $this->render('@frontend/views/layouts/sidebar.php', [
        'categories' => $categories,
        'products' => $products,
        'brands' => $brands,
        'categorySlug' => $categorySlug ?? null,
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
                <div class="main-header" style="display: flex; align-items: baseline;">
                    <h1 class="mdc-typography--headline5"><?= $category->name ?></h1>
                    <div class="main-header-caption mdc-typography--caption">
                        <span>(Показаны <?= ($pagination->pageSize * $pagination->page) + 1 ?>—<?= ($pagination->pageSize * $pagination->page) + count($products) ?> товары из <?= $pagination->totalCount ?> товаров)</span>
                    </div>
                </div>
            <?php } else {  ?>
                <div style="color:rgba(0,0,0, 0.54); margin-bottom: 10px; margin-top: 10px;">К сожалению, товаров с выбранными вами условиями не найдено. <?= \yii\helpers\Html::a('Сбросить фильтры', [Yii::$app->controller->route, 'slug' => $categorySlug], ['style' => 'color:#ef976b; text-decoration:underline;']) ?></div>
            <?php } ?>

            <?php /* ЧИПСЫ */ ?>
            <!--<div class="mdc-chip-set">
                <?/*foreach (Yii::$app->request->queryParams as $name => $value) { //var_dump(Yii::$app->request->queryParams); die; */?>
                    <?php /*if ($name != 'slug') { */?>
                        <div class="mdc-chip" title="Бренд">
                            <div class="mdc-chip__text"><?php /*echo $name */?></div>
                            <i class="material-icons mdc-chip__icon mdc-chip__icon--trailing" tabindex="0" role="button">cancel</i>
                        </div>
                    <?php /*} */?>
                <?php /*} */?>
            </div>-->

            <?php echo $this->render('@frontend/views/layouts/sidebar--chips.php', [
                'brands' => $brands,
                'allSizes' => $allSizes,
                'allColors' => $allColors
            ]); ?>

            <?php echo $this->render('/layouts/grid-header.php', [
                //'title' => '',
            ]); ?>
        </div>
        <div class="col-right-grid">
            <div class="category-view-phone">
                <?php if (!empty($products)) {
                    echo $this->render('/product/_grid', [
                            'products' => $products,
                            'categoriesArray' => $categoriesArray,
                        ]);
                } else {
                    echo 'Нет товаров';
                } ?>
            </div>
        </div>
    </div>
    
    <!-- Pagination -->
    <div class="category-view-phone">
        <div class='row pagination-hide' style="text-align: center;">
            <?= \yii\widgets\LinkPager::widget(['pagination' => $pagination]) ?>
        </div>
    </div>
</div>
