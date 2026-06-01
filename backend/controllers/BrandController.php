<?php

namespace backend\controllers;

use backend\models\form\UploadXlsForm;
use common\models\Size;
use common\models\Sku;
use console\controllers\ManufacturerCatalogController;
use phpDocumentor\Reflection\Types\Nullable;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use yii\web\UploadedFile;
use Yii;
use common\models\Brand;
use backend\models\search\BrandSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\FileHelper;
use common\models\FileStorageItem;

/**
 * BrandController implements the CRUD actions for Brand model.
 */
class BrandController extends Controller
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
     * Lists all Brand models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new BrandSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Brand model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $modelXlsForm = new UploadXlsForm();
        $downloadStats = [];

        if (Yii::$app->request->isPost) {
            $modelXlsForm->xlsFile = UploadedFile::getInstance($modelXlsForm, 'xlsFile');
            if ($modelXlsForm->upload()) {
                // file is uploaded successfully
                error_reporting(E_ALL);
                $data = \moonland\phpexcel\Excel::import(\Yii::getAlias('@storage/xls/') . 'manufacturer_xls_catalog.xls', ['asArray' => true]); // $config is an optional

                $allSizes = Size::getAll();
                $dataFromExcel = [];
                $dataFromExcelError = [];

                try {
                    foreach ($data as $key => $value) {
                        $a = array_map('trim', array_keys($value));
                        $value = array_combine($a, $value);
                        $value = array_map('trim', $value);

                        $sizeId = array_search($value['Размер'], $allSizes);

                        if (preg_match('/[A-Za-zА-яа-я]/', $value['Расцветка']) && ($sizeId == null || preg_match('/^\d+$/', $sizeId))) {
                                $dataFromExcel[$value['Штрихкод']] = [ // шрихкод временно помещаем под значение ключа, что бы по остальным полям проверить на уникальность
                                    $sizeId ? $sizeId : null,
                                    $value['Расцветка'],
                                    $value['Артикул'],
                                    $value['Кол-во'],
                                    $id // brand_id
                                ];
                        } else {
                            $dataFromExcelError[] = [
                                $sizeId ? $sizeId : null,
                                $value['Расцветка'],
                                $value['Артикул'],
                                $value['Штрихкод'],
                                $value['Кол-во'],
                                $id // brand_id
                            ];
                        }
                    }
                } catch (\Exception $exception) {
                    Yii::$app->session->setFlash('success', "При загрузке каталога возникли ошибки. Проверьте правильность написания названий полей, которые должны быть в excel документе.");
                    return $this->render('view', [
                        'downloadSuccessful' => $downloadSuccessful ?? null,
                        'model' => $model,
                        'modelXlsForm' => $modelXlsForm,
                        'downloadStats' => $downloadStats,
                    ]);
                }

                $dataFromExcelUnique = [];
                $countDataFromExcel = count($dataFromExcel);

                $dataFromExcel = array_unique($dataFromExcel, SORT_REGULAR); // избавляемся от дублей моделей
                foreach ($dataFromExcel as $key => $dataFromExcelModel) { // возвращаем обратно штрихкод в массив
                    $dataFromExcelUnique [] = [
                        $dataFromExcelModel[0],
                        $dataFromExcelModel[1],
                        $dataFromExcelModel[2],
                        $key,
                        $dataFromExcelModel[3],
                        $dataFromExcelModel[4],
                    ];
                }

                $vendorCodesFromExcelError = implode(',', ArrayHelper::getColumn($dataFromExcelError, '2'));

                Sku::updateAll([
                    'quantity_manufacturer' => 0,
                ], ['brand_id' => $id]);

                $countSkuOld = Sku::find()->count();

                $command = Yii::$app->db
                    ->createCommand()
                    ->batchInsert('sku', ['size_id', 'manufacturer_color', 'vendor_code', 'barcode', 'quantity_manufacturer', 'brand_id'], $dataFromExcelUnique);
                $sql = $command->getRawSql();
                $sql .= ' ON DUPLICATE KEY UPDATE quantity_manufacturer = VALUES(quantity_manufacturer)';
                $command->setRawSql($sql);
                $command->execute();

                $countSkuNew = Sku::find()->count();

                Yii::$app->db
                    ->createCommand(new Expression("
                        UPDATE sku
                        LEFT JOIN `brand` ON `brand`.`id` = {$id}
                        LEFT JOIN `product` ON `brand`.`id` = `product`.`brand_id`
                                            AND `product`.`manufacturer_color` = `sku`.`manufacturer_color`
                                            AND `product`.`sku` = `sku`.`vendor_code`
                        SET sku.product_id = product.id
                    "))
                    ->execute();

                $downloadStats = [
                    'countExcelModel' => count($data),
                    'countSku' => $countSkuNew - $countSkuOld,
                    'countErrorExcelModel' => count($dataFromExcelError),
                    'countSuccessExcelModel' => count($dataFromExcelUnique),
                    'duplicateExcelModel' => $countDataFromExcel - count($dataFromExcelUnique),
                ];
                $downloadSuccessful = true;

                ManufacturerCatalogController::updateProductAvailability($id);
            } else {
                $downloadSuccessful = false;
            }
        }

        return $this->render('view', [
            'downloadSuccessful' => $downloadSuccessful ?? null,
            'dataFromExcelError' => $dataFromExcelError ?? null,
            'vendorCodesFromExcelError' => $vendorCodesFromExcelError ?? null,
            'model' => $model,
            'modelXlsForm' => $modelXlsForm,
            'downloadStats' => $downloadStats,
        ]);
    }

    /**
     * Creates a new Brand model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Brand();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $this->savePhoto($model);
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Updates an existing Brand model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $this->savePhoto($model);
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Deletes an existing Brand model.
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
     * Finds the Brand model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Brand the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Brand::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    //Сохраняем картинки категорий
    public function savePhoto($model) {
        //Путь для новой папки
        $newPathDir = Yii::getAlias('@storage/web/source'). '/brand/' . $model->id;
        //Фото есть в БД
        //var_dump($model);die;
        if(isset($model->photo['path']) && !empty($model->photo['path'])) {
            //Если нет папки создаем
            if (!file_exists($newPathDir)) {
                FileHelper::createDirectory($newPathDir);
            }
            $oldPathPhoto = Yii::getAlias('@storage/web/source') . '/' . $model->photo['path'];
            if (file_exists($oldPathPhoto)) {

                $photoPath = explode("/", $model->photo['path']);
                //Копируем фотографии из временной папки 1 в папку с id ресторана
                if (($photoPath['0'] == '1')) {
                    $copyStatus = rename($oldPathPhoto, $newPathDir . '/' . $photoPath['1']);

                    //Изменяем запись в БД об изображениии
                    if($copyStatus) {
                        $oldPath = $model->photo['path'];
                        $brand = Brand::find()->where(['id' => $model->id])->one();
                        //var_dump($brand);die;
                        $brand->photo_base_url = $model->photo['base_url'];
                        $brand->photo_path = 'brand/' . $model->id . '/' . $photoPath['1'];
                        $brand->save(false);

                        $fileStorageItem = FileStorageItem::find()->where(['path' => $oldPath])->one();
                        $fileStorageItem->path = 'brand/' . $model->id . '/' . $photoPath['1'];
                        $fileStorageItem->save(false);
                    }
                }
            }
        } else {
            //Если в БД нет фото, удаляем пустую папку (id квартиры)
            if (file_exists($newPathDir)) {
                FileHelper::removeDirectory($newPathDir);
            }
        }
    }
}
