<?php

namespace courier\controllers;

use common\enums\CourierStatus;
use common\models\OrderProduct;
use common\models\OrderStatus;
use common\models\Product;
use common\models\Vendor;
use Yii;
use common\models\Neighbourhood;
use courier\models\search\NeighbourhoodSearch;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * NeighbourhoodController implements the CRUD actions for Neighbourhood model.
 */
class NeighbourhoodController extends Controller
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
     * Lists all Neighbourhood models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new NeighbourhoodSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        /*$orderProducts = \common\models\OrderProduct::find()
            ->joinWith(['product.vendor.neighbourhood', 'order'])
            ->andWhere([
                //'order_product.courier_status' => 5,
                //'order_product.product_id' => 'product.id',
                'order.order_status_id' => 3,
                'vendor.neighbourhood_id' => null])
            ->count();
        if ($orderProducts > 0) {
            $neighbourhoods['(без района)'] = (int)$orderProducts;
            //array_push($neighbourhoods, '(без района)' => $orderProducts);
        }*/

        $neighbourhoods = $dataProvider->getModels();
        foreach ($neighbourhoods as $neighbourhood) {
            $orderProductsCount = \common\models\OrderProduct::find()
                ->joinWith(['product.vendor.neighbourhood', 'order'])
                ->andWhere([
                    //'order_product.courier_status' => 5,
                    //'order_product.product_id' => 'product.id',
                    'order.order_status_id' => OrderStatus::COULD_BE_COLLECTED,
                    'vendor.neighbourhood_id' => $neighbourhood->id])
                ->andWhere(['or', ['courier_status' => CourierStatus::STAFFED], ['courier_status' => CourierStatus::IN_PROCESSING]])
                ->count();
            //$neighbourhoods[$neighbourhood->name] = (int)$orderProducts;
            $neighbourhood->orderProductsCount = $orderProductsCount;
        }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'neighbourhoods' => $neighbourhoods,
        ]);
    }

    /**
     * Lists all Neighbourhood models.
     * @return mixed
     */
    public function actionInbox()
    {
        $searchModel = new NeighbourhoodSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        /*$orderProducts = \common\models\OrderProduct::find()
            ->joinWith(['product.vendor.neighbourhood', 'order'])
            ->andWhere([
                //'order_product.courier_status' => 5,
                //'order_product.product_id' => 'product.id',
                'order.order_status_id' => 3,
                'vendor.neighbourhood_id' => null])
            ->count();
        if ($orderProducts > 0) {
            $neighbourhoods['(без района)'] = (int)$orderProducts;
            //array_push($neighbourhoods, '(без района)' => $orderProducts);
        }*/

        $neighbourhoods = $dataProvider->getModels();
        foreach ($neighbourhoods as $neighbourhood) {
            $orderProductsCount = \common\models\OrderProduct::find()
                ->joinWith(['product.vendor.neighbourhood', 'order'])
                ->andWhere([
                    //'order_product.product_id' => 'product.id',
                    'order.order_status_id' => OrderStatus::COULD_BE_COLLECTED,
                    '{{%order_product}}.courier_status' => CourierStatus::IN_PROCESSING,
                    'vendor.neighbourhood_id' => $neighbourhood->id])
                ->count();
            //$neighbourhoods[$neighbourhood->name] = (int)$orderProducts;
            $neighbourhood->orderProductsCount = $orderProductsCount;
        }

        return $this->render('inbox', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'neighbourhoods' => $neighbourhoods,
        ]);
    }

    /**
     * Displays a single Neighbourhood model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Neighbourhood model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Neighbourhood();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Updates an existing Neighbourhood model.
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
     * Deletes an existing Neighbourhood model.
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
     * Finds the Neighbourhood model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Neighbourhood the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Neighbourhood::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
