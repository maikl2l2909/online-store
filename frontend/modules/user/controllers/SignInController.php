<?php

namespace frontend\modules\user\controllers;

use common\components\AuthHandler;
use common\models\UserPhone;
use frontend\modules\user\models\WholesaleLoginForm;
use frontend\modules\user\models\WholesaleSignupForm;
use kotchuprik\authclient\Odnoklassniki;
use Yii;
use yii\authclient\AuthAction;
use yii\base\Exception;
use yii\base\InvalidParamException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use yii\web\BadRequestHttpException;
use yii\web\Response;
use yii\widgets\ActiveForm;
use common\commands\SendEmailCommand;
use common\models\User;
use common\models\UserToken;
use frontend\modules\user\models\LoginForm;
use frontend\modules\user\models\PasswordResetRequestForm;
use frontend\modules\user\models\ResetPasswordForm;
use frontend\modules\user\models\SignupForm;

use common\models\Auth;
use yii\authclient\clients\Facebook;
use yii\authclient\clients\Google;
use yii\authclient\clients\VKontakte;

/**
 * Class SignInController
 * @package frontend\modules\user\controllers
 * @author Eugene Terentev <eugene@terentev.net>
 */
class SignInController extends \yii\web\Controller
{

    public $layout = '@frontend/views/layouts/signIn.php';

    /**
     * @return array
     */
    public function actions()
    {
        return [
            'oauth' => [
                'class' => AuthAction::class,
                'successCallback' => [$this, 'onAuthSuccess'],
            ],
            'oauth-wholesale' => [
                'class' => AuthAction::class,
                'successCallback' => [$this, 'onAuthSuccessWholesale'],
            ]
        ];
    }

    /**
     * @inheritdoc
     */
    public function beforeAction($action)
    {
        if ($action->id == 'wholesale-login') {
            $this->enableCsrfValidation = false;
        }

        return parent::beforeAction($action);
    }

    /**
     * @return array
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => [
                            'signup', 'login', 'request-password-reset', 'reset-password', 'oauth', 'oauth-wholesale', 'activation' , 'continue-registration',  'continue-registration-wholesale', 'wholesale-signup', 'wholesale-login', 'wholesale-fast-login',
                        ],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => [
                            'signup', 'login', 'request-password-reset', 'reset-password', 'oauth', 'oauth-wholesale', 'activation', 'wholesale-signup', 'wholesale-login', 'wholesale-fast-login',
                        ],
                        'allow' => false,
                        'roles' => ['@'],
                        'denyCallback' => function () {
                            return Yii::$app->controller->redirect(['/user/default/index']);
                        },
                    ],
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ]
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * @return array|string|Response
     */
    public function actionLogin()
    {
        $model = new LoginForm();
        if (Yii::$app->request->isAjax) {
            $model->load($_POST);
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ActiveForm::validate($model);
        }

        $redirectToCart = isset($_SESSION['fromCart']) ? $_SESSION['fromCart'] : null;

        if ($redirectToCart == 'true') {
            if ($model->load(Yii::$app->request->post()) && $model->login()) {
                return $this->redirect('/cart/order');
            }
        }

        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        return $this->render('login', [
            'model' => $model
        ]);
    }

    /**
     * Быстрая авторизация оптового клиента по токену
     *
     * @param string $token
     *
     * @return \yii\web\Response
     */
    public function actionWholesaleFastLogin($token)
    {
        $userToken = \common\models\UserToken::find()
            ->byToken($token)
            ->byType(UserToken::TYPE_FAST_LOGIN)
            ->notExpired()
            ->one()
        ;

        if (!$userToken) {
            return $this->redirect(['sign-in/wholesale-login']);
        }

        \Yii::$app->getUser()->login($userToken->user, \cheatsheet\Time::SECONDS_IN_A_MONTH);

        $userToken->delete();

        return $this->redirect('/');
    }

    /**
     * @return array|string|Response
     */
    public function actionWholesaleLogin()
    {
        $this->layout = '/opt-login';
        $model = new WholesaleLoginForm();
        if (Yii::$app->request->isAjax) {
            $model->load($_POST);
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ActiveForm::validate($model);
        }

        $redirectToCart = isset($_SESSION['fromCart']) ? $_SESSION['fromCart'] : null;

        if ($redirectToCart == 'true') {
            if ($model->load(Yii::$app->request->post()) && $model->login()) {
                return $this->redirect('/cart/order');
            }
        }

        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->redirect('/');
        }

