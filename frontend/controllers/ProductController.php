<?php
/**
 * Created by PhpStorm.
 * User: zein
 * Date: 7/4/14
 * Time: 2:01 PM
 */

namespace frontend\controllers;

use backend\models\search\BrandSearch;
use common\commands\AddToTimelineCommand;
use common\models\Video;
use Yii;
use yii\web\Controller;
use common\models\Product;
use common\models\Review;
use frontend\models\ProductViewed;
use common\models\ProductMetric;
use common\models\Category;

class ProductController extends Controller
{
    public function actionIndex($slug)
    {
        $statusBtn = filter_input(INPUT_COOKIE, 'statusBtn');

        if ($statusBtn != 'fullVersion') {
            if (\Yii::$app->mobileDetect->isMobile() && !\Yii::$app->mobileDetect->isTablet()) {
                return $this->actionIndexMobile($slug);
            }
        }
        
        $reviewModel = new Review();
        $product = Product::find()->where(['slug' => $slug])->one();
        $reviews = Review::find()->forProduct($product->id)->active()->all();
        /*$randomProducts = Product::find()
            ->fromCategory($product->category_id)
            ->joinWith(['productSizes', 'brand', 'vendor'])
            ->active()
            ->inStock()
            ->random(4)
            ->all();*/

        $otherProductsOfBrand = Product::find()
            ->andWhere(['product.brand_id' => $product->brand_id])
            ->fromRelatedProduct($product->id)
            ->limit(12)
            ->all();

        $otherProductsOfCategory = Product::find()
            ->andWhere(['product.category_id' => $product->category_id])
            ->andWhere(['<>', 'product.brand_id', $product->brand_id])
            ->fromRelatedProduct($product->id)
            ->limit(12)
            ->all();

        $otherProductsOfBrandAndCategory = Product::find()
            ->andWhere(['product.category_id' => $product->category_id])
            ->andWhere(['product.brand_id' => $product->brand_id])
            ->fromRelatedProduct($product->id)
            ->limit(12)
            ->all();

        // подключение bootstrap 4 для slider-item (слайдер схожих товаров)
        Yii::$app->assetManager->bundles['yii\\bootstrap\\BootstrapAsset'] = [
            'js' => ['/js/bootstrap4.js'],
        ];

        $categoriesArray = Category::find()->asArray()->indexBy('id')->all();

        // Фотографии для миниатюр выбора цвета
        $photos = $product->photos;
        $photoForColorPanel = [];

        foreach ($photos as $photo) {
            $photoForColorPanel[$photo['color_id']][] = $photo;
        }

        if ($reviewModel->load(Yii::$app->request->post())) {
            
            $reviewModel->ip = \inet_pton(\Yii::$app->request->getUserIp());
            if (!Yii::$app->user->isGuest) {
                $reviewModel->reviewer_name =Yii::$app->user->identity->getUserProfile()->one()->firstname;
            }

            if (!$reviewModel->save()) {
                throw new \yii\db\Exception('Review model is not valid. Check rules or input data.');
            }
            
            // use command is cool, but need include their in service layer
            Yii::$app->commandBus->handle(new AddToTimelineCommand([
                'category' => 'review',
                'event' => 'create',
                'data' => [
                    'review_id' => $reviewModel->id,
                    'product_id' => $reviewModel->product_id,
                    'user_id' => $reviewModel->user_id,
                    'review' => $reviewModel->review,
                    'created_at' => $reviewModel->created_at
                ]
            ]));

            Yii::$app->session->setFlash('reviewFormSubmitted');
            return $this->refresh();
        }
        
        (new ProductViewed)->set($product->id);
        $this->readCookieAndUpdateTransition($product);

        $video = Video::find()->where(['product_id' => $product->id])->one();

        $fictitiousPrice = Yii::$app->currencyRate ? $product->fictitious_price * Yii::$app->currencyRate : $product->fictitious_price;
        if (!$product->getFinalPriceWithDiscount(Yii::$app->currencyRate, Yii::$app->priceType)) {
            $price = $product->getFinalPriceWithoutDiscount(Yii::$app->currencyRate, Yii::$app->priceType);
            $oldPrice = $fictitiousPrice ?? false;
        } else {
            $price = $product->getFinalPriceWithDiscount(Yii::$app->currencyRate, Yii::$app->priceType);
            $oldPrice = $fictitiousPrice ? $fictitiousPrice : $product->getFinalPriceWithoutDiscount(Yii::$app->currencyRate, Yii::$app->priceType);
        }

        return $this->render('index',[
            'photoForColorPanel' => $photoForColorPanel,
            'productPhotos' => $product->photos,
            'product' => $product,
            'price' => $price,
            'oldPrice' => $oldPrice,
            'reviews' => $reviews,
            'video' => $video,
            'reviewModel' => $reviewModel,
            //'randomProducts' => $randomProducts,
            'otherProductsOfBrandAndCategory' => $otherProductsOfBrandAndCategory,
            'otherProductsOfCategory' => $otherProductsOfCategory,
            'otherProductsOfBrand' => $otherProductsOfBrand,
            'categoriesArray' => $categoriesArray,
            'attributes' => $product->getAttributeList(),
        ]);
    }

