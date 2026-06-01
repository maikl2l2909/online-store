<?php

use yii\helpers\Html;
use common\enums\SortMode;
use frontend\assets\SortModeAsset;
// use frontend\assets\UriJsAsset;

// UriJsAsset::register($this);
SortModeAsset::register($this);

$sortModeList = SortMode::getAll();

$sortModeList[SortMode::PRICE_ASC] = 'цене';
$sortModeList[SortMode::PRICE_DESC] = 'цене';

if (Yii::$app->user->can('administrator')) {
    $sortModeList += [
        SortMode::CTR => 'по CTR [только админ]',
        SortMode::CONVERSION_ASC   => 'по возрастанию конверсии [только админ]',
        SortMode::CONVERSION_DESC  => 'по убыванию конверсии [только админ]',
        SortMode::IMPRESSIONS_ASC  => 'по возрастанию кол-во показов [только админ]',
        SortMode::IMPRESSIONS_DESC => 'по убыванию кол-во показов [только админ]',
    ];
}

/**
 * @var string $title
 */
/* @var $this \yii\web\View */
?>
<?php
$filterStyle = '';
$widthSortMode = '';
if (\Yii::$app->mobileDetect->isMobile() && !\Yii::$app->mobileDetect->isTablet()) {
    $filterStyle = 'display: block; float: none; text-align: inherit; margin-top: 7px';
    $widthSortMode = 'width:200px;' ?>
    <div class="header">
<?php } else { ?>
    <div class="header" style="display: flex; flex-direction: row; justify-content: space-between; align-items: center;">
<?php } ?>

    <?php /*<div class="header--title">
        <?php if (Yii::$app->controller->id != 'site') {
            echo '<h1>' .$title . '</h1>';
         } ?>
    </div> */ ?>

    <?php
    $sortMode = Yii::$app->request->getQueryParam('sort_mode') ?? SortMode::getDefault();
    $show = Yii::$app->request->getQueryParam('per-page') ?? '48';

    if (Yii::$app->request->getQueryParam('discount') == 'active') {
        $discountChecked = 'checked';
    } else {
        $discountChecked = false;
    }
    ?>

    <?php if (\Yii::$app->mobileDetect->isMobile() && !\Yii::$app->mobileDetect->isTablet()) { ?>
        <div class="header--sort-mode" data-toggle="buttons">
            <span class="header--sort-mode-show" style="<?= $filterStyle ?>">Показывать по: <?= Html::dropDownList('per-page', $show, ['24' => '24', '48' => '48', '96' => '96', '192' => '192'], ['class' => 'btn btn-default']) ?></span>
            <span class="header--sort-mode-sort" style="<?= $filterStyle ?>">Сортировать:   <?= Html::dropDownList('sort_mode', $sortMode, $sortModeList, ['style' => $widthSortMode, 'class' => 'btn btn-default']) ?></span>
            <span class="header--sort-mode-sort btn btn-default<?= $discountChecked ? ' active' : '' ?>" <?= $discountChecked ? 'aria-pressed="true"' : 'aria-pressed="false"' ?> style="<?= $filterStyle ?>">Акции <?= Html::input('checkbox', 'discount', 'active', ['checked' => $discountChecked, 'data-toggle' => 'button']) ?>
        </div>
    <?php } else { ?>
        <div class="header--sort-mode" data-toggle="buttons" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
            <!-- Nav tabs -->
            <div style="display: flex; align-items: center;">
                <span style="font-weight: 500;">Сортировать по:</span>
                <?= Html::ul($sortModeList, [
                    'item' => function($item, $index) use ($sortMode) {
                        /* «По убыванию цены» убрать и добавить её функционал на ссылку «цене», когда она активна в качестве возрастания цены. */
                        if ((($sortMode == SortMode::PRICE_ASC || $sortMode == SortMode::PRICE_DESC) && ($index == $sortMode))) {
                            return false;
                        }
                        if ((($sortMode !== SortMode::PRICE_ASC && $sortMode !== SortMode::PRICE_DESC) && ($index == SortMode::PRICE_DESC))) {
                            return false;
                        }
                        /*************************/
                        return Html::tag(
                            'li',
                            Html::a($item, null, ['style' => $index == $sortMode || (($sortMode == SortMode::PRICE_ASC || $sortMode == SortMode::PRICE_DESC) && ($index == SortMode::PRICE_ASC || $index == SortMode::PRICE_DESC)) ? 'border:none; border-bottom:3px solid #fb641b; padding: 10px; color:#fb641b;' : 'padding: 10px;']),
                            ['class' => $index == $sortMode ? 'nav-item active' : 'nav-item', 'name' => $index, 'role' => "presentation", 'style' => 'cursor:pointer;']
                        );
                    },
                    'class' => 'nav nav-tabs',
                    'name' => 'sort_mode',
                    'role' => 'tablist',
                    'style' => 'margin-left:10px; border-bottom:none']) ?>
            </div>

            <div style="display: inline-block;" data-toggle="buttons">
                <span class="header--sort-mode-show" style="<?= $filterStyle ?>">Показывать по: <?= Html::dropDownList('per-page', $show, ['24' => '24', '48' => '48', '96' => '96', '192' => '192'], ['class' => 'btn btn-default']) ?></span>
                <span class="header--sort-mode-sort btn btn-default<?= $discountChecked ? ' active' : '' ?>" <?= $discountChecked ? 'aria-pressed="true"' : 'aria-pressed="false"' ?> style="<?= $filterStyle ?>">Акции <?= Html::input('checkbox', 'discount', 'active', ['checked' => $discountChecked, 'data-toggle' => 'button']) ?>
            </div>
        </div>
    <?php } ?>
</div>
