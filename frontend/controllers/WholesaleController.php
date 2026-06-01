<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 03.09.2018
 * Time: 16:19
 */

namespace frontend\controllers;

use yii\web\Controller;
use frontend\modules\user\models\WholesaleSignupForm;
use Yii;

class WholesaleController extends Controller
{
    public function actionIndex()
    {
        if (\Yii::$app->mobileDetect->isMobile() && !\Yii::$app->mobileDetect->isTablet()) {
            return $this->actionIndexMobile();
        }

        Yii::$app->layout = '_clear';

        $model = new WholesaleSignupForm();

        return $this->render('index', [
            'model' => $model,
        ]);
    }

    public function actionIndexMobile()
    {
        Yii::$app->layout = '_clear';

        $model = new WholesaleSignupForm();

        return $this->render('index-mobile', [
            'model' => $model,
        ]);
    }
}