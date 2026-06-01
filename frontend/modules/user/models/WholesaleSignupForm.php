<?php
namespace frontend\modules\user\models;

use common\models\User;
use opt\modules\user\Module;
use yii\base\Exception;
use yii\base\Model;
use Yii;
use common\models\UserPhone;
use common\models\UserToken;
use cheatsheet\Time;

/**
 * Signup form
 */
class WholesaleSignupForm extends Model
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

            if ($user = User::findByEmail($this->email)) {
//                $user = User::findByEmail($this->email);
                $auth = Yii::$app->authManager;

                if (!isset($auth->getAssignments($user->id)['wholesaler'])) {
                    $auth->assign($auth->getRole('wholesaler'), $user->getId());
                }
                
                # /fetch token
                $userToken = UserToken::findOne([
                    'user_id' => $user->id,
                    'type' => UserToken::TYPE_FAST_LOGIN,
                ]);
                
                if ($userToken) {
                    $userToken->renew(Time::SECONDS_IN_A_WEEK);
                } else {
                    $userToken = UserToken::create($user->id, UserToken::TYPE_FAST_LOGIN, Time::SECONDS_IN_A_WEEK);
                }
                # ./fetch token
                
                Yii::$app->mailer->compose(['html' => 'opt_oauth_welcome.php'], ['user' => $user, 'userToken' => $userToken, 'email' => $user->email])
                    ->setTo($this->email)
                    ->setSubject(Yii::t('frontend', '{app-name} | Информация о пользователе', ['app-name' => 'opt.modnayamoda.by']))
                    ->send();

                Yii::$app->session->setFlash('opt', [
                    'body' => 'ВНИМАНИЕ: Ваша регистрация прошла успешно! Письмо с доступом к оптовому Прайсу и Каталогу придёт к вам на почту в течение 10 минут.',
                    'options' => ['class' => 'alert-success']
                ]);

                return $user;
            } else {
                $user = new User();
                $user->username = $this->email;
                $user->email = $this->email;
                $user->status = $shouldBeActivated ? User::STATUS_NOT_ACTIVE : User::STATUS_ACTIVE;
                $user->setPassword($password);
                if(!$user->save()) {
                    throw new Exception("User couldn't be  saved");
                };

                $auth = Yii::$app->authManager;
                $auth->assign($auth->getRole('wholesaler'), $user->getId());

                $user->afterSignup(['firstname' => $this->username]);

                $userPhone = new UserPhone();
                $userPhone->user_id = $user->id;
                $userPhone->phone = $this->userPhone;
                $userPhone->save();

                Yii::$app->mailer->compose(['html' => 'opt_oauth_welcome.php'], ['user' => $user, 'password' => $password, 'email' => $user->email])
//                    ->setFrom(env('ROBOT_EMAIL'))
                    ->setTo($this->email)
                    ->setSubject(Yii::t('frontend', '{app-name} | Информация о пользователе', ['app-name' => 'modnayamoda.by']))
                    ->send();

                Yii::$app->session->setFlash('opt', [
                    'body' => 'ВНИМАНИЕ: Ваша регистрация прошла успешно! Письмо с доступом к оптовому Прайсу и Каталогу придёт к вам на почту в течение 10 минут.',
                    'options' => ['class' => 'alert-success']
                ]);

                return $user;
            }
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
