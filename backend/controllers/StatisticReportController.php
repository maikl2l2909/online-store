<?php

namespace backend\controllers;

class StatisticReportController extends \yii\web\Controller
{
    public function actionAll()
    {
        $searchForm = (new \backend\models\form\StatisticReportForm)->fetch(\Yii::$app->request->queryParams);
        $dataProvider = (new \backend\models\search\StatisticReportSearch)->searchAll($searchForm);
        
        return $this->render('all', [
            'searchForm' => $searchForm,
            'dataProvider' => $dataProvider,
        ]);
    }
    
    public function actionSent()
    {
        $searchForm = (new \backend\models\form\StatisticReportForm)->fetch(\Yii::$app->request->queryParams);
        $dataProvider = (new \backend\models\search\StatisticReportSearch)->searchSent($searchForm);
        
        return $this->render('sent', [
            'searchForm' => $searchForm,
            'dataProvider' => $dataProvider,
        ]);
    }
}
