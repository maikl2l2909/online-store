<?php
namespace opt\modules\user\models;

use cheatsheet\Time;
use common\commands\SendEmailCommand;
use common\models\OptUser;
use common\models\User;
use common\models\UserToken;
use opt\modules\user\Module;
use yii\base\Exception;
use yii\base\Model;
use Yii;
use yii\base\Security;
use yii\helpers\Url;
use common\models\OptUserPhone;

/**
 * Signup form
 */
class SignupForm extends Model
{
    /**
     * @var
     */
    public $username;
    /**
     * @var
     */
    public $email;
    /**
     * @var
     */
    public $password;
    /**
     * @var
     */
    public $userPhone;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            ['username', 'filter', 'filter' => 'trim'],
            ['username', 'required'],
            ['username', 'string', 'min' => 2, 'max' => 255],

            ['email', 'filter', 'filter' => 'trim'],
            ['email', 'required'],
            ['email', 'email'],

            ['password', 'string', 'min' => 6],

            ['userPhone', 'required'],
            ['userPhone', 'string'],
        ];
    }

    /**
     * @return array
     */
    public function attributeLabels()
    {
        return [
            'username'=>Yii::t('frontend', 'Username'),
            'email'=>Yii::t('frontend', 'E-mail'),
            'password'=>Yii::t('frontend', 'Password'),
            'userPhone'=>Yii::t('common', 'Phone'),
        ];
    }

    /**
     * Signs user up.
     *
     * @return User|null the saved model or null if saving fails
     */
    public function signup()
    {
        if ($this->validate()) {
            $shouldBeActivated = $this->shouldBeActivated();
            $password = Yii::$app->getSecurity()->generateRandomString(8);
            $opt_user = new OptUser();
            $opt_user->username = $this->username;
            $opt_user->email = $this->email;
            $opt_user->status = $shouldBeActivated ? User::STATUS_NOT_ACTIVE : User::STATUS_ACTIVE;
            $opt_user->setPassword($password);
            if(!$opt_user->save()) {
                throw new Exception("User couldn't be  saved");
            };
            $opt_user->afterSignup();

            $userPhone = new OptUserPhone();
            $userPhone->opt_user_id = $opt_user->id;
            $userPhone->phone = $this->userPhone;
            $userPhone->save();

            Yii::$app->mailer->compose(['html' => 'oauth_welcome.php'], ['user' => $opt_user, 'password' => $password])
                ->setFrom(env('ROBOT_EMAIL'))
                ->setTo($this->email)
                ->setSubject(Yii::t('frontend', '{app-name} | Информация о пользователе', ['app-name' => 'modnayamoda.by']))
                ->send();

            return $opt_user;
        }

        return null;
    }

    /**
     * @return bool
     */
    public function shouldBeActivated()
    {
        /** @var Module $userModule */
        $userModule = Yii::$app->getModule('user');
        if (!$userModule) {
            return false;
        } elseif ($userModule->shouldBeActivated) {
            return true;
        } else {
            return false;
        }
    }
}
