<?php

namespace backend\controllers;

use common\models\Brand;
use common\models\Product;
use common\models\Size;
use Yii;
use common\models\Sku;
use backend\models\search\SkuSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * SkuController implements the CRUD actions for Sku model.
 */
class SkuController extends Controller
{
    /**
     * {@inheritdoc}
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
     * Lists all Sku models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new SkuSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $brandsId = Sku::find()->select('brand_id')->indexBy('brand_id')->column();
        $brands = Brand::find()->where(['id' => $brandsId])->all();

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'brands' => $brands,
        ]);
    }

    /**
     * Displays a single Sku model.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($vendor_code, $manufacturer_color, $size_id, $brand_id)
    {
        // модель получается по 4 полям, состовляющим Multiple primary key
        $model = $this->findModel($vendor_code, $manufacturer_color, $size_id, $brand_id);

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * Creates a new Sku model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Sku();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view',
                'vendor_code' => $model->vendor_code,
                'manufacturer_color' => $model->manufacturer_color,
                'size_id' => $model->size_id,
                'brand_id' => $model->brand_id
            ]);
        }

        $brands = Brand::find()->all();
        $sizes = Size::find()->all();
        return $this->render('create', [
            'model' => $model,
            'brands' => $brands,
            'sizes' => $sizes,
        ]);
    }

    /**
     * Updates an existing Sku model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($vendor_code, $manufacturer_color, $size_id, $brand_id)
    {
        // модель получается по 4 полям, состовляющим Multiple primary key
        $model = $this->findModel($vendor_code, $manufacturer_color, $size_id, $brand_id);

        $brands = Brand::find()->all();
        $sizes = Size::find()->all();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view',
                'vendor_code' => $model->vendor_code,
                'manufacturer_color' => $model->manufacturer_color,
                'size_id' => $model->size_id,
                'brand_id' => $model->brand_id
            ]);
        }

        return $this->render('update', [
            'model' => $model,
            'brands' => $brands,
            'sizes' => $sizes,
        ]);
    }

    /**
     * Deletes an existing Sku model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param string $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($vendor_code, $manufacturer_color, $size_id, $brand_id)
    {
        // модель получается по 4 полям, состовляющим Multiple primary key
        $model = $this->findModel($vendor_code, $manufacturer_color, $size_id, $brand_id);
        $model->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Sku model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return Sku the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($vendor_code, $manufacturer_color, $size_id, $brand_id)
    {
        // модель получается по 4 полям, состовляющим Multiple primary key
        $model = Sku::find()
            ->where([
                'vendor_code' => $vendor_code,
                'manufacturer_color' => $manufacturer_color,
                'size_id' => $size_id,
                'brand_id' => $brand_id
            ])->one();

        if ($model !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
