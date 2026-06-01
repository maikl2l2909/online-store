<?php

namespace shipper\controllers;

use common\models\OrderProduct;
use common\models\OrderStatus;
use Yii;
use yii\data\ActiveDataProvider;

class HistoryController extends \yii\web\Controller
{
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => $this->getOrderProductQuery(),
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ],
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    private function getOrderProductQuery()
    {
        $this->user = Yii::$app->user->identity;

        return OrderProduct::find()
            ->select([/* выбрать конкретные поля */])
            ->joinWith(['order', 'product'])
            ->where([
//                '{{%order}}.order_status_id' => OrderStatus::ADOPTED,
                '{{%product}}.vendor_id' => $this->user->vendor_id,
            ]);
    }
}
