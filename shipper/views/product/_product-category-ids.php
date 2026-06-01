<?php

/** @var \yii\bootstrap\ActiveForm $form */
/** @var \common\models\Product $product */

# ---

/**
 * @var array {
 *     @var int $id
 *     @var int $parent_id
 *     @var string $name
 * }
 */
$categories = \common\models\Category::find()
    ->select(['id', 'parent_id', 'name'])
    ->orderBy(['name' => SORT_ASC])
    ->where(['status' => true])
    ->asArray()
    ->all()
;

/** @var \common\components\SortList */
$sortList = new \common\components\SortList([
    'data' => $categories,
    'prefix' => '——',
]);

/**
 * @var array {
 *     @var int $id
 *     @var string $name
 * }
 */
$data = \yii\helpers\ArrayHelper::map($sortList->getList(), 'id', 'name');

//echo $form
//    ->field($product, 'productCategoryIds')
//    ->dropDownList($data, ['multiple' => true, 'size' => 15])
//    ->label('Дополнительные категории')
//;

echo $form
    ->field($product, 'productCategoryIds', ['options' => ['class' => 'col-md-6']])
    ->widget(\dosamigos\multiselect\MultiSelect::class, [
        'data' => $data,
        'options' => [
            'multiple' => 'multiple',
        ],
        'clientOptions' => [
            'maxHeight' => 250,
            'numberDisplayed' => -1,
            'dropUp' => true,
        ],
    ])
    ->label('Дополнительные категории', [
        'style' => 'display: block;',
    ])
;

?>