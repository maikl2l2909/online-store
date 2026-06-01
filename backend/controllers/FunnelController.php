<?php

namespace backend\controllers;

use common\models\Order;
use common\models\OrderStatus;
use backend\models\search\OrderSearch;
use Carbon\Carbon;
use common\models\User;
use Yii;
use yii\helpers\ArrayHelper;

class FunnelController extends \yii\web\Controller
{
    public function actionIndex()
    {
        $startDate = new Carbon(Yii::$app->request->get('startDate', '-29 days'));
        $endDate = new Carbon(Yii::$app->request->get('endDate', 'now'));

        $searchModel = new OrderSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $startDate, $endDate);
        $dataProvider->query->andWhere(['!=', 'order_status_id', OrderStatus::ARCHIVED]);

        $orderStatuses = OrderStatus::find()->andWhere(['!=', 'id', OrderStatus::ARCHIVED])->orderBy('order')->all();

        $dataProvider->pagination = false;
        $orders = $dataProvider->getModels();

        $orderStatusesIDsCount = array_count_values(array_column($orders, 'order_status_id'));

        $userManagerList = ArrayHelper::map(User::findByRole(User::ROLE_MANAGER), 'id', 'username');

        $userManagerList  += [ '-1' => 'Менеджер не назначен'];

        return $this->render('index', [
            'orderStatuses' => $orderStatuses,
            'orders' => $orders,
            'orderStatusesIDsCount' => $orderStatusesIDsCount,
            'userManagerList' => $userManagerList,
            'model' => $searchModel,
        ]);
    }

}
