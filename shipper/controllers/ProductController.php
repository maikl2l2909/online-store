<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 11.01.2019
 * Time: 10:47
 */

namespace shipper\controllers;

use backend\models\search\ProductSearch;
use backend\models\search\ReviewSearch;
use backend\models\search\SkuSearch;
use common\models\Product;
use common\models\Size;
use common\models\Sku;
use Yii;
use yii\helpers\Url;
use yii\web\Controller;
use common\models\Brand;
use common\models\Category;
use common\models\ProductSize;
use common\models\Vendor;
use common\models\Video;
use common\components\AttributeDynamicModel;
use common\helpers\SortColor;
use common\models\ProductPhoto;
use common\models\FileStorageItem;
use yii\helpers\FileHelper;

class ProductController extends Controller
{
    /**
     * Lists all Product models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ProductSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['vendor_id' => Yii::$app->user->identity->vendor_id])->andWhere(['!=', 'brand_id', 89]);
        Url::remember();

        $cookiesRequest = Yii::$app->request->cookies;
        $createProductSuccess = $cookiesRequest->getValue('create-product', false);
        if ($createProductSuccess) {
            $this->view->registerJs('noty({text: \'Товар отправлен на модерацию\', type: \'success\', timeout: 5000});');
            $cookiesResponse = Yii::$app->response->cookies;
            $cookiesResponse->remove('create-product');
        }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        $productModel = Product::findOne(['id' => $id]);

        return $this->renderAjax('view', [
            'model' => $productModel,
        ]);
    }

    public function actionCreateAjax()
    {
        $product = new Product();
        $productSize = new ProductSize();
        $productColors = \common\models\Color::find()->all();
        $modelVideo = new Video();
        $post = Yii::$app->request->post();

        $categoryRelation = Category::findOne(Category::WITHOUT_CATEGORY);
        $sizes = $categoryRelation->productType->getSizeRelation()->select(['value', 'id'])->indexBy('id')->column();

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

            if ($productSize->load($post) && !empty($productSize->size_id)) {
                foreach ($productSize->size_id as $size) {
                    $productSize = new ProductSize();
                    $productSize->size_id = $size;
                    $productSize->product_id = $product->id;
                    $productSize->save();
                }
            }

            self::savePhoto($product);

            $cookies = Yii::$app->response->cookies;
            $cookies->add(new \yii\web\Cookie([
                'name' => 'create-product',
                'value' => true,
            ]));

            return $this->goBack();
        } else {
            $brands    = Brand::find()->where(['vendor_id' => Yii::$app->user->identity->vendor_id])->all();
            $attributes = $categoryRelation->productType->attributeRelation;

            // функция возвращает 2 массива (отсортированых цветов по хекс, и по названию)
            $sortedColors = SortColor::sortingColors([], $productColors);
            $hexSortedList = $sortedColors[0];
            $colorNameSortedList = $sortedColors[1];

            return $this->renderAjax('create-ajax', [
                'product'  => $product,
                'brands'    => $brands,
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

    public function actionUpdateAjax($id)
    {
        $product = Product::findOne(['id' => $id]);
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
            return $this->goBack();
        } else {
            // функция возвращает 2 массива (отсортированых цветов по хекс, и по названию)
            $sortedColors = SortColor::sortingColors([], $productColors);
            $hexSortedList = $sortedColors[0];
            $colorNameSortedList = $sortedColors[1];

            asort($colorNameSortedList);

            return $this->renderAjax('update-ajax', [
                'product'  => $product,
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
}