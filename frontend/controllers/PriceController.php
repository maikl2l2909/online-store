<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Cookie;
use common\enums\PriceType;

class PriceController extends Controller
{
    public function actionIndex($priceType)
    {
        $redirectUrl = Yii::$app->request->referrer ?? Yii::$app->request->hostInfo;
        
        Yii::$app->response->cookies->add(new Cookie([
            'name' => 'priceType',
            'value' => ($priceType === 'retail') ? PriceType::RETAIL : PriceType::WHOLESALE,
            'expire' => time() + 60 * 60 * 24 * 31, // на месяц
        ]));
        
        $this->redirect($redirectUrl);
    }
}
