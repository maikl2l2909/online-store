<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model common\models\FilterLinks */
/* @var $form yii\widgets\ActiveForm */
/* @var $filterGroups \common\models\FilterGroup [] */
/* @var $queryParamsForm \backend\models\form\FilterLinksForm */
/* @var $category \common\models\Category [] */
/* @var $brands \common\models\Brand [] */
?>

<div class="filter-links-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'filter_group_id')->dropDownList(\yii\helpers\ArrayHelper::map($filterGroups, 'id', 'name'), ['prompt' => '']) ?>

    <?= $form->field($model, 'link_text')->textInput(['maxlength' => true]) ?>

    <?//= $form->field($model, 'query_params')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'alias')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'status')->checkbox() ?>

    <h2>Выберите нужные фильтры : </h2>
    <br>

    <?= $form->field($queryParamsForm, 'category_id', ['options' => ['class' => 'col-sm-4 col-md-3 col-lg-2 form-group']])
        ->dropDownList(\yii\helpers\ArrayHelper::map($category, 'id', 'name', 'parentName'), ['prompt' => ''])->label('Товарная категория'); ?>

    <?= $form->field($queryParamsForm, 'brand_id', ['options' => ['class' => 'col-sm-4 col-md-3 col-lg-2']])->widget(\dosamigos\multiselect\MultiSelect::class, [
        'data' => ArrayHelper::map($brands, 'id', 'name'),
        'options' => [
            'multiple' => 'multiple',
        ],
        'clientOptions' => [
            'maxHeight' => 250,
            'numberDisplayed' => -1,
            'dropUp' => true,
            'buttonText' => new \yii\web\JsExpression('function(options, select) {
                var selectedBrandsNames = "";
                options.each(function () {
                    selectedBrandsNames += $(this).text() + ", ";
                });

                return options.length > 3 ? \'Выбрано \' + options.length : selectedBrandsNames;
            }'),
        ],
    ])
        ->label('Бренды', [
            'style' => 'display: block;',
        ]);
        //->dropDownList(ArrayHelper::map($brands, 'id', 'name'), ['prompt' => '', 'multiple' => true])->label('Бренд'); ?>

    <?= $form->field($queryParamsForm, 'productSizes_ids', ['options' => ['class' => 'col-lg-6']])->checkboxList(Yii::$app->allSizes)->label('Размеры') ?>
    <br>
    <div class="clearfix"></div>

    <?= $form->field($queryParamsForm, 'height', ['options' => ['class' => 'sidebar_height list-unstyled', 'style' => 'padding-left:30px; font-size:13px;']])
        ->radioList(\frontend\models\FilterSetData::getHeightRanges())->label('Рост') ?>

    <?php echo $form->field($queryParamsForm, 'price_range', [
            'options' => [
                'class' => 'sidebar__price list-unstyled',
                'style' => 'padding-left:30px; font-size:13px; margin: 0 -10px;'
            ]])
        ->radioList(\frontend\models\FilterSetData::getPriceRanges('RUB'), [
            'item' => function($index, $label, $name, $checked, $value) {
                $return = '<label class="modal-radio" style="display: flex; align-items: center; font-weight: 400; margin-bottom: 0;">';
                $return .= Html::radio($name, $checked, ['value' => $value, 'id' => $name, 'class' => 'project-status-btn', 'style' => 'margin: 0;']);
                $return .= '<i></i>';
                $return .= '<span class="' . ($checked ? 'price-filter-active' : '') . '" style="cursor:pointer;">' . $label . '</span>';
                $return .= '</label>';
                return $return;
            }
        ])->label('Диапазон цен') ?>

    <?php // функция возвращает 2 массива (отсортированых цветов по хекс, и по названию)
                $sortedColors = \common\helpers\SortColor::sortingColors(Yii::$app->request->queryParams['productColors_ids'] ?? [], \common\models\Color::find()->all());
                $hexSortedList = $sortedColors[0];
                $colorNameSortedList = $sortedColors[1]; ?>

    <?= $form->field($queryParamsForm, 'productColors_ids', ['options' => ['class' => 'col-md-12']])
        ->checkboxList($colorNameSortedList,[
            'class' => 'color-search--list list',
            'style' => 'display:flex; flex-wrap:wrap;',
            'item' => function ($index, $label, $name, $checked, $value) use ($hexSortedList) {
                $return = "<div class='checkbox-color'><label style='font-weight: 400; display: flex; align-items: center;'>";
                $return .= Html::checkbox($name, $checked, ['value' => $value, 'id' => $name, 'class' => 'project-status-btn', 'style' => 'margin: 0;']);
                $return .= '<i></i>';
                $return .= "<div style='width: 13px; height: 13px; border-radius: 7px; background-color:" . $hexSortedList[$value] . "; margin:0 5px;'></div>$label</label></div>";
                return $return;
            }
        ])->label('Цвет');
    ?>

    <?= $form->field($queryParamsForm, 'discount_range', ['options' => ['class' => 'col-md-12', 'style' => 'padding-left:30px;']])
        ->checkboxList(\frontend\models\FilterSetData::getDiscountRanges(),[
        'item' => function ($index, $label, $name, $checked, $value) {
            $return = '<label style=\'font-weight: 400;\'>';
            $return .= Html::checkbox($name, $checked, ['value' => $value, 'id' => $name, 'class' => 'project-status-btn', 'style' => 'margin: 0;']);
            $return .= "<div style='display:inline-block; padding-left: 11px;'>$label</div></label><br>";
            return $return;
        }, 'unselect' => null])->label('Скидка') ?>

    <br>
    <div class="clearfix"></div>
    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
