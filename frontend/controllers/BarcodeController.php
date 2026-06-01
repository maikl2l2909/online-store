<?php

namespace frontend\controllers;

class BarcodeController extends \yii\web\Controller
{
    /**
     * @todo Вынести \common\components\trackers\RussianPostTracking в контейнер зависимостей и внедрять через конструктор
     */
    public function actionIndex($barcode)
    {
        $barcodeExists = (new \yii\db\Query)
            ->from('{{%order}}')
            ->where(['track_code' => $barcode])
            ->exists()
        ;
        
        if (!$barcodeExists) {
            throw new \yii\web\NotFoundHttpException("Трек-номер {$barcode} не найден.");
        }
        
        try {
            $russianPostTracking = new \common\components\trackers\RussianPostTracking(env('RUSSIAN_POST_TRACKING_LOGIN'), env('RUSSIAN_POST_TRACKING_PASSWORD'));
            $operationHistory = $russianPostTracking->getOperationHistory($barcode);
        } catch (\SoapFault $e) {
            throw new \yii\web\NotFoundHttpException("Трек-номер {$barcode} не найден.");
        }
        
        return $this->render('history', [
            'barcode' => $barcode,
            'operationHistory' => $operationHistory,
        ]);
    }
}
