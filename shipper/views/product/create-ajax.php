<?php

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
/* @var $brands \common\models\Brand [] */
/* @var $hexSortedList  */

$this->registerJs('
$(\'#product-category_id\').change(function () {
     $.pjax.reload({
             url: \'/product/create-ajax\',
             data: {
                category_id: $(this).val(),
             },
             container: \'#pjax-block\',
             timeout: false,
             replace : false
        });
});
');


if(!$product->isNewRecord) {
    $checkedList = $sizeList; // Выбранные размеры
    $productSize->size_id = $checkedList;
}
?>

<?php \yii\widgets\Pjax::begin(['timeout' => 10000, 'id' => 'pjax-block']); ?>
<div class="product-form">

    <?php $form = ActiveForm::begin([
        'id' => 'create-form',
        'action' => '/product/create-ajax',
        'options' => ['class' => 'row ProductFromCheckboxSelector'],
        'fieldConfig' => [
            'options' => [
                'class' => 'col-sm-4 col-md-3',
            ],
        ]
    ]) ?>

    <div class="form-group col-md-12" style="display: flex; align-items: right; justify-content: flex-end">
        <?= Html::submitButton($product->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Save'), ['class' => $product->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?/*= $form->field($product, 'category_id', ['options' => ['class' => 'col-md-6']])
        ->dropDownList(ArrayHelper::map($category, 'id', 'name', 'parentName'), ['prompt' => ''])->label('Товарная категория'); */?>

    <?= $form->field($product, 'category_id', ['options' => ['class' => '']])
        ->hiddenInput(['value' => \common\models\Category::WITHOUT_CATEGORY])->label(false); ?>

    <?= $form->field($product, 'name', ['options' => ['class' => 'col-md-6']])->textInput(['maxlength' => true]) ?>

    <?= $form->field($product, 'sku', ['options' => ['class' => 'col-md-6']])->textInput(['maxlength' => true]) ?>

    <?= $form->field($product, 'manufacturer_color', ['options' => ['class' => 'col-md-6']])->textInput(['maxlength' => true]) ?>

    <?= $form->field($product, 'photos', ['options' => ['class' => 'col-md-12']])->widget(
        \trntv\filekit\widget\Upload::class,
        [
            'url' => ['/file-storage/upload'],
            'id' => 'upload-photos',
            'sortable' => true,
            'acceptFileTypes' => new JsExpression('/(\.|\/)(gif|jpe?g|png)$/i'),
            'maxFileSize' => 10000000, // 10 MiB
            'maxNumberOfFiles' => 30
        ])->label(Yii::t('backend', 'Photos'));
    ?>

    <?= $form->field($product, 'vendor_id', ['options' => ['class' => '']])
        ->hiddenInput(['value' => Yii::$app->user->identity->vendor_id])->label(false) ?>

    <?php if (count($brands) > 1) {
        echo $form->field($product, 'brand_id', ['options' => ['class' => 'col-md-6']])
            ->dropDownList(ArrayHelper::map($brands, 'id', 'name'), ['prompt' => ''])->label('Бренд');
    } elseif ($brands) {
        echo $form->field($product, 'brand_id', ['options' => ['class' => '']])
            ->hiddenInput(['value' => $brands[0]->id])->label(false);
    } ?>

    <?= $form->field($product, 'price', ['options' => ['class' => 'col-md-6']])->textInput(['maxlength' => true])->label(Yii::t('common', 'Vendor price') . ', $') ?>

    <?= $form->field($product, 'price_discount', ['options' => ['class' => 'col-md-6']])
        ->textInput(['maxlength' => true])->label() ?>

    <?= $form->field($product, 'price_discount_active', ['options' => ['class' => 'col-md-4']])->checkbox() ?>

    <div class="clearfix"></div>

    <br>

    <?= $form->field($product, 'description', ['options' => ['class' => 'col-md-12']])->textarea(['rows' => 5]) ?>

    <?= $form->field($productSize, 'size_id', ['options' => ['class' => 'col-md-12']])->inline()->checkboxList($sizes)->label('Размеры') ?>

    <?= $this->render('_dynamic-form', [
        'form' => $form,
        'attributeDynamicModel' => $attributeDynamicModel,
        'attributes' => $attributes,
    ]) ?>

    <div class="clearfix"></div>

    <div style="display: flex; align-items: center;">
        <?= $form->field($product, 'under_order_status', ['options' => ['class' => 'col-md-3']])->checkbox() ?>

        <?= $form->field($product, 'under_order_description', ['options' => ['class' => 'col-md-4']])->textInput() ?>
    </div>

    <br><br>

    <?= $form->field($product, 'productColors_ids', ['options' => ['class' => 'col-md-12']])->checkboxList($colorNameSortedList, [
        'item' => function ($index, $label, $name, $checked, $value) use ($hexSortedList) {
            $check = $checked ? ' checked="checked"' : '';
            return "<label class=\"form__param\" style='margin-right: 16px;'><div style='width: 13px; height: 13px; border-radius: 7px; background-color:" . $hexSortedList[$value] . "; display: inline-block; margin-right: 5px;'></div><input type=\"checkbox\" name=\"Product[productColors_ids][]\" value=\"$value\" $check><i></i> $label</label>";
        }], ['prompt' => 'Выберите цвет...'])->label('Цвета для поиска по фильтрам') ?>

    <div class="clearfix"></div>

    <?= $form->field($product, 'status', ['options' => ['class' => '']])->hiddenInput(['value' => STATUS_INACTIVE])->label(false) ?>

    <div class="clearfix"></div>

    <?= $form->field($modelVideo, 'link', ['options' => ['class' => 'col-sm-12']])->textInput()->label('Ссылка на видео (youtube.com)'); ?>

    <div class="clearfix"></div>

    <div class="form-group col-md-12">
        <?= Html::submitButton($product->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Save'), ['class' => $product->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<?php \yii\widgets\Pjax::end(); ?>