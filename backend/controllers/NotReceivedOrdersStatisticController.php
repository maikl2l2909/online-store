<?php

namespace backend\controllers;

class NotReceivedOrdersStatisticController extends \yii\web\Controller
{
    public function actionIndex()
    {
        $query = \backend\models\NotReceivedOrdersStatistic::find()
            ->andWhere(['<=', 'date', (new \DateTime)->modify('-14 days')->format('Y-m-d')])
        ;
        
        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 100,
            ],
            'sort' => [
                'defaultOrder' => [
                    'date' => SORT_DESC,
                ],
            ],
        ]);
        
        \backend\models\NotReceivedOrdersStatistic::insertNextRows();
        \backend\models\NotReceivedOrdersStatistic::updateCurrentDate();
        
        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }
}
