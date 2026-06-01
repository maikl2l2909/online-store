<?php

namespace backend\controllers;

use backend\models\search\OrderSearch;
use backend\models\search\ShipmentReport;
use Carbon\Carbon;
use common\enums\Country;
use common\enums\PriceType;
use common\models\Order;
use common\models\OrderStatus;
use common\models\PrintCondition;
use common\models\Transporter;
use Yii;
use common\models\Shipment;
use backend\models\search\ShipmentSearch;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\data\ActiveDataProvider;
use yii\db\Expression;
use Geocoder\Query\GeocodeQuery;
use common\models\Payment;

/**
 * ShipmentController implements the CRUD actions for Shipment model.
 */
class ShipmentController extends Controller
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
     * Lists all Shipment models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ShipmentSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $transporters = ArrayHelper::map(Transporter::find()->all(), 'id', 'name');

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'transporters' => $transporters,
        ]);
    }

    /**
     * Displays a single Shipment model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $query = Order::find()->where(['shipment_id' => $id]);
        $order = new Order();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=> [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                ],
                'attributes' => [
                    'id',
                    'created_at',
                    'transport_company_id',
                ],
            ],
        ]);

        $dataProvider->pagination->setPageSize(0);

        return $this->render('view', [
            'newModelOrder' => $order,
            'model' => $this->findModel($id),
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Creates a new Shipment model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Shipment();
        
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $orders = Order::find()
                ->joinWith('delivery')
                ->where(['shipment_id' => null])
                ->andWhere([
                    'order_status_id' => OrderStatus::ORDER_IS_COLLECTED,
                    'transport_company_id' => $model->transportCompanyId,
                ])
                ->all()
            ;
            
            foreach ($orders as $order) {
                $order->updateAttributes(['shipment_id' => $model->id]);
                $printCondition = new PrintCondition();
                $printCondition->order_id = $order->id;
                $printCondition->shipment_id = $model->id;
                $printCondition->save();
            }
            
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Updates an existing Shipment model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        $transporters = ArrayHelper::map(Transporter::find()->all(), 'id', 'name');

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('update', [
                'model' => $model,
                'transporters' => $transporters,
            ]);
        }
    }

    /**
     * Deletes an existing Shipment model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $printConditions = PrintCondition::find()->where(['shipment_id' => $id])->all();
        
        foreach ($printConditions as $printCondition) {
            $printCondition->delete();
        }
        
        $this->findModel($id)->delete();
        
        return $this->redirect(['index']);
    }

    /**
     * Finds the Shipment model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Shipment the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Shipment::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    public function actionDeleteOrderFromShipment ($id, $shipmentID)
    {
        $order = Order::findOne($id);
        $order->updateAttributes(['shipment_id' => null]);

        $printCondition = PrintCondition::find()->where(['shipment_id' => $shipmentID, 'order_id' => $order->id])->one();
        $printCondition->delete();

        return $this->redirect(['view', 'id' => $shipmentID]);
    }

    public function actionAddOrderToShipment ($shipmentID)
    {
        $order = new Order();

        if (isset( Yii::$app->request->post()['Order']['id'])) {
            $order = Order::findOne(Yii::$app->request->post()['Order']['id']);
            $order->updateAttributes(['shipment_id' => $shipmentID]);

            $printCondition = new PrintCondition();
            $printCondition->order_id = $order->id;
            $printCondition->shipment_id = $shipmentID;
            $printCondition->save();

            return $this->redirect(['view', 'id' => $shipmentID]);
        }

        return $this->renderAjax('addOrderForm', [
            'id' => $shipmentID,
            'order' => $order,
        ]);
    }

    public function actionPrintShipment ($id)
    {
        $model = $this->findModel($id);

        $orders = $model->getOrders()
            ->joinWith('orderProducts')
            ->joinWith('printCondition')
            ->select(['order.*','orderCost' => new Expression("SUM(IF({{%order}}.price_type = " . PriceType::RETAIL . ", {{%order_product}}.price_retail_final, {{%order_product}}.price_wholesale_final))")])
            ->andWhere(['print_status' => false])
            ->groupBy('id')
            ->limit(8)
            ->all();

        $printConditions = PrintCondition::find()->where(['order_id' => ArrayHelper::map($orders,'id', 'id')])->all();

        foreach ($printConditions as $printCondition) {
            $printCondition->updateAttributes(['print_status' => true]);
        }

        return $this->renderPartial('printShipment', [
            'model' => $model,
            'orders' => $orders,
        ]);
    }

    public function actionPrintOrderProductList($shipment_id)
    {
        $model = $this->findModel($shipment_id);
        $orders = $model->getOrders()
            ->select('order.*, product.sku, brand.name')
            ->joinWith('orderProducts.product.brand')
            ->all();

        return $this->renderPartial('printOrderProductList', [
            'model' => $model,
            'orders' => $orders,
        ]);
    }

    public function actionPrintOrderList($shipment_id)
    {
        $model = $this->findModel($shipment_id);
        $orders = $model->getOrders()
            ->select([
                'order.*',
                'product.sku',
                'totalCost' => new Expression("SUM(IF({{%order}}.price_type = 1, {{%order_product}}.price_retail_final, {{%order_product}}.price_wholesale_final)) * {{%order}}.currency_rate + IFNULL({{%order}}.delivery_cost, 0)"),
                'productCount' => new Expression('COUNT({{%order_product}}.id)')
            ])
            ->joinWith('orderProducts.product.brand')
            ->groupBy('id')
            ->all();

        self::createShipmentReport($shipment_id);

        return $this->renderPartial('printOrderList', [
            'shipment' => $model,
            'orders' => $orders,
        ]);
    }

    public function createShipmentReport($shipment_id)
    {
        $httpClient = new \Http\Adapter\Guzzle6\Client();
        $provider = new \Geocoder\Provider\Yandex\Yandex($httpClient, null, env('YANDEX_HTTP_GEOCODER_KEY'));
        $geocoder = new \Geocoder\StatefulGeocoder($provider, 'ru');

        $shipment = $this->findModel($shipment_id);
        $orders = $shipment->getOrders()
            ->select([
                'order.*',
                'product.sku',
                'totalCost' => new Expression("SUM(IF({{%order}}.price_type = 1, {{%order_product}}.price_retail_final, {{%order_product}}.price_wholesale_final)) * {{%order}}.currency_rate + IFNULL({{%order}}.delivery_cost, 0)"),
                'productCount' => new Expression('COUNT({{%order_product}}.id)')
            ])
            ->joinWith('orderProducts.product.brand')
            ->groupBy('id')
            ->all();

        /**
         * @var $orders Order []
         */
        $totalCountOrderProducts = 0;
        foreach ($orders as $order) {
            $totalCountOrderProducts += $order->productCount;
            $data['orders'][$order->id] = [
                'productCount' => $order->productCount,
                'address' =>  (function () use ($geocoder, $order) {
                    $geocode = $geocoder->geocodeQuery(GeocodeQuery::create($order->address))->first();
                    return $geocode->getLocality() ? $geocode->getLocality() :
                        ($geocode->getSubLocality() ? $geocode->getSubLocality() :
                            ($geocode->getAdminLevels()->first()->getName() ? $geocode->getAdminLevels()->first()->getName() :
                                null));
                })(),
                'name' => $order->name,
                'evaluation' => $order->payment->type == Payment::TYPE_PREPAYMENT ? 'БЦ' : Yii::$app->formatter->asCommaSeparatedFloat($order->totalCost),
                'imposedPayment' => $order->payment->type == Payment::TYPE_PREPAYMENT ? 'БЦ' : Yii::$app->formatter->asCommaSeparatedFloat($order->totalCost),
            ];
        }
        $data['totalCountOrderProducts'] = $totalCountOrderProducts;

        $model = new ShipmentReport();
        $model->shipment_id = $shipment_id;
        $model->data = json_encode($data, JSON_UNESCAPED_UNICODE);
        return $model->save(false);
    }
}
