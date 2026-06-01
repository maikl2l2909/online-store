<?php
use yii\helpers\ArrayHelper;
use frontend\models\FilterSetData;

/**
 *
 * @var $allColors \common\models\Color []
*/

frontend\assets\ChipsAsset::register($this);

$queryParams = Yii::$app->request->getQueryParams();

$chipsFilters = [
    'productColors_ids' => ArrayHelper::map($allColors,'id','name'),
    'brand_id' => ArrayHelper::map($brands,'id','name'),
    'productSizes_ids' => $allSizes,
    'height' => FilterSetData::getHeightRanges(),
    'price_range' => FilterSetData::getPriceRanges(Yii::$app->currencyCode),
    'discount_range' => FilterSetData::getDiscountRanges(),
    'sku' => isset($queryParams['sku']) ? [$queryParams['sku'] => 'Артикул: ' . $queryParams['sku']] : '',
];

// Удаление ненужных парамитров фильтров для создания чипсов
foreach(array_keys(array_diff_key($queryParams, $chipsFilters)) as $value){
    unset($queryParams[$value]);
} ?>

<div class="col-right-chips">
<?php foreach($queryParams as $filterName=>$filterValue){
    if(!is_array($filterValue)){ // input type="radio" возращает строку
        echo '<span class="chip">' . $chipsFilters[$filterName][$filterValue] . '
                   <label id="close" name="'.$filterName.'" class="material-icons close">
                        close
                   </label>
              </span>';
    }
    else {
        foreach ($filterValue as $valueId => $valueName)
            echo '<span class="chip">' . $chipsFilters[$filterName][$valueName] . '
                       <label for="' . $filterName . '[]' . $filterValue[$valueId] . '"  class="material-icons close">
                            close
                       </label>
                  </span>';
        }
    } ?>
</div>