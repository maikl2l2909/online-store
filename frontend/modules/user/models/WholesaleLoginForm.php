<?php
namespace frontend\modules\user\models;

use cheatsheet\Time;
use common\models\User;
use Yii;
use yii\base\Model;
use yii\helpers\Html;
use yii\web\ForbiddenHttpException;

/**
 * Login form
 */
class WholesaleLoginForm extends Model
{
    public $email;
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
            [['email', 'password'], 'required'],
            // rememberMe must be a boolean value
            ['rememberMe', 'boolean'],
            // password is validated by validatePassword()
            ['password', 'validatePassword'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'email'=>Yii::t('frontend', 'Email'),
            'password'=>Yii::t('frontend', 'Password'),
            'rememberMe'=>Yii::t('frontend', 'Remember Me'),
        ];
    }


    /**
     * Validates the password.
     * This method serves as the inline validation for password.
     */
    public function validatePassword()
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();
            if (!$user || !$user->validatePassword($this->password)) {
                $this->addError('password', Yii::t('frontend', 'Incorrect username or password.'));
            }
        }
    }

    /**
     * Logs in a user using the provided username and password.
     *
     * @return boolean whether the user is logged in successfully
     */
    public function login()
    {
        if ($this->validate()) {
            if (Yii::$app->user->login($this->getUser(), $this->rememberMe ? Time::SECONDS_IN_A_MONTH : 0)) {
                if (!Yii::$app->user->can('wholesaler')) {
                    Yii::$app->user->logout();
                    Yii::$app->session->setFlash('opt', [
                        'body' => 'Вы не зарегестрированы в качестве оптового покупателя. Зарегестрироваться можно на этой странице : ' . Html::a('opt.modnayamoda.by/lp', ['/lp']),
                        'options' => ['class' => 'alert-success']
                    ]);
                    return false;
                }
                return true;
            }
        }
        return false;
    }

    /**
     * Finds user by [[username]]
     *
     * @return User|null
     */
    public function getUser()
    {
        if ($this->user === false) {
            $this->user = User::find()
                ->active()
                ->andWhere(['email'=>$this->email])
                ->one();
        }

        return $this->user;
    }
}
