<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 07.08.2017
 * Time: 12:15
 */

use frontend\models\FilterSetData;
use yii\helpers\Html;
use yii\helpers\Url;

frontend\assets\MainAsset::register($this);
frontend\assets\UriJsAsset::register($this);

$this->registerCssFile('css\_sidebar.css', ['depends' => [\frontend\assets\FrontendAsset::className()]]);

$this->registerJs("
    if ($(\"#height input:checked\").length) {
        $(\".sidebar__height .sidebar-filter-header span\").append('<label class=\"modal-radio\" style=\"margin-left: 10px; font-weight: 400; margin-bottom: 0; text-transform: none; font-size: 13px; color: rgb(156, 151, 159);\"><input class=\"project-status-btn\" name=\"height\" value=\"\" style=\"-webkit-appearance: none;-moz-appearance: none;appearance: none;\" type=\"radio\"><i></i><span style=\"cursor:pointer; border-bottom: 1px solid rgb(156, 151, 159);\">Сбросить</span></label>');
    }
    
    if ($(\"#price_range input:checked\").length) {
        $(\".sidebar__price .sidebar-filter-header span\").append('<label class=\"modal-radio\" style=\"margin-left: 10px; font-weight: 400; margin-bottom: 0; text-transform: none; font-size: 13px; color: rgb(156, 151, 159);\"><input class=\"project-status-btn\" name=\"price_range\" value=\"\" style=\"-webkit-appearance: none;-moz-appearance: none;appearance: none;\" type=\"radio\"><i></i><span style=\"cursor:pointer; border-bottom: 1px solid rgb(156, 151, 159);\">Сбросить</span></label>');
    }
    
    $('#filters input').on('change', function () {
        $('#filters').submit();
    });
    
    $('.sidebar__category a').on('click', function (e) {
        e.preventDefault();
        var href = new URI($(this).attr('href'));
        location.href = href.search(window.location.search);
    });
    
    // отключает отправку пустых input при сабмите формы
     $(\"#filters\").submit(function() {
			$(this).find(\":input\").filter(function(){ return !this.value; }).attr(\"disabled\", \"disabled\");
			return true; // ensure form still submits
	 });
");
//$this->title = Yii::$app->name;
?>
<div class="hidden-xs col-left sidebar mdc-card <?= Yii::$app->controller->id == 'site' ? 'sidebar-phone' : '' ?>">
    <div style="padding-bottom: 20px;">

        <div class="sidebar-header">
            <span>Фильтры</span>
        </div>
        
        <?php
        $currentRoute = Yii::$app->controller->route;
        $priceUrlPrefix = '/';

        if (Yii::$app->request->pathInfo == 'big-sizes')
        {
            $bigSizesPath = '/big-sizes';
        }

        if ('brand/index' === $currentRoute) {
            $priceUrlPrefix =  $brandSlug;
        } elseif ('category/view' === $currentRoute) {
            $priceUrlPrefix = Url::to(['category/view', 'slug' => $categorySlug]);
        }
        
        if ('brand/index' === $currentRoute) {
            $slug =  $brandSlug;
        } elseif ('category/view' === $currentRoute) {
            $slug = $categorySlug;
        }

        Yii::$app->controller->id == 'site' ? $action = [$bigSizesPath ?? Yii::$app->controller->id . '/' . Yii::$app->controller->action->id] : $action =[Yii::$app->controller->id . '/' . Yii::$app->controller->action->id, 'slug' => $slug];

        $form = \yii\bootstrap\ActiveForm::begin([
            'method' => 'GET',
            'action' => $action,
            'id' => 'filters',
            'options' => ['class' => 'row', 'style' => 'margin:0;'],
            'fieldConfig' => [
                'options' => [
                    'class' => 'col-sm-4 col-md-3',
                ],
            ]
        ]);

        $productSearch = new \frontend\models\search\ProductSearch();
        $productSearch->detachBehaviors();
        $productSearch->load(Yii::$app->request->queryParams);
        ?>

        <div class="sidebar-filter">
            <div class="sidebar-filter-header">
                <a href="/"><?php echo Yii::t('frontend', 'Categories') ?></a>
            </div>
            <?php echo \common\models\Category::renderMenu($categories) ?>
            <?php /*<h3 class="sidebar-category"><?php echo Yii::t('frontend', 'Refine by') ?></h3>*/?>
        </div>

        <!--<div class="sidebar-filter">
            <div class="sidebar-filter-header">
                <span><?php // echo Yii::t('frontend', 'Brand') ?></span>
            </div>
            <?php /* СПИСОК БРЕНДОВ */ ?>
            <ul class="sidebar__brand">
                <?php /* foreach ($brands as $brand) { */ ?>
                    <li><?php // echo Html::a($brand->name, ['brand/index', 'slug' => $brand->slug]) ?></li>
                <?php /* } */ ?>
            </ul>
        </div>-->
        
        <?php # +-------+
              # |/Бренды|
              # +-------+
        if ($currentRoute !== 'brand/index') { ?>
        <div class="sidebar-filter" style="display: inline-block; width: 100%;">
            <div class="sidebar-filter-header" style="display: flex; justify-content: space-between;">
                <span class="sidebar-filter-header--title">Бренды</span>
                <a style="text-decoration: none;" data-toggle="collapse" href="#brand-search--container">▲</a>
            </div>
            <?php
                $brandsCheckboxList = \yii\helpers\ArrayHelper::map($brands, 'id', 'name');
                $checkedBrands = Yii::$app->request->queryParams['brand_id'] ?? [];
                $brandsWithSortedChecked = array_replace(array_flip($checkedBrands) + $brandsCheckboxList, $brandsCheckboxList);
            ?>
            
            <style>
                .brand-search--list .checkbox:nth-child(n+10) {
                    display: none;
                }
            </style>
            <div id="brand-search--container" class="collapse">
                <input class="search brand-search--input form-control" placeholder="Поиск бренда">
                
                <?php echo $form
                    ->field($productSearch, 'brand_id', [
                        'options' => [
                            'class' => 'col-md-12',
                            'style' => 'margin: 0 -10px;',
                        ],
                    ])
                    ->checkboxList($brandsWithSortedChecked, [
                        'unselect' => null,
                        'class' => 'brand-search--list list',
                        'item' => function($index, $label, $name, $checked, $value) {
                            $checked = $checked ? 'checked' : '';
                            return "<div class='checkbox'>
                                        <label class='name' style='font-weight: normal;'>
                                            <input type='checkbox' {$checked} name='{$name}' id='{$name}{$value}' value='{$value}'>
                                            {$label}
                                        </label>
                                    </div>";
                        }
                    ])
                    ->label(false)
                ; ?>
                
                <div class="brand-search--more-wrapper">
                    <a
                        class="brand-search--more-link"
                        href="javascript://"
                        style="
                            text-transform: uppercase;
                            text-decoration: none;">Ещё <?= count($brandsWithSortedChecked) - 10 ?></a>
                </div>
            </div>
        </div>
        <?php }
              # +--------+
              # |./Бренды|
              # +--------+ ?>

        <?php /*<h4><?php echo Yii::t('frontend', 'Pattern') ?></h4>*/ ?>
        <?php /* СПИСОК УЗОРОВ */ ?>
        
        <?php /* РАЗМЕРЫ */ ?>
        <div class="sidebar-filter">
            <div class="sidebar-filter-header" style="display: flex; justify-content: space-between;">
                <span><?php echo Yii::t('frontend', 'Size') ?></span>
                <a style="text-decoration: none;" data-toggle="collapse" href="#size-search--container">▲</a>
            </div>
            <div id="size-search--container" class="collapse">
            <?php $sizeListStatus = FilterSetData::getSizeStatusList($activeSizeList, $allSizes); ?>
            <?= $form->field($productSearch, 'productSizes_ids', ['options' => ['class' => 'sizeContainer list-inline', 'style' => 'padding-left:30px; display:inline-flex;']])->checkboxList($allSizes,[
                'item' => function ($index, $label, $name, $checked, $value) use ($sizeListStatus) {
                    $check = $checked ? ' checked="checked"' : '';
                    return "<label  style=\"float: left;\" class=\"sizeContainer__item sizeContainer__link " .
                        (!$sizeListStatus[$value] ? ' sizeContainer__item--inactive sizeContainer__link--inactive' : '') .
                        ($checked ? ' sizeContainer__item--active' : '') . "\"" . (!$sizeListStatus[$value] ? ' onclick="return false;"' : '') . ">
                        <input type=\"checkbox\" style=\"display: none;\" name=\"productSizes_ids[]\" id='$name$value' value=\"". $value . "\"$check>$label</label>";
                }, 'unselect' => null], ['prompt' => 'Выберите цвет...'])->label(false) ?>
            </div>
        </div>

        <?php /* РОСТ */ ?>
        <div class="sidebar__height sidebar-filter">
            <div class="sidebar-filter-header" style="display: flex; justify-content: space-between;">
                <span><?php echo 'Рост' ?></span>
                <div><a style="text-decoration: none;" data-toggle="collapse" href="#height-search--container">▲</a></div>
            </div>
            <div id="height-search--container" class="collapse">
            <?php echo $form->field($productSearch, 'height', ['options' => ['class' => 'sidebar_height list-unstyled', 'style' => 'padding-left:30px; font-size:13px;']])->radioList(FilterSetData::getHeightRanges(), [
                'unselect' => null,
                'item' => function($index, $label, $name, $checked, $value) {
                    $return = '<label class="modal-radio" style="display: flex; font-weight: 400; margin-bottom: 0;">';
                    $return .= Html::radio($name, $checked, ['value' => $value, 'id' => $name, 'class' => 'project-status-btn', 'style' => '-webkit-appearance: none;-moz-appearance: none;appearance: none;']);
                    $return .= '<i></i>';
                    $return .= '<span class="' . ($checked ? 'price-filter-active' : '') . '" style="cursor:pointer;">' . $label . '</span>';
                    $return .= '</label>';
                    return $return;
                }
            ])->label(false); ?>
            </div>
        </div>

        <?php /* СПИСОК ЦЕН */ ?>
        <div class="sidebar__price sidebar-filter">
            <div class="sidebar-filter-header" style="display: flex; justify-content: space-between;">
                <span><?php echo Yii::t('frontend', 'Price') ?></span>
                <div><a style="text-decoration: none;" data-toggle="collapse" href="#price-search--container">▲</a></div>
            </div>
            <div id="price-search--container" class="collapse">
            <?php echo $form->field($productSearch, 'price_range', ['options' => ['class' => 'sidebar__price list-unstyled', 'style' => 'padding-left:30px; font-size:13px; margin: 0 -10px;']])->radioList(FilterSetData::getPriceRanges(Yii::$app->currencyCode), [
                'unselect' => null,
                'item' => function($index, $label, $name, $checked, $value) {
                    $return = '<label class="modal-radio" style="display: flex; font-weight: 400; margin-bottom: 0;">';
                    $return .= Html::radio($name, $checked, ['value' => $value, 'id' => $name, 'class' => 'project-status-btn', 'style' => '-webkit-appearance: none;-moz-appearance: none;appearance: none;']);
                    $return .= '<i></i>';
                    $return .= '<span class="' . ($checked ? 'price-filter-active' : '') . '" style="cursor:pointer;">' . $label . '</span>';
                    $return .= '</label>';
                    return $return;
                }
            ])->label(false); ?>
            </div>
        </div>
        
        <?php /* ЦВЕТА */ ?>
        <div class="sidebar-filter" style="display:inline-block; width: 100%;">
            <div class="sidebar-filter-header" style="display: flex; justify-content: space-between;">
                <span><?= Yii::t('common', 'Color') ?></span>
                <a style="text-decoration: none;" data-toggle="collapse" href="#color-search--container">▲</a>
            </div>
            <style>
                .color-search--list .checkbox-color:nth-child(n+10) {
                    display: none;
                }
            </style>
            <div id="color-search--container" class="collapse">
                <?php

                // функция возвращает 2 массива (отсортированых цветов по хекс, и по названию)
                $sortedColors = \common\helpers\SortColor::sortingColors(Yii::$app->request->queryParams['productColors_ids'] ?? [], $allColors);
                $hexSortedList = $sortedColors[0];
                $colorNameSortedList = $sortedColors[1];

                ?>
                <?= $form->field($productSearch, 'productColors_ids', ['options' => ['class' => 'col-md-12', 'style' => 'padding-left:30px']])->checkboxList($colorNameSortedList,[
                    'class' => 'color-search--list list',
                    'item' => function ($index, $label, $name, $checked, $value) use ($hexSortedList) {
                        $check = $checked ? ' checked="checked"' : '';
                        return "<div class='checkbox-color'><label style='font-weight: 400; display: flex; align-items: center;'><input style='margin: 0;' type=\"checkbox\" name=\"productColors_ids[]\" id='$name$value' value=\"$value\"$check><div style='width: 13px; height: 13px; border-radius: 7px; background-color:" . $hexSortedList[$value] . "; margin:0 5px;'></div>$label</label></div>";
                    }, 'unselect' => null], ['prompt' => 'Выберите цвет...'])->label(false) ?>
                <div class="color-search--more-wrapper">
                    <a
                            class="color-search--more-link"
                            href="javascript://"
                            style="
                            text-transform: uppercase;
                            text-decoration: none;">Ещё <?= count($colorNameSortedList) - 10 ?></a>
                </div>
            </div>
        </div>

        <?php /* СПИСОК СКИДОК */ ?>
        <div class="sidebar-filter" style="display:inline-block; width: 100%;">
            <div class="sidebar-filter-header" style="display: flex; justify-content: space-between;">
                <span><?= Yii::t('common', 'Discount') ?></span>
                <a style="text-decoration: none;" data-toggle="collapse" href="#discount-search--container">▲</a>
            </div>
            <div id="discount-search--container" class="collapse">
            <?= $form->field($productSearch, 'discount_range', ['options' => ['class' => 'col-md-12', 'style' => 'padding-left:30px;']])->checkboxList(FilterSetData::getDiscountRanges(),[
                'item' => function ($index, $label, $name, $checked, $value) {
                    $check = $checked ? ' checked="checked"' : '';
                    return "<label style='font-weight: 400;'><input type=\"checkbox\" name=\"discount_range[]\" value=\"$value\"$check id='$name$value'><div style='display:inline-block; padding-left: 11px;'>$label</div></label><br>";
                }, 'unselect' => null], ['prompt' => 'Выберите цвет...'])->label(false) ?>
            </div>
        </div>

        <?php /* Артикул */ ?>
        <div class="sidebar-filter">
            <div class="sidebar-filter-header">
                <span><?= Yii::t('common', 'Search by sku') ?></span>
            </div>
            <?= $form->field($productSearch, 'sku', ['options' => ['class' => '', 'style' => 'width:90%;']])->textInput()->label(false) ?>
        </div>
        <?php \yii\bootstrap\ActiveForm::end(); ?>
    </div>
</div>