<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 27.12.2018
 * Time: 17:10
 */

namespace frontend\forms;

use yii\base\Model;

class MailingListForm extends Model
{
    /**
     * @var
     */
    public $email;

    public function rules()
    {
        return [
            [['email'], 'required', 'message' => 'Пожалуйста, укажите правильно ваш email.'],
            [['email'], 'email'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'email'=> \Yii::t('frontend', 'E-mail'),
        ];
    }
}