<?php

namespace common\components;

use Yii;

use yii\base\DynamicModel;
use yii\helpers\StringHelper;

use common\models\Product;
use common\models\Attribute;
use common\models\AttributeValue;

class AttributeDynamicModel extends DynamicModel
{
    /**
     * @var array $labels Массив с названиями атрибутов
     */
    protected $labels = [/* ... */];
    
    /**
     * Переопределяет parent::attributeLabels()
     * 
     * @return array
     */
    public function attributeLabels()
    {
        return $this->labels;
    }
    
    /**
     * Устанавливает названия атрибутов в свойство $this->labels
     * 
     * @param array $labels
     * 
     * @return void
     */
    public function setAttributeLabels(array $labels = [/* ... */])
    {
        $this->labels = $labels;
    }
    
    /**
     * Создаёт динамическую модель со всеми атрибутами и их русскими названиями
     * 
     * @return AttributeDynamicModel
     */
    public static function instance($refresh = false)
    {
        $attributeListWithSlug = Attribute::find()->select(['slug', 'id'])->indexBy('id')->column();
        $attributeListWithName = Attribute::find()->select(['name', 'id'])->indexBy('id')->column();
        
        // заменяет xxxxx-yyyyy на xxxxx_yyyyy
        $attributeListWithSlug = array_map(function ($slug) {
            return str_replace('-', '_', $slug);
        }, $attributeListWithSlug);
        
        $attributeListForLabels = array_combine($attributeListWithSlug, $attributeListWithName);
        
        $attributeDynamicModel = new self($attributeListWithSlug);
        $attributeDynamicModel->setAttributeLabels($attributeListForLabels);
        
        return $attributeDynamicModel;
    }
    
    /**
     * Создаёт экземляр AttributeDynamicModel и заполняет значениями из базы
     * 
     * @param Product $product
     * 
     * @return AttributeDynamicModel
     */
    public static function instanceWithValues(Product $product)
    {
        $attributeDynamicModel = self::instance();
        
        foreach ($product->attributeValues as $attributeValue) {
            $slug = str_replace('-', '_', $attributeValue->attributeRelation->slug);
            $attributeDynamicModel->{$slug} = self::transformValue($attributeValue->value);
        }
        
        return $attributeDynamicModel;
    }
    
    /**
     * Получает массив значений атрибутов из $_POST по названию класса
     * 
     * @param string|null $formName
     * @param array $inputData
     * 
     * @return array
     */
    public static function getInputData($formName = null, $inputData = [/* ... */])
    {
        $scope = $formName ?? StringHelper::basename(__CLASS__);
        
        foreach (Yii::$app->request->post($scope, [/* ... */]) as $attributeId => $value) {
            $inputData[$attributeId] = reset($value);
        }
        
        return $inputData;
    }
    
    /**
     * Сохраняет модель AttributeValue со своими значениями
     * 
     * @param int $productId
     * @param int $attributeId
     * @param mixed $value
     * 
     * @return bool
     */
    public static function saveAttributeValue($productId, $attributeId, $value)
    {
        $attributeValue = new AttributeValue;
        
        $attributeValue->product_id   = $productId;
        $attributeValue->attribute_id = $attributeId;
        $attributeValue->value        = is_array($value) ? json_encode($value) : $value;
        
        return $attributeValue->save();
    }
    
    /**
     * Сохраняет все модели AttributeValue пришедшие из self::getInputData()
     * 
     * @param int $productId
     * @param array $dynamicModelData
     * 
     * @return void
     */
    public static function saveAttributeValues($productId, array $dynamicModelData)
    {
        foreach ($dynamicModelData as $attributeId => $value) {
            
            // Отклоняем значения с пустыми строками
            if ( empty($value) ) {
                continue;
            }
            
            self::saveAttributeValue($productId, $attributeId, $value);
        }
    }
    
    /**
     * Обновляет значения атрибутов
     * 
     * @param int $productId
     * @param array $dynamicModelData
     * 
     * @return void
     */
    public static function updateAttributeValues($productId, array $dynamicModelData)
    {
        foreach ($dynamicModelData as $attributeId => $value) {
            $attributeValue = AttributeValue::findOne([
                'product_id' => $productId,
                'attribute_id' => $attributeId,
            ]) ?? new AttributeValue;
            
            // Удаляем пустые строки или отклоняем
            if ( ! $attributeValue->getIsNewRecord() && empty($value) || empty($value) ) {
                $attributeValue->delete();
                
                continue;
            }
            
            $attributeValue->product_id   = $productId;
            $attributeValue->attribute_id = $attributeId;
            $attributeValue->value        = is_array($value) ? json_encode($value) : $value;

            $attributeValue->save();
        }
    }
    
    /**
     * Преобразует значение из БД в тип, пригодный для отображения
     * 
     * @param mixed $data
     * 
     * @return string|int|array
     */
    private static function transformValue($data)
    {
        $value = json_decode($data);
        
        return json_last_error() == JSON_ERROR_NONE ? $value : $data;
    }
}
