<?php

namespace opt\modules\user\models;

use cheatsheet\Time;
use common\models\User;
use common\models\OptUser;
use Yii;
use yii\base\Exception;
use yii\base\Model;
use yii\web\ForbiddenHttpException;

/**
 * Login form
 */
class LoginForm extends Model
{
    public $username;
    public $password;
    public $rememberMe = true;

    private $user = false;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            // username and password are both required
            [['username', 'password'], 'required'],
            // rememberMe must be a boolean value
            ['rememberMe', 'boolean'],
            // password is validated by validatePassword()
            ['password', 'validatePassword'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'username' => Yii::t('backend', 'Username'),
            'password' => Yii::t('backend', 'Password'),
            'rememberMe' => Yii::t('backend', 'Remember Me')
        ];
    }

    /**
     * Validates the password.
     * This method serves as the inline validation for password.
     */
    public function validatePassword()
    {
        if (!$this->hasErrors()) {
            $users = $this->getUsers();
            $validate = false;

            /* @var $users OptUser[] */
            foreach($users as $user) {
                if (!$user || !$user->validatePassword($this->password)) {
                    $validate = false;
                } else {
                    $this->user = $user;
                    $validate = true; break;
                }
            }

            $validate ?: $this->addError('password', Yii::t('backend', 'Incorrect username or password.'));
        }
    }

    /**
     * Logs in a user using the provided username and password.
     * @return bool whether the user is logged in successfully
     * @throws ForbiddenHttpException
     */
    public function login()
    {
        if ($this->validate()) {
            if (Yii::$app->user->login($this->user, $this->rememberMe ? Time::SECONDS_IN_A_MONTH : 0)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Finds user by [[username]]
     *
     * @return OptUser|null
     */
    public function getUser()
    {
        if ($this->user === false) {
            $this->user = OptUser::find()
                ->andWhere(['username' => $this->username])
                ->one();
        }

        return $this->user;
    }

    public function getUsers()
    {
        if ($this->user === false) {

            $this->user = OptUser::find()
                ->andWhere(['username' => $this->username])
                ->all();
        }

        return $this->user;
    }
}
