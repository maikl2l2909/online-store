<?php

namespace backend\controllers;

use backend\models\search\ReviewSearch;
use backend\models\search\SkuSearch;
use common\models\Brand;
use common\models\Category;
use common\models\ProductPhoto;
use common\models\ProductSize;
use common\models\Size;
use common\models\Sku;
use common\models\Vendor;
use common\models\Video;
use Yii;
use common\models\Product;
use backend\models\search\ProductSearch;
use common\models\FileStorageItem;
use yii\db\Exception;
use yii\helpers\ArrayHelper;
use yii\helpers\Json;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\FileHelper;
use common\components\AttributeDynamicModel;
use yii\web\UploadedFile;
use common\components\ProductCsvParser;
use backend\models\ProductUploadForm;
use common\models\Attribute;
use common\helpers\SortColor;
use common\models\AttributeValue;

/**
 * ProductController implements the CRUD actions for Product model.
 */
class ProductController extends Controller
{
    public $behaviorOffStatus = false;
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
     * Lists all Product models.
     * @return mixed
     */
    public function actionIndex()
    {
        // см. product модель, afterFind (способ для отключения behaviours при выгрузке модели по связи), удаляет лишние запросы от behaviour
        $this->behaviorOffStatus = true;

        $searchModel = new ProductSearch();
        $productColors = \common\models\Color::find()->all();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        if (isset(Yii::$app->request->queryParams['category_status']) && Yii::$app->request->queryParams['category_status'] == 'newProducts') {
            $dataProvider->query->joinWith('productSizes')->andWhere(['OR', ['category_id' => Category::WITHOUT_CATEGORY], ['product_photo.id' => null]])->andWhere(['not', ['product_size.id' => null]]);
        }
        $dataProvider->query->addSelect('product.*, `cat2`.`parentName` AS `parentCategoryName`,`cat2`.name AS `categoryName`');
        $dataProvider->query->rightJoin('(SELECT `category`.`name` AS `parentName`, `subCat`.* FROM `category` RIGHT JOIN `category` `subCat` ON category.id = subCat.parent_id) `cat2`', 'product.category_id = cat2.id', []);
        $category = Category::find()->select(['category.name AS parentName', 'cat2.*'])->rightJoin('category AS cat2', 'category.id = cat2.parent_id')->all();
        $categoriesArray =  Category::find()->asArray()->indexBy('id')->all();
        $activatedSizes = Size::find()->select(['value', 'id'])->distinct('value')->orderBy('value')->indexBy('id')->column();
        \yii\helpers\Url::remember();
        
        return $this->render('index', [
            'categoriesArray' => $categoriesArray,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'category' => $category,
            'productColors' => $productColors,
            'activatedSizes' => $activatedSizes,
        ]);
    }

