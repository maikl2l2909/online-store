<?php

namespace common\validators;

class PhoneRequiredValidator extends \yii\validators\RequiredValidator
{
    private $variants = [
        'BY' => 'Пожалуйста, укажите номер вашего мобильного телефона. Например, +375 (99) 999 99 99',
        'RU' => 'Пожалуйста, укажите номер вашего мобильного телефона. Например, +7 (999) 999 99 99',
        'UA' => 'Пожалуйста, укажите номер вашего мобильного телефона. Например, +380 (99) 999 99 99',
        'KZ' => 'Пожалуйста, укажите номер вашего мобильного телефона. Например, +7 (7) 999 99 99',
    ];
    
    public function init()
    {
        parent::init();
        
        $this->message = $this->variants[\Yii::$app->isoCode ?? 'RU'];
    }
}