    public function actionIndexModalAjax($slug)
    {
        $product = Product::find()->where(['slug' => $slug])->one();

        $searchModel = new BrandSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->renderAjax('index-modal-ajax', [
            'product' => $product,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionIndexMobile($slug)
    {
        //$this->layout = 'main-without-padding';

        $reviewModel = new Review();
        $product = Product::find()->where(['slug' => $slug])->one();
        $reviews = Review::find()->forProduct($product->id)->active()->all();
        $randomProducts = Product::find()->fromCategory($product->category_id)->active()->random(4)->all();

        // Фотографии для миниатюр выбора цвета
        $photos = $product->photos;
        $photoForColorPanel = [];

        foreach ($photos as $photo) {
            $photoForColorPanel[$photo['color_id']][] = $photo;
        }

        if ($reviewModel->load(Yii::$app->request->post()) && $reviewModel->save()) {
            Yii::$app->session->setFlash('reviewFormSubmitted');
            return $this->refresh();
        }

        (new ProductViewed)->set($product->id);
        $this->readCookieAndUpdateTransition($product);

        $fictitiousPrice = Yii::$app->currencyRate ? $product->fictitious_price * Yii::$app->currencyRate : $product->fictitious_price;
        if (!$product->getFinalPriceWithDiscount(Yii::$app->currencyRate, Yii::$app->priceType)) {
            $price = $product->getFinalPriceWithoutDiscount(Yii::$app->currencyRate, Yii::$app->priceType);
            $oldPrice = $fictitiousPrice ?? false;
        } else {
            $price = $product->getFinalPriceWithDiscount(Yii::$app->currencyRate, Yii::$app->priceType);
            $oldPrice = $fictitiousPrice ? $fictitiousPrice : $product->getFinalPriceWithoutDiscount(Yii::$app->currencyRate, Yii::$app->priceType);
        }

        Yii::$app->assetManager->bundles['yii\\bootstrap\\BootstrapAsset'] = [
            'js' => ['/js/bootstrap4.js'],
        ];

        $otherProductsOfCategory = Product::find()
            ->fromCategory($product->category_id)
            ->fromRelatedProduct($product->id)
            ->limit(12)
            ->all();

        $otherProductsOfBrand = Product::find()
            ->fromBrand($product->brand_id)
            ->fromRelatedProduct($product->id)
            ->limit(12)
            ->all();

        $otherProductsOfBrandAndCategory = Product::find()
            ->fromCategory($product->category_id)
            ->fromBrand($product->brand_id)
            ->fromRelatedProduct($product->id)
            ->limit(12)
            ->all();

        $categoriesArray = Category::find()->asArray()->indexBy('id')->all();

        return $this->render('index-mobile',[
            'photoForColorPanel' => $photoForColorPanel,
            'productPhotos'      => $product->photos,
            'product'            => $product,
            'price' => $price,
            'oldPrice' => $oldPrice,
            'reviews'            => $reviews,
            'reviewModel'        => $reviewModel,
            'randomProducts'     => $randomProducts,
            'attributes'         => $product->getAttributeList(),
            'otherProductsOfBrand' => $otherProductsOfBrand,
            'otherProductsOfCategory' => $otherProductsOfCategory,
            'otherProductsOfBrandAndCategory' => $otherProductsOfBrandAndCategory,
            'categoriesArray' => $categoriesArray,
        ]);
    }
    
    public function readCookieAndUpdateTransition(Product $product)
    {
        $cookieName = 'productId';
        $productId = filter_input(INPUT_COOKIE, $cookieName);

        if ($product->id == $productId) {
            ProductMetric::updateTransitions($product);
            setcookie($cookieName, null, time() - 3600);
        }
    }
}
