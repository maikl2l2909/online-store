<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 20.10.2017
 * Time: 10:50
 */

namespace console\controllers;

use common\models\Category;
use common\models\ExchangeRate;
use Yii;
use yii\console\Controller;
use yii\helpers\ArrayHelper;
use yii\helpers\Console;
use common\models\Product;

class GoogleMerchantCenterController extends Controller
{
    const CHANNEL = 'online';
    // The product details are provided
    const CONTENT_LANGUAGE = 'ru';
    // The products are sold
    const TARGET_COUNTRY = 'RU';


    public function actionRun() {

        $start = microtime(true);

        $productList = Product::find()->joinWith('productPhotos', 'product.id = product_id')->joinWith('brand')->where(['product.status' => 1])->andWhere(['!=', 'product.description', ''])->asArray()->all();

        $productBatchList = array_chunk($productList,1000,true);
        foreach ($productBatchList as $productBatch) {
            $exampleProductBatch =
                $this->createExampleProducts($productBatch);
            $this->insertProductBatch($exampleProductBatch);
        }

        Console::output('Время заполнения товаров из заказа финальными ценами: ' . round(microtime(true) - $start, 2) . ' сек');
            }

    public function insertProductBatch($products) {
        $entries = [];
        foreach ($products as $key => $product) {
            $entry =
                new \Google_Service_ShoppingContent_ProductsCustomBatchRequestEntry();
            $entry->setMethod('insert');
            $entry->setBatchId($key);
            $entry->setProduct($product);
            $entry->setMerchantId('12542791');
            $entries[] = $entry;
        }
        $batchRequest =
            new \Google_Service_ShoppingContent_ProductsCustomBatchRequest();
        $batchRequest->setEntries($entries);

        $client = new \Google_Client();
        $client->setApplicationName('Sample Content API application');
        $client->setAuthConfig('client_secret.json');
        $client->setScopes('https://www.googleapis.com/auth/content');
        $client->useApplicationDefaultCredentials();

        $ser = new \Google_Service_ShoppingContent($client);
        $ser->products->custombatch($batchRequest);
    }

    private function createExampleProducts($productList) {
        $products = [];

        $categories = Category::find()->all();
        $finalCategory = [];
        $productType = [];

        // для формирования product_link
        foreach ($categories as $category) {
            $finalCategory[$category->id] = $category->getPath();
        }

        // product_type
        foreach ($categories as $key => $category) {
            $productType [$category->id] = '';
            foreach ($category->breadcrumbs() as $breadcrumb) {
                if ($productType [$category->id] != null) {
                    $productType [$category->id] .= ' > ';
                }
                $productType [$category->id] .= $breadcrumb['label'];
            }
        }

        //текущий курс
        $rate = ExchangeRate::find()->where(['id' => 2])->one()->value;

        $googleProductCategoryList = [
            0  => '1604',
            1  => '2271',
            2  => '204',
            3  => '212',
            7  => '212',
            10 => '203',
            4  => '1516',
            5  => '5183',
            11 => '7313',
            6  => '5598',
            8  => '5598',
            9  => '203',
            17 => '5250',
            18 => '1581',
            19 => '1831',
            21 => '212',
            22 => '212',
            23 => '207',
            24 => '5322',
            25 => '212'
        ];

        foreach ($productList as $productData) {

            // если есть данные для нашей категории относительно гугловской - то ставим их, иначе ставим общую категорию "Одежда"
            if(isset($googleProductCategoryList[$productData['category_id']])) {
                $googleProductCategory = $googleProductCategoryList[$productData['category_id']];
            } else {
                $googleProductCategory = $googleProductCategoryList[0];
            }

            $products[] = $this->createExampleProduct($productData, $finalCategory[$productData['category_id']], $productType[$productData['category_id']], $googleProductCategory, $rate);
        }
        return $products;
    }

    private function createExampleProduct($productData, $finalCategory, $productType, $googleProductCategory, $rate) {
        $product = new \Google_Service_ShoppingContent_Product();
        $product->setOfferId($productData['id']);
        $product->setTitle($productData['name']);
        $product->setDescription($productData['description']);
        $product->setLink(env('FRONTEND_HOST_INFO') . '/' . $finalCategory . '/' . $productData['slug']);
        $product->setImageLink(
            $productData['productPhotos'][0]['base_url'] . '/' . $productData['productPhotos'][0]['path']);
        $product->setContentLanguage(self::CONTENT_LANGUAGE);
        $product->setTargetCountry(self::TARGET_COUNTRY);
        $product->setChannel(self::CHANNEL);
        $product->setAvailability('in stock');
        $product->setCondition('new');
        $product->setGoogleProductCategory($googleProductCategory);
        $product->setProductType($productType);
        $product->setBrand($productData['brand']['name']);
        $product->setIdentifierExists('no');
        $price = new \Google_Service_ShoppingContent_Price();
        $price->setValue(round($productData['price_retail_final'] * $rate,2));
        $price->setCurrency('RUB');
        $product->setPrice($price);

        return $product;
    }
}