    /**
     * Displays a single Product model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $productModel = $this->findModel($id);
        $searchModel = new ReviewSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['product_id' => $id]);
        $dataProvider->sort->defaultOrder = ['created_at' => SORT_DESC];

        $searchModelSku = new SkuSearch();
        $dataProviderSku = $searchModelSku->search(Yii::$app->request->queryParams);
        $dataProviderSku->query->andWhere(['product_id' => $id]);

        $newSkuModelTemplate = new Sku();
        $newSkuModelTemplate->product_id = $productModel->id;
        $newSkuModelTemplate->brand_id = $productModel->brand_id;
        $newSkuModelTemplate->manufacturer_color = $productModel->manufacturer_color;
        $newSkuModelTemplate->vendor_code = $productModel->sku;
        $newSkuModelTemplate->manufacturer_price = $productModel->price;

        if ($newSkuModelTemplate->load(Yii::$app->request->post())) {
            try {
                if ($newSkuModelTemplate->save()) {
                    Yii::$app->session->setFlash('success', [
                        'body' => 'Sku успешно сохранен.'
                    ]);
                    return $this->redirect(['view', 'id' => $newSkuModelTemplate->product_id, '#' => 'product-view-sku']);
                }
            } catch (Exception $exception) {
                if ($exception->getCode() == 23000) { // SQLSTATE: 23000 Can't write; duplicate key in table
                    Yii::$app->session->setFlash('error', [
                        'body' => 'Не удалось сохранить sku, причина: дублирующие значения. Связка значений : брэнд, артикул, цвет производителя, размер — составляют уникальное значение.'
                    ]);
                }
                return $this->redirect(['view', 'id' => $newSkuModelTemplate->product_id, '#' => 'product-view-sku']);
            }
        }

        $sizes = Size::find()->all();
        $categoriesArray = Category::find()->asArray()->indexBy('id')->all();

        return $this->render('view', [
            'categoriesArray' => $categoriesArray,
            'model' => $productModel,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'searchModelSku' => $searchModelSku,
            'dataProviderSku' => $dataProviderSku,
            'newSkuModelTemplate' => $newSkuModelTemplate,
            'sizes' => $sizes,
        ]);
    }

    /**
     * Creates a new Product model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $product = new Product();
        $productSize = new ProductSize();
        $productColors = \common\models\Color::find()->all();
        $modelVideo = new Video();
        $post = Yii::$app->request->post();

        if ($product->load($post)) {
            $product->name = $product->getNameValue();
            
            if ($product->save()) {
                // Сохраняем атрибуты
                $dynamicModelData = AttributeDynamicModel::getInputData();
                AttributeDynamicModel::saveAttributeValues($product->id, $dynamicModelData);
            }

            // Сохраняем видео
            if($modelVideo->load(Yii::$app->request->post())) {
                if($modelVideo->link != '') {
                    $modelVideoNew = new Video();
                    $modelVideoNew->product_id = $product->id;
                    $modelVideoNew->link = $modelVideo->link;
                    $modelVideoNew->save();
                }
            }


            if (!empty($product->category->productType->productTypeSizes)) {
                if ($productSize->load($post)) {
                    foreach ($productSize->size_id as $size) {
                        $productSize = new ProductSize();
                        $productSize->size_id = $size;
                        $productSize->product_id = $product->id;
                        $productSize->save();
                    }
                }
            }

            self::savePhoto($product);
            return $this->redirect(\yii\helpers\Url::previous() ?? ['view', 'id' => $product->id]);
        } else {
            $category = Category::find()->select(['category.name AS parentName', 'cat2.*'])->rightJoin('category AS cat2', 'category.id = cat2.parent_id')->all();
            $brand    = Brand::find()->all();
            $vendor   = Vendor::find()->all();
            
            // Если задан параметр ?category_id= в $_GET, то загружаем все добавленные
            // атрибуты к форме товара и по умолчанию выбираем категорию.
            if ($categoryId = Yii::$app->request->get('category_id')) {
                $product->category_id = $categoryId;
                $categoryRelation = Category::findOne($categoryId);
                $attributes = $categoryRelation->productType->attributeRelation;

                $sizes = $categoryRelation->productType->getSizeRelation()->select(['value', 'id'])->indexBy('id')->column();
            }

            // функция возвращает 2 массива (отсортированых цветов по хекс, и по названию)
            $sortedColors = SortColor::sortingColors([], $productColors);
            $hexSortedList = $sortedColors[0];
            $colorNameSortedList = $sortedColors[1];

            return $this->render('create', [
                'product'  => $product,
                'category' => $category,
                'brand'    => $brand,
                'vendor'   => $vendor,
                'sizes'    => $sizes ?? [],
                'productSize'    => $productSize,
                'modelVideo' => $modelVideo,

                'colorNameSortedList' => $colorNameSortedList,
                'hexSortedList' => $hexSortedList,

                // Динамические атрибуты
                'attributeDynamicModel' => AttributeDynamicModel::instance(),
                'attributes' => $attributes ?? [],
            ]);
        }
    }
    
    /**
     * Updates an existing Product model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $product = $this->findModel($id);
        $productSizeModel = ProductSize::find()->where(['product_id' => $product->id])->all();
        $productColors = \common\models\Color::find()->all();

        $modelVideo = Video::find()->where(['product_id' => $id])->one();

        if(!$modelVideo) {
            $modelVideo = new Video();
        }

        $post = Yii::$app->request->post();

        $productSize = new ProductSize();
        $sizeList = [];
        foreach ($productSizeModel as $productSizes) {
            $sizeList[] = (int)$productSizes->size->id;
        }
        $sizes = $product->category->productType->getSizeRelation()->select(['value', 'id'])->indexBy('id')->column();

        if ($product->load($post)) {
            $product->name = $product->getNameValue();
            
            if ($product->save()) {
                
                // Обновляем атрибуты
                $dynamicModelData = AttributeDynamicModel::getInputData();
                AttributeDynamicModel::updateAttributeValues($product->id, $dynamicModelData);
            }

            if(Yii::$app->request->post()['Video']['link']) {
                $modelVideoNew = Video::findOne(['product_id' => $id]);

                if ($modelVideoNew == null) {
                    $newVideo = new Video();
                    $newVideo->product_id = $id;
                    $newVideo->link = Yii::$app->request->post()['Video']['link'];
                    $newVideo->save();
                } else {
                    $modelVideoNew->updateAttributes([
                        'link' => Yii::$app->request->post()['Video']['link'],
                    ]);
                }
            } else {
                $modelVideoNew = Video::findOne(['product_id' => $id]);
                if($modelVideoNew != null) {
                    $modelVideoNew->delete();
                }
            }

            if ($productSize->load($post)) {
                // Удаляем старые размеры
                foreach (ProductSize::find()->where(['product_id' => $product->id])->all() ?? [] as $productSizeItem) {
                    $productSizeItem->delete();
                }

                // Добавляем новые размеры
                if (!empty($productSize->size_id)) {
                    foreach ($productSize->size_id as $size) {
                        $productSizeNew = new ProductSize();
                        $productSizeNew->size_id = $size;
                        $productSizeNew->product_id = $product->id;
                        $productSizeNew->save();
                    }
                }
            }

            self::savePhoto($product);
            return $this->redirect(\yii\helpers\Url::previous() ?? ['view', 'id' => $product->id]);
        } else {
            $category = Category::find()->select(['category.name AS parentName', 'cat2.*'])->rightJoin('category AS cat2', 'category.id = cat2.parent_id')->all();
            $brand    = Brand::find()->all();
            $vendor   = Vendor::find()->all();
            
            if ($categoryId = Yii::$app->request->get('category_id')) {
                $product->category_id = $categoryId;
                $categoryRelation = Category::findOne($categoryId);
                $attributes = $categoryRelation->productType->attributeRelation;

                $sizes = $categoryRelation->productType->getSizeRelation()->select(['value', 'id'])->indexBy('id')->column();
            }
            
            // функция возвращает 2 массива (отсортированых цветов по хекс, и по названию)
            $sortedColors = SortColor::sortingColors([], $productColors);
            $hexSortedList = $sortedColors[0];
            $colorNameSortedList = $sortedColors[1];
            
            asort($colorNameSortedList);
            
            return $this->render('update', [
                'product'  => $product,
                'category' => $category,
                'brand'    => $brand,
                'vendor'   => $vendor,
                'sizes'    => $sizes ?? [],
                'sizeList' => $sizeList,
                'productSize'    => $productSize,
                'colorNameSortedList' => $colorNameSortedList,
                'hexSortedList' => $hexSortedList,
                'modelVideo' => $modelVideo,

                // Динамические атрибуты
                'attributeDynamicModel' => AttributeDynamicModel::instanceWithValues($product),
                'attributes' => $attributes ?? $product->category->productType->attributeRelation,
            ]);
        }
    }

    /**
     * Deletes an existing Product model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->updateAttributes(['status' => STATUS_DELETED]);

        return $this->redirect(\yii\helpers\Url::previous() ?? ['index']);
    }
    
    public function actionSafeDelete($id)
    {
        return $this->actionDelete($id);
    }

    /**
     * Finds the Product model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Product the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Product::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    //Сохраняем картинки продуктов
    public static function savePhoto($model) {
        //Путь для новой папки
        $newPathDir = Yii::getAlias('@storageWebSource') . '/product/' . $model->id;
        $photos = ProductPhoto::find()->where(['product_id' => $model->id])->all();
        //Фото есть в БД
        if(count($photos) > 0) {
            //Если нет папки создаем
            if (!file_exists($newPathDir)) {
                FileHelper::createDirectory($newPathDir);
            }
            foreach ($photos as $photo) {
                $oldPathPhoto = Yii::getAlias('@storageWebSource') . '/' . $photo['attributes']['path'];
                if (file_exists($oldPathPhoto)) {
                    $photoPath = explode("/", $photo['attributes']['path']);
                    //var_dump($photoPath);die;
                    //Копируем фотографии из временной папки 1 в папку с id квартиры
                    if ($photoPath['0'] == '1') {
                        $copyStatus = rename($oldPathPhoto, $newPathDir . '/' . $photoPath['1']);
                        //Изменяем записи в БД об изображениии
                        if($copyStatus) {
                            $oldPath = $photo->path;
                            $photo->path = 'product/' . $model->id . '/' . $photoPath['1'];
                            $imageParams = getimagesize($photo->base_url . '/' . $photo->path);
                             $photo->image_width = $imageParams[0];
                             $photo->image_height = $imageParams[1];

                            $photo->save();
                            $fileStorageItem = FileStorageItem::find()->where(['path' => $oldPath])->one();
                            $fileStorageItem->path = 'product/' . $model->id . '/' . $photoPath['1'];
                            $fileStorageItem->save();
                        }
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

    /*public function actionUpload()
    {
        $productUploadForm = new ProductUploadForm;
        $productUploadFormData = Yii::$app->request->post();

        if ($productUploadForm->load($productUploadFormData)) {
            $vendorId = $productUploadForm->vendorId;
            $csvDelimiter = $productUploadForm->csvDelimiter;
            $csvFile = UploadedFile::getInstanceByName('ProductUploadForm[csvFile]');

            if ($csvFile->error !== UPLOAD_ERR_OK) {
                throw new \ErrorException(
                    sprintf('При загрузка файла "%s" произошла ошибка.', (string) $csvFile)
                );
            }

            if ($csvFile->getExtension() !== 'csv') {
                throw new \ErrorException('Вы должны выбрать CSV-файл.');
            }

            $productCsvParser = new ProductCsvParser($csvFile->tempName, $csvDelimiter);

            $createdSince = time();

            Product::saveAllFromCsv($productCsvParser, $vendorId);

            return $this->redirect(['index', 'ProductSearch[createdSince]' => $createdSince]);
        }

        $vendorList = Vendor::getAll();

        return $this->render('upload', [
            'productUploadForm' => $productUploadForm,
            'vendorList' => $vendorList,
        ]);
    }*/
    
