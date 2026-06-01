<?php

namespace opt\controllers;

use opt\modules\user\models\SignupForm;
use Yii;

/**
 * Site controller
 */
class SiteController extends \yii\web\Controller
{
    /**
     * @inheritdoc
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ]
        ];
    }

    public function actionIndex()
    {
        Yii::$app->layout = 'base';

        $model = new SignupForm();

        return $this->render('index', [
                'model' => $model,
        ]);
    }
}