        return $this->render('wholesale-login', [
            'model' => $model
        ]);
    }

    /**
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        if (APP_IS_WHOLESALE) {
            return $this->redirect(['wholesale-login']);
        }

        return $this->goHome();
    }

    /**
     * @return string|Response
     */
    public function actionSignup()
    {

        $model = new SignupForm();
        if ($model->load(Yii::$app->request->post())) {
            $user = $model->signup();
            if ($user) {
                if ($model->shouldBeActivated()) {
                    Yii::$app->getSession()->setFlash('alert', [
                        'body' => Yii::t(
                            'frontend',
                            'Your account has been successfully created. Check your email for further instructions.'
                        ),
                        'options' => ['class' => 'alert-success']
                    ]);
                } else {
                    Yii::$app->getUser()->login($user);
                }

                $redirectToCart = isset($_SESSION['fromCart']) ? $_SESSION['fromCart'] : null;
                if ($redirectToCart == 'true') {
                        return $this->redirect('/cart/order');
                }

                return $this->goHome();
            }
        }

        return $this->render('signup', [
            'model' => $model
        ]);
    }

    /**
     * @return string|Response
     */
    public function actionWholesaleSignup()
    {
        $model = new WholesaleSignupForm();

        if (Yii::$app->request->post() && $model->load(Yii::$app->request->post())) {
            $user = $model->signup();
            if ($user) {
                return $this->redirect('wholesale-login');
            }
        }

        $this->layout = '/opt-login';
        return $this->render('wholesale-signup', [
            'model' => $model
        ]);
    }

    /* Продолжение регистрации через соц сеть (когда нет почты или совпадает username) */
    public function actionContinueRegistration($source, $source_id, $username, $email = '')
    {
        $model = new SignupForm();

        if ($model->load(Yii::$app->request->post())) {
            $user = $model->signup();
            if ($user) {
                $transaction = User::getDb()->beginTransaction();

                $auth = new Auth([
                    'user_id' => $user->id,
                    'source' => $source,
                    'source_id' => $source_id,
                ]);
                if ($auth->save()) {
                    $transaction->commit();
                    Yii::$app->user->login($user);
                    return $this->goHome();
                }
            }
        } else {
            $password = Yii::$app->security->generateRandomString(6);
            $model->password = $password;
            $model->username = $username;
            $model->email = $email;
        }

        return $this->render('continueRegistration', [
            'model' => $model
        ]);

    }

    /* Продолжение регистрации через соц сеть (когда нет почты или совпадает username) */
    public function actionContinueRegistrationWholesale($source, $source_id, $username = '', $email = '')
    {
        $model = new WholesaleSignupForm();

        if ($model->load(Yii::$app->request->post())) {
            $model->username = $username;
            $user = $model->signup();
            if ($user) {
                $transaction = User::getDb()->beginTransaction();

                $auth = new Auth([
                    'user_id' => $user->id,
                    'source' => $source,
                    'source_id' => $source_id,
                ]);

                // если нет телефона, переправляем на форму продолжения регистрации
                $userPhone = UserPhone::find()->where(['user_id' => $user->getId()])->one();
                if (!$userPhone) {
                    $userPhone = new UserPhone();
                    $userPhone->user_id = $user->id;
                    $userPhone->phone = $model->userPhone;
                    $userPhone->save();
                }

                if ($auth->save()) {
                    $transaction->commit();
                    Yii::$app->user->login($user);

                    $redirectToCart = isset($_SESSION['fromCart']) ? $_SESSION['fromCart'] : null;

                    if ($redirectToCart == 'true') {
                        if ($model->load(Yii::$app->request->post())) {
                            return $this->redirect('/cart/order');
                        }
                    }

                    if ($model->load(Yii::$app->request->post())) {
                        return $this->redirect('/');
                    }
                }
            }
        } else {
            $password = Yii::$app->security->generateRandomString(8);
            $model->password = $password;
            $model->username = $email;
            $model->email = $email;
        }

        $this->layout = '/opt-login';

        return $this->render('continueRegistrationWholesale', [
            'model' => $model
        ]);

    }

    /**
     * @param $token
     * @return Response
     * @throws BadRequestHttpException
     */
    public function actionActivation($token)
    {
        $token = UserToken::find()
            ->byType(UserToken::TYPE_ACTIVATION)
            ->byToken($token)
            ->notExpired()
            ->one();

        if (!$token) {
            throw new BadRequestHttpException;
        }

        $user = $token->user;
        $user->updateAttributes([
            'status' => User::STATUS_ACTIVE
        ]);
        $token->delete();
        Yii::$app->getUser()->login($user);
        Yii::$app->getSession()->setFlash('alert', [
            'body' => Yii::t('frontend', 'Your account has been successfully activated.'),
            'options' => ['class' => 'alert-success']
        ]);

        return $this->goHome();
    }

    /**
     * @return string|Response
     */
    public function actionRequestPasswordReset()
    {
        $model = new PasswordResetRequestForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->getSession()->setFlash('alert', [
                    'body' => Yii::t('frontend', 'Check your email for further instructions.'),
                    'options' => ['class' => 'alert-success']
                ]);
                
                return $this->goHome();
            } else {
                Yii::$app->getSession()->setFlash('alert', [
                    'body' => Yii::t('frontend', 'Sorry, we are unable to reset password for email provided.'),
                    'options' => ['class' => 'alert-danger']
                ]);
            }
        }
        
        return $this->render('requestPasswordResetToken', [
            'model' => $model,
        ]);
    }

    /**
     * @param $token
     * @return string|Response
     * @throws BadRequestHttpException
     */
    public function actionResetPassword($token)
    {
        try {
            $model = new ResetPasswordForm($token);
        } catch (InvalidParamException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
            Yii::$app->getSession()->setFlash('alert', [
                'body' => Yii::t('frontend', 'New password was saved.'),
                'options' => ['class' => 'alert-success']
            ]);
            return $this->goHome();
        }

        return $this->render('resetPassword', [
            'model' => $model,
        ]);
    }

    public function onAuthSuccess($client)
    {
       if ((new AuthHandler($client))->handle() == false) {
           $attributes = $client->getUserAttributes();

           $email = ArrayHelper::getValue($attributes, 'email');
           $id = ArrayHelper::getValue($attributes, 'id');
           $source = $client->getId();
           $source_id = $id;

           switch ($client) {
               // Регистрация и авторизация через G+
               case $client instanceof Google:
                   $nickname = implode(' ',ArrayHelper::getValue($attributes, 'name'));
                   $email = ArrayHelper::getValue($attributes, 'emails')[0]['value'];
                   break;
               case $client instanceof Facebook:
                   $nickname = ArrayHelper::getValue($attributes, 'name');
                   break;
               case $client instanceof VKontakte:
                   $nickname = ArrayHelper::getValue($attributes, 'first_name') . ' ' .  ArrayHelper::getValue($attributes, 'last_name') ;
                   break;
               case $client instanceof Odnoklassniki:
                   $nickname = ArrayHelper::getValue($attributes, 'first_name') . ' ' .  ArrayHelper::getValue($attributes, 'last_name') ;
                   $source_id = ArrayHelper::getValue($attributes, 'uid');
                   break;
           }

           return $this->redirect(['/user/sign-in/continue-registration', 'source' => $source, 'source_id' => $source_id, 'username' => $nickname, 'email' => $email]);
       }
    }

    public function onAuthSuccessWholesale($client)
    {
        if ((new AuthHandler($client))->handleWholesale() == false) {
            $attributes = $client->getUserAttributes();

            $email = ArrayHelper::getValue($attributes, 'email');
            $id = ArrayHelper::getValue($attributes, 'id');
            $source = $client->getId();
            $source_id = $id;

            switch ($client) {
                // Регистрация и авторизация через G+
                case $client instanceof Google:
                    $nickname = implode(' ',ArrayHelper::getValue($attributes, 'name'));
                    $email = ArrayHelper::getValue($attributes, 'emails')[0]['value'];
                    break;
                case $client instanceof Facebook:
                    $nickname = ArrayHelper::getValue($attributes, 'name');
                    break;
                case $client instanceof VKontakte:
                    $nickname = ArrayHelper::getValue($attributes, 'first_name') . ' ' .  ArrayHelper::getValue($attributes, 'last_name') ;
                    break;
                case $client instanceof Odnoklassniki:
                    $nickname = ArrayHelper::getValue($attributes, 'first_name') . ' ' .  ArrayHelper::getValue($attributes, 'last_name') ;
                    $source_id = ArrayHelper::getValue($attributes, 'uid');
                    break;
            }

            return $this->redirect(['/user/sign-in/continue-registration-wholesale', 'source' => $source, 'source_id' => $source_id, 'username' => $nickname, 'email' => $email]);
        }

        return $this->redirect('/');
    }
}
