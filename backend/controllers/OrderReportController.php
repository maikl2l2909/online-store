<?php

namespace backend\controllers;

use backend\exceptions\BackwardsPeriodException;
use backend\models\search\DeliverySearch;
use backend\models\search\OrderReportByDeliverySearch;
use backend\models\search\OrderReportConversionToSentSearch;
use backend\models\search\OrderReportSourceSearch;
use backend\models\search\OrderSearch;
use backend\models\search\ProductsSentSearch;
use common\events\EventModel;
use Yii;
use \DateTime;
use yii\data\ActiveDataProvider;
use yii\db\Expression;
use yii\filters\ContentNegotiator;
use yii\web\Controller;
use common\models\{Delivery, Order, OrderReport, OrderStatus, OrderStatusChangeLog, TransportCompany};
use backend\models\search\OrderProductReportSearch;
use yii\web\Response;

class OrderReportController extends Controller
{
    public function behaviors()
    {
        return [
            [
                'class'   => ContentNegotiator::class,
                'only'    => [
                    'update-order-status-change-log-date-ajax'
                ],
                'formats' => ['application/json' => Response::FORMAT_JSON],
            ],
        ];
    }

    public function actionDays($orderStatus = OrderStatus::ACTUAL)
    {
        $getStatuses = Yii::$app->request->get('OrderReport')['orderStatus'];

        $orderReport = new OrderReport($getStatuses);
        $daysReport = $orderReport->getDaysReport();
        $orderStatuses = OrderStatus::getOrderStatusColumnWithExtended();

        if ($getStatuses) {
            $orderReport->orderStatus = $getStatuses;
        } else {
            $orderReport->orderStatus = OrderStatus::ACTUAL;
        }

        return $this->render('days', [
            'daysReport' => array_reverse($daysReport),
            'orderStatuses' => $orderStatuses,
            'currentOrderStatus' => $orderStatus,
            'model' => $orderReport
        ]);
    }
    
    public function actionWeeks($orderStatus = OrderStatus::ACTUAL)
    {
        $getStatuses = Yii::$app->request->get('OrderReport')['orderStatus'];

        $orderReport = new OrderReport($getStatuses);
        $weeksReport = $orderReport->getWeeksReport();
        $orderStatuses = OrderStatus::getOrderStatusColumnWithExtended();

        if ($getStatuses) {
            $orderReport->orderStatus = $getStatuses;
        } else {
            $orderReport->orderStatus = OrderStatus::ACTUAL;
        }
        
        return $this->render('weeks', [
            'weeksReport' => array_reverse($weeksReport),
            'orderStatuses' => $orderStatuses,
            'currentOrderStatus' => $orderStatus,
            'model' => $orderReport
        ]);
    }
    
    public function actionBook()
    {
        $searchModel = new OrderProductReportSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('book', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionByDelivery()
    {
        $startDate = Yii::$app->request->get('startDate') ?? (new DateTime('yesterday'))->modify('-28 days')->format('Y-m-d');
        $endDate =  Yii::$app->request->get('endDate') ?? (new DateTime('today'))->format('Y-m-d');

        $searchModel = new OrderReportByDeliverySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $startDate ?? null, $endDate ?? null);
        $deliveryMethods = \yii\helpers\ArrayHelper::map(\common\models\Delivery::find()->all(),'id', 'name');

        $totals = [
            'orderCount' => $dataProvider->query->sum('orderCount') ?? 0,
            'orderCost' => $dataProvider->query->sum('orderCost') ?? 0,
            ];

        return $this->render('by-delivery', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel,
            'deliveryMethods' => $deliveryMethods,
            'totals' => $totals,
            'startDate' => $startDate,
            'endDate' => $endDate
        ]);
    }

    public function actionConversionToSent()
    {
        $startDate = Yii::$app->request->get('startDate') ?? (new DateTime('yesterday'))->modify('-28 days')->format('Y-m-d');
        $endDate =  Yii::$app->request->get('endDate') ?? (new DateTime('today'))->format('Y-m-d');

        $searchModel = new OrderReportConversionToSentSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $startDate ?? null, $endDate ?? null);

