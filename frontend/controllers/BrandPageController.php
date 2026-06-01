<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 30.08.2018
 * Time: 11:48
 */

namespace frontend\controllers;

use frontend\models\search\BrandPageSearch;
use yii\web\Controller;
use Yii;

class BrandPageController extends Controller
{
    public $layout;

    public function actionIndex()
    {
        if (\Yii::$app->mobileDetect->isMobile() && !\Yii::$app->mobileDetect->isTablet()) {
            return $this->actionIndexMobile();
        }

        $searchModel = new BrandPageSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->pagination = false;
        $brands = $dataProvider->getModels();

        return $this->render('index', [
            'brands' => $brands,
        ]);
    }

    public function actionIndexMobile()
    {
        //$this->layout = 'base-mobile';

        $searchModel = new BrandPageSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->pagination = false;
        $brands = $dataProvider->getModels();

        return $this->render('index-mobile', [
            'brands' => $brands,
        ]);
    }

}