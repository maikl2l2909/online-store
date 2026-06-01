<?php

namespace backend\controllers;

class OrderBarcodeTrackingController extends \yii\web\Controller
{
    public function behaviors()
    {
        return [
            [
                'class' => \yii\filters\ContentNegotiator::class,
                'only' => ['update'],
                'formats' => [
                    'application/json' => \yii\web\Response::FORMAT_JSON,
                ],
            ],
            [
                'class' => \yii\filters\VerbFilter::class,
                'actions' => [
                    'update' => ['post'],
                ],
            ],
        ];
    }
    
    public function actionIndex()
    {
        $searchModel = new \backend\models\search\OrderBarcodeTrackingSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    
    /**
     * @todo Разнести куски кода по своим классам и методам; провести декомпозицию
     */
    public function actionUpdate()
    {
        $attributeId = \Yii::$app->request->post('attributeId');
        $attributeName = \Yii::$app->request->post('attributeName');
        $attributeValue = \Yii::$app->request->post('attributeValue');
        
        /** @var mixed Преобразуем значение из чекбокса в булев тип или оставляем оригинальное значение */
        $attributeValue = ($attributeValue === 'true') ? true : (($attributeValue === 'false') ? false : $attributeValue);
        
        $orderBarcodeTracking = \backend\models\OrderBarcodeTracking::findOne($attributeId);
        $orderBarcodeTracking->{$attributeName} = $attributeValue;
        
        if ($attributeName === 'track_code') {
            $orderBarcodeTracking->track_code_edit_at = time();
        }
        
        // работаем с трек-номерами Почты РФ (14 цифр)
        if ($attributeName === 'track_code' && preg_match('/^\d{14}$/', $attributeValue)) {
            $barcodeExists = (new \yii\db\Query)
                ->from('{{%order}}')
                ->where(['track_code' => $attributeValue])
                ->exists()
            ;
            
            if ($barcodeExists) {
                return [
                    'status_code' => 400,
                    'reason_phrase' => "Трек-номер {$attributeValue} введён ранее.",
                ];
            }
            
//            try {
//                $incorrectBarcodeError = [
//                    'status_code' => 400,
//                    'reason_phrase' => "Трек-номер {$attributeValue} некорректный. Его нельзя отследить на Почта РФ.",
//                ];
//                
//                $russianPostTracking = new \common\components\trackers\RussianPostTracking(env('RUSSIAN_POST_TRACKING_LOGIN'), env('RUSSIAN_POST_TRACKING_PASSWORD'));
//                $operationHistory = $russianPostTracking->getOperationHistory($attributeValue);
//                if (empty($operationHistory['OperationHistoryData'])) {
//                    return $incorrectBarcodeError;
//                }
//            } catch (\SoapFault $e) {
//                return $incorrectBarcodeError;
//            }
            
            if (!$orderBarcodeTracking->email) {
                $orderBarcodeTracking->send_track_code_by_sms = true;
            } else {
                try {
                    \Yii::$app->mailer->compose()
                        ->setTo($orderBarcodeTracking->email)
                        ->setSubject('Отслеживание посылки интернет-магазина «Модная Мода»')
                        ->setTextBody("Добрый день! Трек-номер Вашего заказа №{$orderBarcodeTracking->id} — {$attributeValue}. "
                            . "Вы можете отслеживать свою посылку на нашей странице: https://modnayamoda.by/barcode/{$attributeValue}")
                        ->send()
                    ;
                } catch (\Swift_TransportException $e) {
                    $orderBarcodeTracking->send_track_code_by_sms = true;
                    
                    if ($orderBarcodeTracking->save()) {
                        return [
                            'status_code' => 200,
                            'reason_phrase' => 'OK',
                        ];
                    }
                }
            }
        }
        
        if ($orderBarcodeTracking->save()) {
            return [
                'status_code' => 200,
                'reason_phrase' => 'OK',
            ];
        }
        
        throw new \yii\web\BadRequestHttpException;
    }
}
