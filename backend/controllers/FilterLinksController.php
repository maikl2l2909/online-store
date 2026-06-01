<?php

namespace backend\controllers;

use backend\models\form\FilterLinksForm;
use common\models\Brand;
use common\models\Category;
use common\models\FilterGroup;
use Yii;
use common\models\FilterLinks;
use backend\models\search\FilterLinksSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * FilterLinksController implements the CRUD actions for FilterLinks model.
 */
class FilterLinksController extends Controller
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
     * Lists all FilterLinks models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new FilterLinksSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single FilterLinks model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new FilterLinks model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $post = Yii::$app->request->post();

        $model = new FilterLinks();
        $queryParamsForm = new FilterLinksForm();
        $category = Category::find()->select(['category.name AS parentName', 'cat2.*'])->rightJoin('category AS cat2', 'category.id = cat2.parent_id')->all();
        $brands = Brand::find()->orderBy('name')->all();

        if ($model->load($post) && $queryParamsForm->load($post) && $queryParamsForm->validate()) {
            $model->query_params = http_build_query($queryParamsForm->attributes);
            $model->save();

            return $this->redirect(['index']);
        }

        $filterGroups = FilterGroup::find()->where(['status' => STATUS_ACTIVE])->all();

        return $this->render('create', [
            'model' => $model,
            'queryParamsForm' => $queryParamsForm,
            'category' => $category,
            'brands' => $brands,
            'filterGroups' => $filterGroups,
        ]);
    }

    /**
     * Updates an existing FilterLinks model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $post = Yii::$app->request->post();

        $model = $this->findModel($id);
        $queryParamsForm = new FilterLinksForm();

        parse_str($model->query_params,$query_params);
        $queryParamsForm->load(['FilterLinksForm' => $query_params]);

        $category = Category::find()->select(['category.name AS parentName', 'cat2.*'])->rightJoin('category AS cat2', 'category.id = cat2.parent_id')->all();
        $brands = Brand::find()->orderBy('name')->all();

        if ($model->load($post) && $queryParamsForm->load($post) && $queryParamsForm->validate()) {
            $model->query_params = http_build_query($queryParamsForm->attributes);
            $model->save();

            return $this->redirect(['index']);
        }

        $filterGroups = FilterGroup::find()->where(['status' => STATUS_ACTIVE])->all();

        return $this->render('update', [
            'model' => $model,
            'filterGroups' => $filterGroups,
            'queryParamsForm' => $queryParamsForm,
            'category' => $category,
            'brands' => $brands,
        ]);
    }

    /**
     * Deletes an existing FilterLinks model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the FilterLinks model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return FilterLinks the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = FilterLinks::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