    public function actionCopy($id)
    {
        $product = $this->findModel($id);
        
        $newProduct = clone $product;
        
        $newProduct->isNewRecord = true;
        $newProduct->id          = NULL;
        $newProduct->photos      = NULL;
        $newProduct->slug        = null;
        $newProduct->impressions = 0;
        $newProduct->transitions = 0;
        $newProduct->ctr         = 0;
        $newProduct->conversion  = 0;
        $newProduct->orders_count = 0;
        $newProduct->save();

        $newProduct->updateAttributes(['slug' => null]);

        $this->copyPhoto($product->id, $newProduct->id);
        
        $productCategoryIds = \common\models\ProductCategory::find()
            ->select('category_id')
            ->where(['product_id' => $product->id])
            ->column()
        ;
        
        foreach ($productCategoryIds as $productCategoryId) {
            $productCategory = new \common\models\ProductCategory;
            $productCategory->product_id = $newProduct->id;
            $productCategory->category_id = $productCategoryId;
            $productCategory->save();
        }
        
        $attrValues = AttributeValue::findAll(['product_id' => $id]);
        
        foreach ($attrValues as $attrValue) {
            $newAttrValue = clone $attrValue;

            $newAttrValue->isNewRecord = true;
            $newAttrValue->id          = NULL;
            $newAttrValue->product_id  = $newProduct->id;
            $newAttrValue->save();
    }
    
        return $this->redirect(['update', 'id' => $newProduct->id]);
    }
    
