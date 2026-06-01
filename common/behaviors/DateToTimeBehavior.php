<?php

namespace common\behaviors;

use yii\behaviors\AttributeBehavior;
use yii\base\InvalidConfigException;
use yii\db\ActiveRecord;

class DateToTimeBehavior extends AttributeBehavior
{
    public $attribute;
    
    public $format;
    
    public function getValue($event)
    {
        if (empty($this->attribute) || empty($this->format)) {
            throw new InvalidConfigException('Атрибут "attribute" или "format"' .
                'не указан в конфигурации класса ' . $this->owner->className());
        }
        
        if ($event->name === ActiveRecord::EVENT_BEFORE_VALIDATE) {
            if ((!empty($this->owner->{$this->attributes[$event->name]}))) {
                $this->owner->{$this->attribute} = strtotime($this->owner->{$this->attributes[$event->name]});
                return date($this->format, $this->owner->{$this->attribute});
            }
            
            $this->owner->updateAttributes([$this->attribute => null]);
            
            return null;
        }
        
        if ($event->name === ActiveRecord::EVENT_AFTER_FIND) {
            if (empty($this->owner->{$this->attribute})) {
                return null;
            }
            
            $this->owner->{$this->attributes[$event->name]} = date($this->format, $this->owner->{$this->attribute});
            return $this->owner->{$this->attributes[$event->name]};
        }
        
        return null;
    }
}
