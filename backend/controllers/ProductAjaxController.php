<?php

namespace backend\controllers;

use common\models\AttributeValue;
use common\models\FileStorageItem;
use common\models\ProductPhoto;
use Yii;
use yii\helpers\FileHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\filters\ContentNegotiator;
use yii\filters\VerbFilter;
use common\models\Product;
use common\models\ProductSize;

class ProductAjaxController extends Controller
{
    public $allowedAttributes = [
        'price'                 => 'is_numeric',
        'price_discount'        => 'is_numeric',
        'price_discount_active' => [__CLASS__, 'is_bool'],
        'status'                => [__CLASS__, 'is_bool'],
        'score'                 => 'ctype_digit',
        'comment'               => 'is_string',
        'manufacturer_color'    => 'is_string',
        'under_order_status'    => [__CLASS__, 'is_bool'],
        'under_order_description' => 'is_string',
    ];
    
    public function behaviors()
    {
        return [
            [
                'class'   => ContentNegotiator::className(),
                'only'    => ['update-attribute', 'update-size', 'copy'],
                'formats' => ['application/json' => Response::FORMAT_JSON],
            ],
            
            [
                'class'   => VerbFilter::className(),
                'actions' => ['update-attribute' => ['post']],
                'actions' => ['update-size' => ['post']],
                'actions' => ['copy' => ['post']],
            ],
        ];
    }
    
    public static function is_bool($value)
    {
        return ($value == 0 || $value == 1);
    }
    
    public function actionUpdateAttribute()
    {
        $id = Yii::$app->request->post('id');
        $name = Yii::$app->request->post('name');
        $value = Yii::$app->request->post('value');
        
        if (!isset($id, $name, $value)) {
            return [400, 'Не переданы обязательные параметры.'];
        }
        
        $model = Product::findOne($id);
        
        if (null === $model) {
            return [404, "Товар под номером #{$id} не найден."];
        }
        
        if (!isset($this->allowedAttributes[$name])) {
            return [400, "Атрибут {$name} нельзя обновить."];
        }
        
        if (!call_user_func_array($this->allowedAttributes[$name], [$value])) {
            return [400, "Значение {$value} не прошло валидацию."];
        }
        
        $model->updateAttributes([$name => trim($value)]);
        
        if (in_array($name, ['price', 'price_discount', 'price_discount_active'])) {
            $model->updateFinalPrices();
        }
        
        $model->touch('updated_at');
        return [200, 'OK'];
    }
    
    public function actionUpdateSize()
    {
        $productId = Yii::$app->request->post('productId');
        $sizeId = Yii::$app->request->post('sizeId');
        $sizeChecked = (bool) Yii::$app->request->post('sizeChecked');
        
        if (!isset($productId, $sizeId, $sizeChecked)) {
            return [400, 'Не переданы обязательные параметры.'];
        }
        
        if (!ctype_digit($productId) || !ctype_digit($sizeId)) {
            return [400, 'Значения product_id и size_id должны быть целыми числами.'];
        }
        
        $model = ProductSize::findOne([
            'product_id' => $productId,
            'size_id' => $sizeId,
        ]) ?? new ProductSize;
        
        if ($sizeChecked) {
            $model->product_id = $productId;
            $model->size_id = $sizeId;
            $model->save();
        } else {
            $model->delete();
        }
        
        $product = Product::findOne($productId);
        $product->touch('updated_at');
        return [200, 'OK'];
    }

//    public function actionCopy() {
//        $id = Yii::$app->request->post('id');
//
//        if (!isset($id)) {
//            return [400, 'Не переданы обязательные параметры.'];
//        }
//
//        $product = $this->findModel($id);
//
//        if (null === $product) {
//            return [404, "Товар под номером #{$id} не найден."];
//        }
//
//        $newProduct = clone $product;
//
//        $newProduct->isNewRecord = true;
//        $newProduct->id          = NULL;
//        $newProduct->photos      = NULL;
//        $newProduct->slug        = null;
//        $newProduct->impressions = 0;
//        $newProduct->transitions = 0;
//        $newProduct->ctr         = 0;
//        $newProduct->conversion  = 0;
//        $newProduct->orders_count = 0;
//        $newProduct->save();
//
//        $this->copyPhoto($product->id, $newProduct->id);
//
//        foreach ($product->getSizes()->asArray()->all() as $size) {
//            $productSize = new ProductSize();
//
//            $productSize->product_id = $newProduct->id;
//            $productSize->size_id    = $size['size_id'];
//            $productSize->save();
//        }
//
//        $attrValues = AttributeValue::findAll(['product_id' => $id]);
//        foreach ($attrValues as $attrValue) {
//            $newAttrValue = clone $attrValue;
//
//            $newAttrValue->isNewRecord = true;
//            $newAttrValue->id          = NULL;
//            $newAttrValue->product_id  = $newProduct->id;
//            $newAttrValue->save();
//        }
//
//        return [200, 'OK', $newProduct->id];
//    }

    protected function findModel($id)
    {
        if (($model = Product::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

//    protected function copyPhoto($oldId,$id)
//    {
//        //Путь для новой папки
//        $newPathDir = Yii::getAlias('@storageWebSource') . '/product/' . $id;
//        $photos = ProductPhoto::find()->where(['product_id' => $oldId])->all();
//
//        if(count($photos) > 0) {
//            //Если нет папки создаем
//            if (!file_exists($newPathDir)) {
//                FileHelper::createDirectory($newPathDir);
//            }
//            foreach ($photos as $photo) {
//                $oldPathPhoto = Yii::getAlias('@storageWebSource') . '/' . $photo['attributes']['path'];
//                if (file_exists($oldPathPhoto)) {
//                    $photoPath = explode("/", $photo['attributes']['path']);
//
//                    $copyStatus = copy($oldPathPhoto, $newPathDir . '/' . $photoPath['2']);
//                    //Изменяем записи в БД об изображениии
//                    if($copyStatus) {
//                        $newPhoto = clone $photo;
//                        $newPhoto->isNewRecord = true;
//                        $newPhoto->id          = NULL;
//                        $newPhoto->product_id  = $id;
//                        $newPhoto->path        = 'product/' . $id . '/' . $photoPath['2'];
//                        $newPhoto->save();
//
//                        $oldPath = $photo->path;
//                        $fileStorageItem = FileStorageItem::find()->where(['path' => $oldPath])->one();
//                        $newFileStorageItem = clone $fileStorageItem;
//                        $newFileStorageItem->isNewRecord = true;
//                        $newFileStorageItem->id          = NULL;
//                        $newFileStorageItem->path        = 'product/' . $id . '/' . $photoPath['2'];
//                        $newFileStorageItem->save();
//                    }
//                }
//            }
//        }
//    }
}
