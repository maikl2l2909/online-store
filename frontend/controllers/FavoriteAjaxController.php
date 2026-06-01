<?php

namespace frontend\controllers;

use Yii;

use yii\web\Controller;
use yii\web\Response;
use yii\filters\ContentNegotiator;
use yii\filters\VerbFilter;

use common\models\Favorite;

class FavoriteAjaxController extends Controller
{
    public function behaviors()
    {
        return [
            [
                'class' => ContentNegotiator::class,
                'only' => ['add-favorite', 'delete-favorite'],
                'formats' => [
                    'application/json' => Response::FORMAT_JSON,
                ],
            ],
            
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'add-favorite' => ['POST'],
                    'delete-favorite' => ['POST'],
                ],
            ],
        ];
    }
    
    public function actionAddFavorite()
    {
        $data = Yii::$app->request->post();
        
        $model = Favorite::findOne($data) ?? new Favorite;
        
        if (
            $model->load($data, '')
            && $model->save()
        ) {
            return true;
        }
        
        return false;
    }
    
    public function actionDeleteFavorite()
    {
        $data = Yii::$app->request->post();
        
        $model = Favorite::findOne($data);
        
        if (null === $model) {
            return false;
        }
        
        return $model->delete();
    }
}
