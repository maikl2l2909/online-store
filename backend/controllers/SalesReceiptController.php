<?php

namespace backend\controllers;

use common\models\Order;
use Yii;
use common\models\SalesReceipt;
use backend\models\search\SalesReceiptSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * SalesReceiptController implements the CRUD actions for SalesReceipt model.
 */
class SalesReceiptController extends Controller
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all SalesReceipt models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new SalesReceiptSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->sort = [
            'defaultOrder' => [
                'check_number' => SORT_DESC,]
        ];

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single SalesReceipt model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $order = Order::findOne($model->order_id);

        $orderProducts = $order->getOrderProducts()->select(['*, COUNT(*) AS countGroupProduct'])->groupBy('product_id')->all();

        static $totalPrice;
        static $totalCount;

        foreach ($orderProducts as $orderProduct) {
            $orderProduct->priceFinal = $orderProduct->getFinalPrice($orderProduct->order->currency_rate, $orderProduct->order->price_type);
            $orderProductFinalPrice = $orderProduct->priceFinal * $orderProduct->countGroupProduct;
            $totalPrice += $orderProductFinalPrice;
            $totalCount += $orderProduct->countGroupProduct;
        }

        $this->layout = "base";

        return $this->render('view', [
            'model' => $model,
            'order' => $order,
            'totalPrice' => $totalPrice,
            'totalCount' => $totalCount,
            'orderProducts' => $orderProducts,
        ]);
    }

    protected function findModel($id)
    {
        if (($model = SalesReceipt::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('backend', 'The requested page does not exist.'));
    }
}
