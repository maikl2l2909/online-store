<?php

namespace common\models;

/**
 * @property integer $created_at
 */
class WebsiteReview extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%website_review}}';
    }
    
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            \yii\behaviors\TimestampBehavior::class,
        ];
    }
    
    /**
     * {@inheritdoc}
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            $this->ip = \inet_pton(
                empty($this->ip)
                    ? (\Yii::$app->request->getUserIp() ?: '::1')
                    : $this->ip
            );
            
            return true;
        }
        
        return false;
    }
    
    /**
     * {@inheritdoc}
     */
    public function afterFind()
    {
        if (!empty($this->ip)) {
            $this->ip = @\inet_ntop($this->ip);
        }
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'phone', 'content'], 'required'],
            [['name', 'phone', 'content'], 'trim'],
            [['name'], 'string', 'max' => 30],
            [['phone'], 'string', 'max' => 20],
            [['content'], 'string'],
            [['active'], 'default', 'value' => false],
            [['active'], 'boolean'],
            [['updated_at'], 'integer'],
            // IP work automaticaly through ActiveRecord events
        ];
    }
    
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'Айдишник',
            'name' => 'Имя пользователя',
            'phone' => 'Номер телефона',
            'content' => 'Отзыв',
            'active' => 'Активен',
            'created_at' => 'Создан',
            'updated_at' => 'Изменён',
            'ip' => 'Айпи',
        ];
    }
    
    /**
     * Сохраняет отзыв по данным из формы
     * 
     * @param \frontend\forms\WebsiteReviewForm $inputForm
     * 
     * @return bool
     */
    public static function createViaInputForm(\frontend\forms\WebsiteReviewForm $inputForm)
    {
        $review = new self();
        
        $review->name = $inputForm->name;
        $review->phone = $inputForm->phone;
        $review->content = $inputForm->content;
        
        return $review->save();
    }
}
