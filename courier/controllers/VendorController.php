<?php

namespace courier\controllers;

use common\enums\CourierStatus;
use common\models\OrderProduct;
use common\models\OrderStatus;
use courier\models\search\OrderProductSearch;
use Yii;
use common\models\Vendor;
use courier\models\search\VendorSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * VendorController implements the CRUD actions for Vendor model.
 */
class VendorController extends Controller
{

    /** @inheritdoc */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Lists all Vendor models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new VendorSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->pagination->pageSize = false;

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Lists all Vendor models.
     * @return mixed
     */
    public function actionInbox()
    {
        $searchModel = new VendorSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['{{%order_product}}.courier_status' => CourierStatus::IN_PROCESSING]);
        $dataProvider->pagination->pageSize = false;

        return $this->render('inbox', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Vendor model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $orderProductSearchModel = new OrderProductSearch();
        $orderProductDataProvider = $orderProductSearchModel->search(Yii::$app->request->queryParams);
        $orderProductDataProvider->query
            ->joinWith(['product.vendor', 'order'])
            ->andWhere([
                'vendor.id' => $id,
                'order.order_status_id' => OrderStatus::COULD_BE_COLLECTED,
            ]);

        return $this->render('view', [
            'model' => $this->findModel($id),
            'orderProductDataProvider' => $orderProductDataProvider,
            'orderProductSearchModel' => $orderProductSearchModel,
        ]);
    }

    /**
     * Displays a single Vendor model.
     * @param integer $id
     * @return mixed
     */
    public function actionInboxView($id)
    {
        $orderProductSearchModel = new OrderProductSearch();
        $orderProductDataProvider = $orderProductSearchModel->search(Yii::$app->request->queryParams);
        $orderProductDataProvider->query
            ->joinWith(['product.vendor', 'order'])
            ->andWhere([
                'vendor.id' => $id,
                'order.order_status_id' => OrderStatus::COULD_BE_COLLECTED,
                '{{%order_product}}.courier_status' => CourierStatus::IN_PROCESSING
            ]);

        return $this->render('view', [
            'model' => $this->findModel($id),
            'orderProductDataProvider' => $orderProductDataProvider,
            'orderProductSearchModel' => $orderProductSearchModel,
        ]);
    }

    /**
     * Displays a single OrderProduct model.
     * @param integer $id
     * @return mixed
     */
    public function actionOrderProductView($id)
    {
        //$searchModel = new OrderProductSearch();
        //$dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('order-product-view', [
            'model' => $this->findOrderProductModel($id),
            //'dataProvider' => $dataProvider,
            //'searchModel' => $searchModel,
        ]);
    }

    /**
     * Finds the Vendor model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Vendor the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Vendor::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    /**
     * Finds the OrderProduct model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return OrderProduct the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findOrderProductModel($id)
    {
        if (($model = OrderProduct::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
