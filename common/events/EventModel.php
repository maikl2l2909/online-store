<?php

namespace common\events;

use common\models\User;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\behaviors\BlameableBehavior;
use yii\helpers\Json;

class EventModel extends ActiveRecord
{
    /** @var array|null Детали события в виде массива или NULL */
    public $details;
    
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%events}}';
    }
    
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
            BlameableBehavior::class,
        ];
    }
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['element_id', 'element_type', 'event_type'], 'required'],
            [['element_id', 'created_at', 'updated_at', 'created_by', 'updated_by'], 'integer'],
            [['element_type'], 'in', 'range' => ElementType::getConstantsByName()],
            [['event_type'], 'in', 'range' => EventType::getConstantsByName()],
            [['message'], 'string', 'max' => 255],
            [['details_json'], 'safe'],
        ];
    }
    
    /**
     * @inheritdoc
     */
    public function afterFind()
    {
        if ($attributeValue = $this->getAttribute('details_json')) {
            $this->details = Json::decode($attributeValue);
        }
        
        parent::afterFind();
    }
    
    /**
     * @inheritdoc
     */
    public function beforeSave($insert)
    {
        if ($this->details) {
            $attributeValue = Json::encode($this->details);
            $this->setAttribute('details_json', $attributeValue);
        }
        
        return parent::beforeSave($insert);
    }

    public function getResponsible()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
    }
}