    public function actionDuplicate($id)
    {
        $product = $this->findModel($id);
        
        $duplicatedProduct = new \common\models\DuplicateProduct;
        $duplicatedProduct->category_id = $product->category_id;
        $duplicatedProduct->brand_id = $product->brand_id;
        $duplicatedProduct->vendor_id = $product->vendor_id;
        $duplicatedProduct->status = STATUS_INACTIVE;
        $duplicatedProduct->sku = '';
        $duplicatedProduct->slug = '';
        $duplicatedProduct->save();
        
        return $this->redirect(['update', 'id' => $duplicatedProduct->id]);
    }
    
    protected function copyPhoto($oldId,$id)
    {
        //Путь для новой папки
        $newPathDir = Yii::getAlias('@storageWebSource') . '/product/' . $id;
        $photos = ProductPhoto::find()->where(['product_id' => $oldId])->all();

        if(count($photos) > 0) {
            //Если нет папки создаем
            if (!file_exists($newPathDir)) {
                FileHelper::createDirectory($newPathDir);
            }
            foreach ($photos as $photo) {
                $oldPathPhoto = Yii::getAlias('@storageWebSource') . '/' . $photo['attributes']['path'];
                if (file_exists($oldPathPhoto)) {
                    $photoPath = explode("/", $photo['attributes']['path']);

                    $copyStatus = copy($oldPathPhoto, $newPathDir . '/' . $photoPath['2']);
                    //Изменяем записи в БД об изображениии
                    if($copyStatus) {
                        $newPhoto = clone $photo;
                        $newPhoto->isNewRecord = true;
                        $newPhoto->id          = NULL;
                        $newPhoto->product_id  = $id;
                        $newPhoto->path        = 'product/' . $id . '/' . $photoPath['2'];
                        $newPhoto->save();

                        $oldPath = $photo->path;
                        $fileStorageItem = FileStorageItem::find()->where(['path' => $oldPath])->one();
                        $newFileStorageItem = clone $fileStorageItem;
                        $newFileStorageItem->isNewRecord = true;
                        $newFileStorageItem->id          = NULL;
                        $newFileStorageItem->path        = 'product/' . $id . '/' . $photoPath['2'];
                        $newFileStorageItem->save();
                    }
                }
            }
        }
    }
}
