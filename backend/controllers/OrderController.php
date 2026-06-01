<?php

namespace backend\controllers;

use backend\models\Barcode;
use backend\models\BarcodeBelpost;
use backend\models\search\OrderProductSearch;
use common\enums\OrderProductStatus;
use common\events\ElementType;
use common\events\EventModel;
use common\models\AppConfig;
use common\models\BarcodeBelpostConfig;
use common\models\Delivery;
use common\models\PostalSendingForm;
use common\models\SalesReceipt;
use Yii;
use common\models\Order;
use common\models\{ArchivedOrder, OrderStatus, OrderStatusChangeLog};
use backend\models\search\OrderSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use backend\models\search\ProductSimpleSearch;
use common\models\OrderProduct;
use common\models\Product;
use Carbon\Carbon;

/**
 * OrderController implements the CRUD actions for Order model.
 */
class OrderController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
        ];
    }
        
    /**
     * Lists all Order models.
     * @return mixed
     */
    public function actionIndex()
    {
        $startDate = new Carbon(Yii::$app->request->get('startDate', '2017-09-09'));
        $endDate = new Carbon(Yii::$app->request->get('endDate', 'now'));
        
        $pageSize = filter_input(INPUT_COOKIE, 'pageSize');

        $searchModel = new OrderSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $startDate, $endDate);

        $orderStatuses = OrderStatus::getOrderStatusColumnWithExtended();
        
        $dataProvider->pagination = ['pageSize' => $pageSize ?: 10];
        
        $totals = [
            'productCount' => $dataProvider->query->sum('productCount') ?? 0,
            'orderPrimeCost' => $dataProvider->query->sum('orderPrimeCost') ?? 0,
            'orderCost' => $dataProvider->query->sum('orderCost') ?? 0,
            'deliveryCost' => $dataProvider->query->sum('deliveryCost') ?? 0,
            'delivery_cost_ru' => $dataProvider->query->sum('delivery_cost_ru') ?? 0,
            'delivery_cost_by' => $dataProvider->query->sum('delivery_cost_by') ?? 0,
            'delivery_cost_us' => $dataProvider->query->sum('delivery_cost_us') ?? 0,
            'delivery_cost_total' => $dataProvider->query->sum('delivery_cost_total') ?? 0,
            'avgTurnoverDays' => ceil($dataProvider->query->average('turnoverDays') ?? 0),
            
            /** @var string */
            'totalCost' => (function () use ($dataProvider) {
                $totalCostInRub = (clone $dataProvider->query)->andWhere(['currency_code' => 'RUB'])->sum('totalCost');
                $totalCostInByn = (clone $dataProvider->query)->andWhere(['currency_code' => 'BYN'])->sum('totalCost');
                
                return sprintf('%s&nbsp;/&nbsp;%s',
                    $totalCostInRub ? \Yii::$app->formatter->asCurrency($totalCostInRub, 'RUB') : '–&nbsp;₽',
                    $totalCostInByn ? \Yii::$app->formatter->asCurrency($totalCostInByn, 'BYN') : '–&nbsp;BYN'
                );
            })(),
        ];
            
        $countOrders = Order::find()->count();

        if (\Yii::$app->mobileDetect->isMobile() && !\Yii::$app->mobileDetect->isTablet()) {
            return $this->render('index-mobile', [
                /*'searchModel' => $searchModel,*/
                'models' => $dataProvider->getModels(),
            ]);
        }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'orderStatuses' => $orderStatuses,
            'model' => $searchModel,
            'totals' => $totals,
            'countOrders' => $countOrders,
        ]);
    }

    /**
     * Displays a single Order model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        
        /** @var \common\events\EventModel[] */
        $orderEvents = EventModel::findAll([
            'element_id' => $model->id,
            'element_type' => ElementType::ORDER,
        ]) ?? [];
        
        $searchModel = new OrderProductSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['order_id' => $id]);
        $dataProvider->pagination->setPageSize(0);

        $dataProviderDeleteOrderProducts = $searchModel->search(Yii::$app->request->queryParams);
        $dataProviderDeleteOrderProducts
            ->query
            ->where(['status' => OrderProductStatus::DELETED])
            ->andWhere(['order_id' => $id])
        ;

        return $this->render('view', [
            'model' => $model,
            'dataProvider' => $dataProvider,
            'orderEvents' => $orderEvents,
            'dataProviderDeleteOrderProducts' => $dataProviderDeleteOrderProducts,
        ]);
    }
    
    /**
     * Добавляет новый товар в заказ
     * 
     * @param int $id
     * 
     * @return void
     */
    public function actionAdd($id)
    {
        $order = $this->findModel($id);
        
        if ($params = Yii::$app->request->post('GridDynamicModel')) {
            foreach ($params as $productId => $data) {
                
                // вытягиваем розничную и опотовую цену
                $productModel = Product::findOne($productId);
                $priceRetailFinal = $productModel->price_retail_final;
                $priceWholesaleFinal = $productModel->price_wholesale_final;
                $price = $productModel->price;
                $priceDiscount = $productModel->price_discount;
                $priceDiscountActive = $productModel->price_discount_active;
                
                for ($i = 0; $i < $data['quantity']; $i++) {
                    $orderProduct = new OrderProduct;
                    $orderProduct->order_id = $order->id;
                    $orderProduct->product_id = $productId;
                    $orderProduct->price_retail_final = $priceRetailFinal;
                    $orderProduct->price_wholesale_final = $priceWholesaleFinal;
                    $orderProduct->safe_price_retail_final = $priceRetailFinal;
                    $orderProduct->safe_price_wholesale_final = $priceWholesaleFinal;
                    $orderProduct->quantity = 1;
                    $orderProduct->size = $data['size'];
                    $orderProduct->price = $price;
                    $orderProduct->price_discount = $priceDiscount;
                    $orderProduct->price_discount_active = $priceDiscountActive;
                    $orderProduct->save();
                }
            }
            
            return $this->redirect(['view', 'id' => $order->id]);
        }
        
        if ($params = Yii::$app->request->get('SearchDynamicModel')) {
            $searchModel = new ProductSimpleSearch;
            $dataProvider = $searchModel->search($params);
        }
        
        return $this->render('add', [
            'order'        => $order,
            'dataProvider' => $dataProvider ?? null,
        ]);
    }
    
    /**
     * Creates a new Order model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Order();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Updates an existing Order model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Deletes an existing Order model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Order model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Order the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Order::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    /**
     * Lists Relevant Order models.
     * @return mixed
     */
    public function actionRelevant()
    {
        $startDate = new Carbon(Yii::$app->request->get('startDate', '-29 days'));
        $endDate = new Carbon(Yii::$app->request->get('endDate', 'now'));

        $searchModel = new OrderSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $startDate, $endDate);
        $dataProvider->query->relevant();
        $orderStatuses = OrderStatus::getOrderStatusColumn();
        
        $totals = [
            'productCount' => $dataProvider->query->sum('productCount') ?? 0,
            'orderPrimeCost' => $dataProvider->query->sum('orderPrimeCost') ?? 0,
            'orderCost' => $dataProvider->query->sum('orderCost') ?? 0,
        ];

        return $this->render('relevant', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'orderStatuses' => $orderStatuses,
            'model' => $searchModel,
            'totals' => $totals,
        ]);
    }

    public function actionArchive($id)
    {
        $this->findModel($id)->updateAttributes(['order_status_id' => 6]);

        return $this->redirect(['order/relevant']);
    }

    public function actionPrintCheck ($id)
    {
        $order = $this->findModel($id);

        $orderProducts = $order->getOrderProducts()->select(['*, COUNT(*) AS countGroupProduct'])->groupBy(['product_id','size'])->all();

        static $totalPrice;
        static $totalCount;

        foreach ($orderProducts as $orderProduct) {
            $orderProduct->priceFinal = $orderProduct->getFinalPrice($orderProduct->order->currency_rate, $orderProduct->order->price_type);
            $orderProductFinalPrice = $orderProduct->priceFinal * $orderProduct->countGroupProduct;
            $totalPrice += $orderProductFinalPrice;
            $totalCount += $orderProduct->countGroupProduct;
        }

        $this->layout = "base";

        $nextNumberCheck = Yii::$app->config->numberLastCheck + 1;

        // увеличиваем номер товарного чека на 1
        $appConfig = AppConfig::findOne(1);
        $appConfig->updateAttributes(['number_last_check' => $nextNumberCheck]);

        $salesReceipt = SalesReceipt::find()->where(['order_id' => $id])->one();
        if($salesReceipt) {
            $salesReceipt->updateAttributes(['check_number' => $nextNumberCheck]);
        } else {
            $salesReceipt = new SalesReceipt();
            $salesReceipt->order_id = $id;
            $salesReceipt->check_number = $nextNumberCheck;
            $salesReceipt->save();
        }

        return $this->renderPartial('printCheck', [
            'order' => $order,
            'totalPrice' => $totalPrice,
            'totalCount' => $totalCount,
            'orderProducts' => $orderProducts,
            'nextNumberCheck' => $nextNumberCheck,
        ]);
    }

    public function actionCreatePostalSendingForm($order_id)
    {
        $order = Order::findOne($order_id);

        $this->layout = "base";

        $orderProducts = $order->getOrderProducts()->select(['*, COUNT(*) AS countGroupProduct'])->groupBy('product_id')->all();

        static $totalPrice;

        foreach ($orderProducts as $orderProduct) {
            $orderProduct->priceFinal = $orderProduct->getFinalPrice($orderProduct->order->currency_rate, $orderProduct->order->price_type);
            $orderProductFinalPrice = $orderProduct->priceFinal * $orderProduct->countGroupProduct;
            $totalPrice += $orderProductFinalPrice;
        }
        
        $totalPrice += $order->delivery_cost ?? 0;
        
        $barcode = new Barcode(new BarcodeBelpost());
        $postalSendingForm = new PostalSendingForm();
        $postalSendingForm->order_id = $order->id;
        $postalSendingForm->barcode = $barcode->value;
        $postalSendingForm->save();

        $deliveryExpressStyle = $order->delivery_id == Delivery::BY_EXPRESS_DELIVERY ? "background:#000; color:#fff; -webkit-print-color-adjust: exact;" : '';
        $deliveryPostalStyle = $order->delivery_id == Delivery::BY_POSTAL_TRANSFER ? "background:#000; color:#fff; -webkit-print-color-adjust: exact;" : '';

        $barcodeBelpost = BarcodeBelpostConfig::getBarcode();
        ($barcodeBelpost->barcode_last - $barcodeBelpost->barcode_current) < 100 ? $belpostConfigToUpdate = true : $belpostConfigToUpdate = false;

        $order->updateAttributes(['track_code' => strtoupper($barcode->value)]);

        return $this->renderPartial('printPostalSendingForm', [
            'order' => $order,
            'barcode' => $barcode,
            'postalSendingForm' => $postalSendingForm,
            'totalPrice' => round($totalPrice, 2),
            'deliveryExpressStyle' => $deliveryExpressStyle,
            'deliveryPostalStyle' => $deliveryPostalStyle,
            'belpostConfigToUpdate' => $belpostConfigToUpdate,
            'barcodeBelpost' => $barcodeBelpost,
        ]);
    }

    public function actionSetResponsible ($id)
    {
        $model = $this->findModel($id);
        $model->setResponsible();
        $model->save();

        return $this->redirect(['view', 'id' => $id]);
    }

    public function actionArchiveOrder()
    {
        $post = Yii::$app->request->post();
        $archiveOrder = new ArchivedOrder();

        if($post && $archiveOrder->load($post)) {
            $order = Order::find()->where(['id' => $archiveOrder->order_id])->one();
            /*log*/
                \Yii::$app->commandBus->handle(new \common\events\OrderStatusChangedLogCommand([
                    'id' => $order->id,
                    'currentStatus' => OrderStatus::ARCHIVED,
                    'previousStatus' => $order->order_status_id,
                ]));
                OrderStatusChangeLog::logRaw($order->id, OrderStatus::ARCHIVED, $order->order_status_id);
            /*log*/
            $order->updateAttributes(['order_status_id' => OrderStatus::ARCHIVED]);
            $archiveOrder->save();
        }
    }
}
