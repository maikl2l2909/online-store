<?php

namespace frontend\behaviors;

class WholesaleRedirectBehavior extends \yii\base\Behavior
{
    public
        $startUrl = 'lp',
        $loginUrl = 'user/sign-in/wholesale-login',
        $signupUrl = 'user/sign-in/wholesale-signup',
        $continueRegistrationWholesaleUrl = 'user/sign-in/continue-registration-wholesale'
    ;
    
    public function events()
    {
        return [
            \yii\base\Controller::EVENT_BEFORE_ACTION => 'beforeAction',
        ];
    }
    
    public function beforeAction()
    {
        if (\Yii::$app->user->isGuest && \Yii::$app->request->pathInfo === $this->startUrl) {
            return false;
        }

        if (\Yii::$app->user->isGuest && \Yii::$app->request->pathInfo === $this->signupUrl) {
            return false;
        }

        if (\Yii::$app->user->isGuest && \Yii::$app->request->pathInfo === $this->continueRegistrationWholesaleUrl) {
            return false;
        }
        
        if (\Yii::$app->user->isGuest && \Yii::$app->request->pathInfo !== $this->loginUrl) {
            \Yii::$app->getResponse()->redirect('/'.$this->loginUrl);
            return true;
        }
    }
}
