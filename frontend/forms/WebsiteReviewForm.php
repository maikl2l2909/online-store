<?php

namespace frontend\forms;

class WebsiteReviewForm extends \yii\base\Model
{
    /**
     * @var string $name Имя пользователя
     * @var string $phone Номер телефона в виде строки
     * @var string $text Текст отзыва
     */
    public
        $name,
        $phone,
        $content
    ;
    
    /** @var array Сообщения ошибок для полей ввода */
    private $message = [
        'name.required' => 'Укажите своё имя',
        'phone.required' => 'Оставьте нам свой номер телефона. Он не будет опубликован.',
        'content.required' => 'Напишите отзыв о магазине',
        'name.tooLong' => 'Слишком длинное имя. Попробуйте сократить.',
        'phone.tooShort' => 'Номер телефона слишком короткий',
        'phone.tooLong' => 'Удалите лишние символы из номера телефона',
    ];
    
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            ['name', 'required', 'message' => $this->message['name.required']],
            ['phone', 'required', 'message' => $this->message['phone.required']],
            ['content', 'required', 'message' => $this->message['content.required']],
            ['name', 'string', 'max' => 50, 'tooLong' => $this->message['name.tooLong']],
            ['phone', 'string', 'min' => 5, 'max' => 20, 'tooShort' => $this->message['phone.tooShort'], 'tooLong' => $this->message['phone.tooLong']],
            ['content', 'string'],
        ];
    }
    
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'name' => 'Ваше имя',
            'phone' => 'Номер телефона',
            'content' => 'Отзыв',
        ];
    }
}
