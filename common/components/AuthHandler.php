<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 05.03.2018
 * Time: 12:28
 */

namespace common\components;

use common\models\Auth;
use common\models\User;
use common\models\UserPhone;
use kotchuprik\authclient\Odnoklassniki;
use Yii;
use yii\authclient\ClientInterface;
use yii\helpers\ArrayHelper;
use yii\authclient\clients\Facebook;
use yii\authclient\clients\Google;
use yii\authclient\clients\VKontakte;

/**
 * AuthHandler handles successful authentication via Yii auth component
 */
class AuthHandler
{
    /**
     * @var ClientInterface
     */
    private $client;

    public function __construct(ClientInterface $client)
    {
        $this->client = $client;
    }

    public function handle()
    {
        $attributes = $this->client->getUserAttributes();
        $email = ArrayHelper::getValue($attributes, 'email');
        $id = ArrayHelper::getValue($attributes, 'id');

        switch ($this->client) {
            // Регистрация и авторизация через G+
            case $this->client instanceof Google:
                $nickname = implode(' ',ArrayHelper::getValue($attributes, 'name'));
                $email = ArrayHelper::getValue($attributes, 'emails')[0]['value'];
                break;
            case $this->client instanceof Facebook:
                $nickname = ArrayHelper::getValue($attributes, 'name');
                break;
            case $this->client instanceof VKontakte:
                $nickname = ArrayHelper::getValue($attributes, 'first_name') . ' ' .  ArrayHelper::getValue($attributes, 'last_name') ;
                break;
            case $this->client instanceof Odnoklassniki:
                $nickname = ArrayHelper::getValue($attributes, 'first_name') . ' ' .  ArrayHelper::getValue($attributes, 'last_name') ;
                $id = ArrayHelper::getValue($attributes, 'uid');
                break;
        }

        /* @var Auth $auth */
        $auth = Auth::find()->where([
            'source' => $this->client->getId(),
            'source_id' => $id,
        ])->one();


        if (Yii::$app->user->isGuest) {
            if ($auth) { // login
                /* @var User $user */
                $user = $auth->user;
                $this->updateUserInfo($user);
                Yii::$app->user->login($user);
                return true;
            } else { // signup
                if ($email !== null && User::find()->where(['email' => $email])->exists()) {
                    $user = User::find()->where(['email' => $email])->one();
                    $auth = new Auth([
                        'user_id' => $user->id,
                        'source' => $this->client->getId(),
                        'source_id' => (string)$id,
                    ]);
                    $auth->save();
                    Yii::$app->user->login($user);
                    return true;
                } elseif ($nickname !== null && User::find()->where(['username' => $nickname])->exists()) {
                    return false;
                } else {
                    if (!$email) {
                        return false;
                    }

                    $password = Yii::$app->security->generateRandomString(6);
                    $user = new User([
                        'username' => $nickname,
                        'email' => $email,
                        'password' => $password,
                        'status' => User::STATUS_ACTIVE,
                    ]);
                    $user->generateAuthKey();
                    $user->generatePasswordResetToken();

                    $transaction = User::getDb()->beginTransaction();

                    if ($user->save()) {
                        $auth = new Auth([
                            'user_id' => $user->id,
                            'source' => $this->client->getId(),
                            'source_id' => (string)$id,
                        ]);
                        if ($auth->save()) {
                            $transaction->commit();
                            $user->afterSignup();
                            Yii::$app->user->login($user);
                            return true;
                        } else {
                            Yii::$app->getSession()->setFlash('error', [
                                Yii::t('app', 'Unable to save {client} account: {errors}', [
                                    'client' => $this->client->getTitle(),
                                    'errors' => json_encode($auth->getErrors()),
                                ]),
                            ]);
                        }
                    } else {
                        Yii::$app->getSession()->setFlash('error', [
                            Yii::t('app', 'Unable to save user: {errors}', [
                                'client' => $this->client->getTitle(),
                                'errors' => json_encode($user->getErrors()),
                            ]),
                        ]);
                    }
                }
            }
        }
    }

    public function handleWholesale()
    {
        $attributes = $this->client->getUserAttributes();
        $email = ArrayHelper::getValue($attributes, 'email');
        $id = ArrayHelper::getValue($attributes, 'id');

        switch ($this->client) {
            // Регистрация и авторизация через G+
            case $this->client instanceof Google:
                $nickname = implode(' ',ArrayHelper::getValue($attributes, 'name'));
                $email = ArrayHelper::getValue($attributes, 'emails')[0]['value'];
                break;
            case $this->client instanceof Facebook:
                $nickname = ArrayHelper::getValue($attributes, 'name');
                break;
            case $this->client instanceof VKontakte:
                $nickname = ArrayHelper::getValue($attributes, 'first_name') . ' ' .  ArrayHelper::getValue($attributes, 'last_name') ;
                break;
            case $this->client instanceof Odnoklassniki:
                $nickname = ArrayHelper::getValue($attributes, 'first_name') . ' ' .  ArrayHelper::getValue($attributes, 'last_name') ;
                $id = ArrayHelper::getValue($attributes, 'uid');
                break;
        }

        /* @var Auth $auth */
        $auth = Auth::find()->where([
            'source' => $this->client->getId(),
            'source_id' => $id,
        ])->one();


        if (Yii::$app->user->isGuest) {
            if ($auth) { // login
                /* @var User $user */
                $user = $auth->user;
                $this->updateUserInfo($user);

                // если нет телефона, переправляем на форму продолжения регистрации
                $userPhone = UserPhone::find()->where(['user_id' => $user->getId()])->one();
                if (!$userPhone) { return false; }

                $authManager = Yii::$app->authManager;
                if (!isset($authManager->getAssignments($user->id)['wholesaler'])) {
                    $authManager->assign($authManager->getRole('wholesaler'), $user->getId());
                }

                Yii::$app->user->login($user);
                return true;
            } else { // signup
                if ($email !== null && User::find()->where(['email' => $email])->exists()) {
                    $user = User::find()->where(['email' => $email])->one();

                    $authManager = Yii::$app->authManager;
                    if (!isset($authManager->getAssignments($user->id)['wholesaler'])) {
                        $authManager->assign($authManager->getRole('wholesaler'), $user->getId());
                    }

                    $auth = new Auth([
                        'user_id' => $user->id,
                        'source' => $this->client->getId(),
                        'source_id' => (string)$id,
                    ]);
                    $auth->save();
                    Yii::$app->user->login($user);
                    return true;
                } else {
                    return false;
                }
            }
        }
    }

    /**
     * @param User $user
     */
    private function updateUserInfo(User $user)
    {
        $attributes = $this->client->getUserAttributes();
    }
}