        $totals = [
            'madeOrders' => $dataProvider->query->sum('madeOrders') ?? 0,
            'notSentOrders' => $dataProvider->query->sum('notSentOrders') ?? 0,
            'archiveOrders' => $dataProvider->query->sum('archiveOrders') ?? 0,
            'sentOrders' => $dataProvider->query->sum('sentOrders') ?? 0,
        ];

        $totals['CV1'] = ($totals['sentOrders'] + $totals['archiveOrders']) ? $totals['sentOrders'] / ($totals['sentOrders'] + $totals['archiveOrders']) : 0;

        $startDate = (new DateTime('yesterday'))->modify('-28 days')->format('Y-m-d');
        $endDate = (new DateTime('today'))->format('Y-m-d');

        return $this->render('conversion-to-sent', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel,
            'totals' => $totals,
            'startDate' => $startDate,
            'endDate' => $endDate
        ]);
    }

    public function actionOrderSources()
    {
        $startDate = Yii::$app->request->get('startDate') ?? (new DateTime('yesterday'))->modify('-28 days')->format('Y-m-d');
        $endDate =  Yii::$app->request->get('endDate') ?? (new DateTime('today'))->format('Y-m-d');

        if ($startDate > $endDate) {
            throw new BackwardsPeriodException();
        }

        $searchModel = new OrderReportSourceSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $startDate ?? null, $endDate ?? null);

        $totals = [
            'orderCount' => $dataProvider->query->sum('orderCount') ?? 0,
            'orderCost' => $dataProvider->query->sum('orderCost') ?? 0,
        ];

        if ($totals['orderCount'] != 0) {
            $totals['averageCheck'] = $totals['orderCost'] / $totals['orderCount'];
        } else {
            $totals['averageCheck'] = null ;
        }

        $startDate = (new DateTime('yesterday'))->modify('-28 days')->format('Y-m-d');
        $endDate = (new DateTime('today'))->format('Y-m-d');

        return $this->render('order-sources', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel,
            'totals' => $totals,
            'startDate' => $startDate,
            'endDate' => $endDate
        ]);
    }

    public function actionShort()
    {
        $startDate = Yii::$app->request->get('startDate') ?? (new DateTime('yesterday'))->modify('-28 days')->format('Y-m-d');
        $endDate =  Yii::$app->request->get('endDate') ?? (new DateTime('today'))->format('Y-m-d');

        //$searchModel = new OrderSearch();
        $query = Order::find()
            ->select([
                'order.*',
                'deliveredToTheClientDate' => new Expression("(
                    SELECT `order_status_change_log`.`changed_at`
                    FROM `order_status_change_log`
                    WHERE `order_status_change_log`.`order_id` = `order`.`id` 
                        AND `order_status_change_log`.`current_order_status_id` = " . OrderStatus::DELIVERED_TO_THE_CLIENT . "
                    ORDER BY `order_status_change_log`.`changed_at` DESC
                    LIMIT 1
    	        )"),
                'receivedByTheClientDate' => new Expression("(
                    SELECT `order_status_change_log`.`changed_at`
                    FROM `order_status_change_log`
                    WHERE `order_status_change_log`.`order_id` = `order`.`id` 
                        AND `order_status_change_log`.`current_order_status_id` = " . OrderStatus::RECEIVED_BY_THE_CLIENT . "
                    ORDER BY `order_status_change_log`.`changed_at` DESC
                    LIMIT 1
    	        )"),
            ])
            ->joinWith('transportCompany')
            ->where([
                'between',
                'order.created_at',
                (new DateTime($startDate))->format('U'),
                (new DateTime($endDate))->setTime(23,59,59)->format('U'),
            ]);
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
            ],
            'sort' => [
                'defaultOrder' => [
                    'created_at' => SORT_DESC,
                    //'title' => SORT_ASC,
                ]
            ],
        ]);

        $createdAtCount = $query = Order::find()
            ->where([
                'between',
                'order.created_at',
                (new DateTime($startDate))->format('U'),
                (new DateTime($endDate))->setTime(23,59,59)->format('U'),
            ])
            ->count();
        $sentAtCount = $query = Order::find()
            ->where([
                'between',
                'order.created_at',
                (new DateTime($startDate))->format('U'),
                (new DateTime($endDate))->setTime(23,59,59)->format('U'),
            ])
            ->andWhere(['not', ['sent_at' => null]])
            ->count();
        $moneyAvailableCount = $query = Order::find()
            ->where([
                'between',
                'order.created_at',
                (new DateTime($startDate))->format('U'),
                (new DateTime($endDate))->setTime(23,59,59)->format('U'),
            ])
            ->andWhere(['not', ['money_available' => null]])
            ->count();

        $totals = [
            '1 Создано' => $createdAtCount,
            '2 CV в отправленные' => $createdAtCount > 0 ? Yii::$app->formatter->asPercent($sentAtCount / $createdAtCount) : '-',
            '3 Отправлено' => $sentAtCount,
            '4 Оплачено' => null /*$query = Order::find()
                ->where([
                    'between',
                    'order.created_at',
                    (new DateTime($startDate))->format('U'),
                    (new DateTime($endDate))->setTime(23,59,59)->format('U'),
                ])
                ->andWhere(['not', ['payment_date' => null]])
                ->count()*/,
            '5 CV в деньги получены' => $sentAtCount > 0 ? Yii::$app->formatter->asPercent($moneyAvailableCount / $sentAtCount) : '-',
            '5 Деньги получены' => $moneyAvailableCount,
        ];

        return $this->render('short', [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'dataProvider' => $dataProvider,
            //'searchModel' => $searchModel,
            'totals' => $totals
        ]);
    }

    public function actionUpdateOrderStatusChangeLogDateAjax()
    {
        $id = Yii::$app->request->post('id');
        $value = Yii::$app->request->post('value');
        $orderStatusId = Yii::$app->request->post('orderStatusId');

        try {
            $orderStatusChangeLog = OrderStatusChangeLog::find()
                ->where(['order_id' => $id])
                ->andWhere(['current_order_status_id' => $orderStatusId])
                ->one()
            ;
            $orderEventModel = EventModel::find()
                ->where(['element_id' => $id])
                ->andWhere([
                    'OR',
                    ['=', new Expression('JSON_EXTRACT(details_json, "$.currentStatus")'), $orderStatusId],
                    ['=', new Expression('JSON_EXTRACT(details_json, "$.currentStatus")'), "$orderStatusId"]
                ])
                ->one()
                ;


            $orderStatusChangeLog->updateAttributes([
                'changed_at' => (new DateTime($value))->format('U'),
            ]);

            $orderEventModel->updateAttributes([
                'created_at' => (new DateTime($value))->format('U'),
            ]);

            return [200, 'OK'];
        } catch (\Exception $exception) {
            return [400, 'Возникла ошибка, дата не обновлена.'];
        }
    }

    public function actionSentProducts()
    {
        $searchModel = new ProductsSentSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $totals = [
            'countSentProductsSale' => $dataProvider->query->sum('countSentProductsSale') ?? 0,
            'sumPriceFinalSale' => $dataProvider->query->sum('sumPriceFinalSale') ?? 0,
            'sumManufacturerPriceSale' => $dataProvider->query->sum('sumManufacturerPriceSale') ?? 0,
            'countSentProductsNotSale' => $dataProvider->query->sum('countSentProductsNotSale') ?? 0,
            'sumPriceFinalNotSale' => $dataProvider->query->sum('sumPriceFinalNotSale') ?? 0,
            'sumManufacturerPriceNotSale' => $dataProvider->query->sum('sumManufacturerPriceNotSale') ?? 0,
        ];

        return $this->render('sent-products', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel,
            'totals' => $totals,
        ]);
    }
}
