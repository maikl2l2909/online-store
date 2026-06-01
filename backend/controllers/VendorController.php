<?php

namespace backend\controllers;

use backend\models\search\OrderProductSearch;
use common\enums\OrderProductStatus;
use common\models\ProductSize;
use Yii;
use common\models\Vendor;
use backend\models\search\VendorSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use common\components\AttributeDynamicModel;
use common\models\Product;
use backend\models\search\ProductSearch;
use common\models\Brand;
use common\models\Attribute;
use common\models\Category;

/**
 * VendorController implements the CRUD actions for Vendor model.
 */
class VendorController extends Controller
{
    public $uploadBehaviorStatus = false;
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
     * Lists all Vendor models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new VendorSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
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
        $this->uploadBehaviorStatus = true;

        $model = $this->findModel($id);
        $modelProduct = new Product;
        $searchModel = new ProductSearch;
        $orderProductSearchModel = new OrderProductSearch();
        $productSize = new ProductSize();
        $post = Yii::$app->request->post();

        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['vendor_id' => $id])->orderBy(['id' => SORT_DESC]);

        $orderProductDataProvider = $orderProductSearchModel->search(Yii::$app->request->queryParams);
        $orderProductDataProvider->query
            ->joinWith(['product'])
            ->with('product.productPhotos', 'product.brand', 'product.category.productType', 'order')
            ->where(['product.vendor_id' => $id])
            ->andWhere(['in', '{{%order_product}}.status', [
                OrderProductStatus::ACTIVE,
                OrderProductStatus::CANCELED,
                OrderProductStatus::DELETED
            ]])
            ->orderBy(['order_id' => SORT_DESC])
            ->groupBy('id')
        ;

        if ($modelProduct->load($post)) {
            $modelProduct->name = $modelProduct->getNameValue();
            
            if ($modelProduct->save()) {
                
                // Сохраняем атрибуты
                $dynamicModelData = AttributeDynamicModel::getInputData();
                AttributeDynamicModel::saveAttributeValues($modelProduct->id, $dynamicModelData);
            }

            if ($productSize->load($post)) {
                foreach ($productSize->size_id as $size) {
                    $productSize = new ProductSize();
                    $productSize->size_id = $size;
                    $productSize->product_id = $modelProduct->id;
                    $productSize->save();
                }
            }

            return $this->redirect(['view', 'id' => $model->id]);
        }
        
        // Если задан параметр ?category_id= в $_GET, то загружаем все добавленные
        // атрибуты к форме товара и по умолчанию выбираем категорию.
        if ($categoryId = Yii::$app->request->get('category_id')) {
            $modelProduct->category_id = $categoryId;
            $categoryRelation = Category::findOne($categoryId);
            $attributes = $categoryRelation->productType->attributeRelation;

            $sizes = $categoryRelation->productType->getSizeRelation()->select(['value', 'id'])->indexBy('id')->column();
        }
        
        return $this->render('view', [
            'model' => $model,
            'dataProvider' => $dataProvider,
            'orderProductDataProvider' => $orderProductDataProvider,
            'orderProductSearchModel' => $orderProductSearchModel,
            'modelProduct' => $modelProduct,
            'vendor' => Vendor::find()->all(),
            'brand' => Brand::find()->all(),
            'attributes' => $attributes ?? [],
            'category' => Category::find()->all(),
            'attributeDynamicModel' => AttributeDynamicModel::instance(),
            'sizes'    => $sizes ?? [],
            'productSize' => $productSize,
        ]);
    }

    /**
     * Creates a new Vendor model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Vendor();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Updates an existing Vendor model.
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
     * Deletes an existing Vendor model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->updateAttributes(['status' => STATUS_DELETED]);

        return $this->redirect(['index']);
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
}
