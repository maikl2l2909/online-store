<?php

use backend\assets\ChosenAsset;
use backend\assets\ColorPickAsset;
use yii\bootstrap\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\web\JsExpression;

/* @var $this yii\web\View */
/* @var $model common\models\Product */
/* @var $form yii\widgets\ActiveForm */
/* @var $product \common\models\Product */
/* @var $attributeDynamicModel  */
/* @var $sizes  */
/* @var $colorNameSortedList  */
/* @var $vendor  */
/* @var $sizeList  */
/* @var $productSize  */
/* @var $attributes  */
/* @var $category  */
/* @var $brand  */
/* @var $hexSortedList  */

ColorPickAsset::register($this);
ChosenAsset::register($this);
backend\assets\AutosizeAsset::register($this);

$this->registerJs("autosize($('#product-description'));", yii\web\View::POS_READY);

if(!$product->isNewRecord) {
    $checkedList = $sizeList; // Выбранные размеры
    $productSize->size_id = $checkedList;
}
?>
<div class="product-form">

    <?php $form = ActiveForm::begin([
        'options' => ['class' => 'row ProductFromCheckboxSelector'],
        'fieldConfig' => [
            'options' => [
                'class' => 'col-sm-4 col-md-3',
            ],
            /*'labelOptions' => [
                'style' => 'font-weight: 500'
            ]*/
        ]
    ]) ?>

    <div class="form-group col-md-12" style="display: flex; align-items: right; justify-content: flex-end">
        <?= Html::submitButton($product->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Save'), ['class' => $product->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?= $form->field($product, 'category_id', ['options' => ['class' => 'col-sm-4 col-md-3 col-lg-2']])
        ->dropDownList(ArrayHelper::map($category, 'id', 'name', 'parentName'), ['prompt' => ''])->label('Товарная категория'); ?>

    <?= $form->field($product, 'name', ['options' => ['class' => 'col-md-7 col-lg-8']])->textInput(['maxlength' => true]) ?>

    <?= $form->field($product, 'sku', ['options' => ['class' => 'col-xs-4 col-md-2 col-lg-2']])->textInput(['maxlength' => true]) ?>

    <?= $form->field($product, 'manufacturer_color', ['options' => ['class' => 'col-xs-4 col-md-2 col-lg-2']])->textInput(['maxlength' => true]) ?>

    <!--<div class="h3 col-md-12"><?/*= Yii::t('backend', 'Photos') */?></div>-->

    <?= $form->field($product, 'photos', ['options' => ['class' => 'col-md-12']])->widget(
        \trntv\filekit\widget\Upload::class,
        [
            'url' => ['/file-storage/upload'],
            'sortable' => true,
            'acceptFileTypes' => new JsExpression('/(\.|\/)(gif|jpe?g|png|webp)$/i'),
            'maxFileSize' => 10000000, // 10 MiB
            'maxNumberOfFiles' => 30
        ])->label(Yii::t('backend', 'Photos'));
    ?>

    <?= $form->field($product, 'vendor_id', ['options' => ['class' => 'col-md-4 col-lg-3']])
        ->dropDownList(ArrayHelper::map($vendor, 'id', 'name'), ['prompt' => ''])->label('Поставщик'); ?>
    
    <?= $form->field($product, 'brand_id', ['options' => ['class' => 'col-sm-4 col-md-3 col-lg-2']])
        ->dropDownList(ArrayHelper::map($brand, 'id', 'name'), ['prompt' => ''])->label('Бренд'); ?>

    <?= $form->field($product, 'price', ['options' => ['class' => 'col-xs-4 col-lg-1']])->textInput(['maxlength' => true])->label(Yii::t('common', 'Vendor price') . ', $') ?>
    
    <?= $form->field($product, 'price_discount', ['options' => ['class' => 'col-xs-4 col-lg-1']])
        ->textInput(['maxlength' => true])->label() ?>
    
    <?= $form->field($product, 'price_discount_active', ['options' => ['class' => 'col-xs-12 col-md-4 col-lg-1']])->checkbox() ?>

    <?= $form->field($product, 'fictitious_price', ['options' => ['class' => 'col-xs-4 col-lg-1']])
        ->textInput(['maxlength' => true])->label() ?>

    <div class="clearfix"></div>


    <?php
    // Не удалять.
    
    /*
        echo $form->field($product, 'retail_absolute_surcharge')->textInput(['maxlength' => true]);
        echo $form->field($product, 'retail_relative_surcharge')->textInput(['maxlength' => true]);
        echo $form->field($product, 'retail_surcharge_status')->inline()->radioList(SurchargeStatus::getAll());
        echo $form->field($product, 'wholesale_absolute_surcharge')->textInput(['maxlength' => true]);
        echo $form->field($product, 'wholesale_relative_surcharge')->textInput(['maxlength' => true]);
        echo $form->field($product, 'wholesale_surcharge_status')->inline()->radioList(SurchargeStatus::getAll());
    */
    ?>

    <div class="clearfix"></div>
    
    <?= $form->field($product, 'description', ['options' => ['class' => 'col-md-12']])->textarea(['rows' => 5]) ?>

    <?= $form->field($productSize, 'size_id', ['options' => ['class' => 'col-lg-6']])->inline()->checkboxList($sizes)->label('Размеры') ?>


    <?= $this->render('_dynamic-form', [
        'form' => $form,
        'attributeDynamicModel' => $attributeDynamicModel,
        'attributes' => $attributes,
    ]) ?>

    <div class="clearfix"></div>

    <div style="display: flex; align-items: center;">
    <?= $form->field($product, 'under_order_status', ['options' => ['class' => 'col-md-1']])->checkbox() ?>

    <?= $form->field($product, 'under_order_description', ['options' => ['class' => 'col-md-3']])->textInput() ?>
    </div>

    <?= $form->field($product, 'productColors_ids', ['options' => ['class' => 'col-md-12']])->checkboxList($colorNameSortedList, [
        'item' => function ($index, $label, $name, $checked, $value) use ($hexSortedList) {
            $check = $checked ? ' checked="checked"' : '';
            return "<label class=\"form__param\" style='margin-right: 16px;'><div style='width: 13px; height: 13px; border-radius: 7px; background-color:" . $hexSortedList[$value] . "; display: inline-block; margin-right: 5px;'></div><input type=\"checkbox\" name=\"Product[productColors_ids][]\" value=\"$value\" $check><i></i> $label</label>";
        }], ['prompt' => 'Выберите цвет...']) ?>

    <div class="clearfix"></div>

    <?= $form->field($product, 'slug', ['options' => ['class' => 'col-md-6']])->textInput(['maxlength' => true, 'readonly' => $product->isNewRecord ? false : true]) ?>

    <?= $form->field($product, 'score', ['options' => ['class' => 'col-lg-1']])->textInput(['maxlength' => true]) ?>

    <div class="clearfix"></div>

    <?= $form->field($product, 'status', ['options' => ['style' => 'width: 15%']])->checkbox() ?>

    <?= $form->field($product, 'sale_view')->checkbox() ?>

    <div class="clearfix"></div>
    
    <?php
    # +------------------------+
    # |ДОПОЛНИТЕЛЬНЫЕ КАТЕГОРИИ|
    # +------------------------+
    echo $this->render('_product-category-ids', [
        'form' => $form,
        'product' => $product,
    ]);
    ?>

    <?= $form->field($modelVideo, 'link', ['options' => ['class' => 'col-sm-12']])->textInput()->label('Ссылка на видео (youtube.com)'); ?>
    
    <div class="clearfix"></div>

    <div class="form-group col-md-12">
        <?= Html::submitButton($product->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Save'), ['class' => $product->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

<!-- всплывающее окно для добавления цвета товару -->

<!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="myModalLabel">Назначение цвета</h4>
            </div>
            <div class="modal-body">

               <?= $form->field($product, 'color')->radioList($colorNameSortedList,[
                   'item' => function ($index, $label, $name, $checked, $value) use ($hexSortedList) {
                       $check = $checked ? ' checked="checked"' : '';
                       return "<label class=\"form__param\"><div style='width: 13px; height: 13px; background-color:" . $hexSortedList[$value] . "; display: inline-block; margin-right: 5px;'></div><input type=\"radio\" name=\"productColor\" value=\"$value\"$check> <i></i> $label</label><br>";
                   }], ['prompt' => 'Выберите цвет...'])->label(false); ?>
            </div>
            <div class="modal-footer">
                <button id="add" type="button" class="btn btn-primary" data-dismiss="modal">Добавить цвет</button>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>

    <?php if ($product['photos']) { ?>
        <div id="color_container" style="display: none;">
            <?php foreach ($product['photos'] as $photo) { ?>
                <input name="<?= $photo['name']; ?>" value="<?= $photo['color_id']; ?>" >
            <?php } ?>
        </div>
    <?php } ?>

</div>
