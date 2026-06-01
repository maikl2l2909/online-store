<?php

/* @var $attributeDynamicModel  */
/* @var $form \yii\widgets\ActiveForm|static */
/* @var $this \yii\web\View */
/* @var $attributes  */
?>
<?php

use common\models\AttributeOptions;

foreach ($attributes ?? [] as $attribute) {
        
    // Конфигурация поля
    $ruleName  = str_replace('-', '_', $attribute->slug);
    $fieldName = sprintf('[%d]%s', $attribute->id, $ruleName);
    $labelName = empty($attribute->unit) ? $attribute->name : $attribute->name . ' (' . $attribute->unit . ')';
        
    if ($attribute->required) {
        $attributeDynamicModel->addRule($ruleName, 'required');
    }
    
    // Отображение по типу
    switch ($attribute->attribute_type_id) {

        // Input
        case 1:
            $attributeDynamicModel->addRule($ruleName, 'string', ['max' => 255]);
            echo $form->field($attributeDynamicModel, $fieldName, ['options' => ['class' => 'col-lg-6']])
                ->textInput(['maxlength' => true])->label($labelName);
            break;

        // Textarea
        case 2:
            $attributeDynamicModel->addRule($ruleName, 'string');
            echo $form->field($attributeDynamicModel, $fieldName)->textarea(['rows' => 5])->label($labelName);
            break;

        // Checkbox
        case 3:
            $attributeDynamicModel->addRule($ruleName, 'boolean');
            echo $form->field($attributeDynamicModel, $fieldName)->checkbox()->label($labelName);
            break;

        // Radio
        case 4:
            $attributeDynamicModel->addRule($ruleName, 'integer');
            $options = AttributeOptions::find()->where(['attribute_id' => $attribute->id])->select(['value', 'id'])->indexBy('id')->column();
            echo $form->field($attributeDynamicModel, $fieldName)->inline()->radioList($options)->label($labelName);
            break;

        // Select
        case 5:
            $attributeDynamicModel->addRule($ruleName, 'integer');
            $options = AttributeOptions::find()->where(['attribute_id' => $attribute->id])->select(['value', 'id'])->indexBy('id')->column();
            echo $form->field($attributeDynamicModel, $fieldName, ['options' => ['class' => 'col-lg-4']])
                ->dropDownList($options, ['prompt' => ''])->label($labelName);
            break;

        // Сheckboxlist
        case 6:
            $attributeDynamicModel->addRule($ruleName, 'integer');
            $options = AttributeOptions::find()->where(['attribute_id' => $attribute->id])->select(['value', 'id'])->indexBy('id')->column();
            echo $form->field($attributeDynamicModel, $fieldName)->inline()->checkboxList($options)->label($labelName);
            break;
    }
}
