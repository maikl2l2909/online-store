<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 16.07.2019
 * Time: 10:42
 */

namespace console\controllers;

use common\models\AttributeValue;
use common\models\Brand;
use common\models\Category;
use common\models\ExchangeRate;
use common\models\Product;
use common\models\ProductSize;
use common\models\Sku;
use yii\console\Controller;
use yii\db\Expression;
use Yii;
use common\models\Size;
use yii\helpers\ArrayHelper;
use yii\helpers\Console;
use yii\httpclient\Client;

class ManufacturerCatalogController extends Controller
{
    protected function parseXmlCatalog($brandID, $brandName)
    {
        $parser = new \Nathanmac\Utilities\Parser\Parser();

        $data = $parser->xml(file_get_contents('https://www.panda.by/api/v1.0/offerColor.php'));

        $dataFromXmlUnique = [];

        $allSizes = Size::getAll();

        $rates = \yii\helpers\ArrayHelper::map(ExchangeRate::find()->all(), 'code', 'value');

        foreach ($data['shop']['offers'] as $key => $offer) {
            foreach ($offer as $colors) {
                if ($colors['brand']  == $brandName) {
                    if (isset($colors['@color'])) {
                        foreach ($colors['params']['param'] as $sku) {
                            $sizeId = array_search($sku['@size'], $allSizes);
                            $dataFromXmlUnique[] = [
                                $sizeId ? $sizeId : null,
                                $colors['@color'],
                                $colors['model'],
                                $sku['@amount'],
                                $brandID, // brand_id
                                (float)(round($colors['price'] / $rates[$colors['currency']],2))
                            ];
                        }
                    } else {
                        foreach ($colors['params'] as $color) {
                            if (isset($color['param']['@size'])) {
                                $sizeId = array_search($color['param']['@size'], $allSizes);
                                $dataFromXmlUnique[] = [
                                    $sizeId ? $sizeId : null,
                                    $color['@name'],
                                    $colors['model'],
                                    $color['param']['@amount'],
                                    $brandID, // brand_id
                                    (float)(round($colors['price'] / $rates[$colors['currency']],2))
                                ];
                            } else {
                                foreach ($color['param'] as $sku) {
                                    $sizeId = array_search($sku['@size'], $allSizes);
                                    $dataFromXmlUnique[] = [
                                        $sizeId ? $sizeId : null,
                                        $color['@name'],
                                        $colors['model'],
                                        $sku['@amount'],
                                        $brandID, // brand_id
                                        (float)(round($colors['price'] / $rates[$colors['currency']], 2))
                                    ];
                                }
                            }
                        }
                    }
                }
            }
        }

        // обнуление наличия sku.quantity_manufacturer бренда
        Yii::$app->db
            ->createCommand(new Expression("
                        UPDATE sku
                        SET sku.quantity_manufacturer = 0
                        WHERE sku.brand_id = {$brandID}
                    "))
            ->execute();

        $command = Yii::$app->db
            ->createCommand()
            ->batchInsert('sku', ['size_id', 'manufacturer_color', 'vendor_code', 'quantity_manufacturer', 'brand_id', 'manufacturer_price'], $dataFromXmlUnique);
        $sql = $command->getRawSql();
        $sql .= ' ON DUPLICATE KEY UPDATE quantity_manufacturer = VALUES(quantity_manufacturer), manufacturer_price = VALUES(manufacturer_price)';
        $command->setRawSql($sql);
        $command->execute();

        Yii::$app->db
            ->createCommand(new Expression("
                        UPDATE sku
                        LEFT JOIN `brand` ON `brand`.`id` = `sku`.`brand_id`
                        LEFT JOIN `product` ON `brand`.`id` = `product`.`brand_id`
                                            AND `product`.`manufacturer_color` = `sku`.`manufacturer_color`
                                            AND `product`.`sku` = `sku`.`vendor_code`
                        SET sku.product_id = product.id, product.price = sku.manufacturer_price
                        WHERE `sku`.`brand_id` = {$brandID}
                    "))
            ->execute();

        $dataFromXmlUnique = [];

        foreach ($data['shop']['offers'] as $key => $offers) {
            foreach ($offers as $offer) {
                if (isset($offer['@color']) && isset($offer['picture'])) { // если цвет 1
                    if (is_array($offer['picture'])) { // не одна картинка или картинка с параметрами
                        if (isset($offer['picture']['@color'])) { // если картинка 1
                            $photos[] = [
                                'color' => $offer['picture']['@color'],
                                'path' => $offer['picture']['#text'],
                            ];
                            $dataFromXmlUnique[$offer['model'] . $offer['@color']] = [
                                'sku' => $offer['model'],
                                'brand_id' => $brandID,
                                'photos' => $photos,
                                'description' => $offer['description'],
                                'sostav' => $offer['sostav'],
                                'url' => $offer['url'],
                                'price' => (float)(round($offer['price'] / $rates[$offer['currency']], 2)),
                                'manufacturer_color' => $offer['@color'],
                                'category_id' => Category::WITHOUT_CATEGORY
                            ];
                        } else { // если картинок больше 1ой
                            $photos = [];
                            foreach ($offer['picture'] as $picture) {
                                if (isset($picture['@color']) && isset($picture['#text'])) { // если картинка с параметрами
                                    $photos[] = [
                                        'color' => $picture['@color'],
                                        'path' => $picture['#text'],
                                    ];
                                } else { // если картинка без параметров
                                    $photos[] = $picture;
                                }
                            }
                            $dataFromXmlUnique[$offer['model'] . $offer['@color']] = [
                                'sku' => $offer['model'],
                                'brand_id' => $brandID,
                                'photos' => $photos,
                                'description' => $offer['description'],
                                'sostav' => $offer['sostav'],
                                'url' => $offer['url'],
                                'price' => (float)(round($offer['price'] / $rates[$offer['currency']], 2)),
                                'manufacturer_color' => $offer['@color'],
                                'category_id' => Category::WITHOUT_CATEGORY
                            ];
                        }
                    } else { // 1 картинка без параметров (путь)
                        $photos = $offer['picture'];
                        $dataFromXmlUnique[$offer['model'] . $offer['@color']] = [
                            'sku' => $offer['model'],
                            'brand_id' => $brandID,
                            'photos' => $photos,
                            'description' => $offer['description'],
                            'sostav' => $offer['sostav'],
                            'url' => $offer['url'],
                            'price' => (float)(round($offer['price'] / $rates[$offer['currency']], 2)),
                            'manufacturer_color' => $offer['@color'],
                            'category_id' => Category::WITHOUT_CATEGORY
                        ];
                    }
                }
            }
        }

        $skus = Sku::find()
            ->addSelect(['DISTINCT(CONCAT(vendor_code, manufacturer_color)) as vendorCodeManufacturerColorIndex'])
            ->where(['product_id' => null])
            ->andWhere(['brand_id' => $brandID])
            ->indexBy(['vendorCodeManufacturerColorIndex'])
            ->all();

        $newProductsForRecords = array_intersect_key($dataFromXmlUnique, $skus);

        $brand = Brand::find()->where(['id' => $brandID])->one();

        foreach ($newProductsForRecords as $newProduct) {
            $product = new Product();
            $product->sku = $newProduct['sku'];
            $product->brand_id = $newProduct['brand_id'];
            $product->vendor_id = $brand->vendor_id;
            $product->comment = $newProduct['url'] . ', ' . implode(', ', ArrayHelper::getColumn($newProduct['photos'], 'path'));
            $product->description = $newProduct['description'];
            $product->price = $newProduct['price'];
            $product->manufacturer_color = $newProduct['manufacturer_color'];
            $product->category_id = $newProduct['category_id'];
            $product->name = $product->getNameValue();
            $product->status = STATUS_INACTIVE;
            $product->save();

            if ($newProduct['sostav']) {
                $productAttribute = new AttributeValue();
                $productAttribute->product_id = $product->id;
                $productAttribute->attribute_id = 1; // состав
                $productAttribute->value = $newProduct['sostav'];
                $productAttribute->save();
            }
        }

        // пересчёт финальных цен (пока только для панды, лучшее переделать)
        // как пример, можно использовать переделанный пересчёт после изменения общей надбавки
        /*$products = Product::find()->where(['brand_id' => $brandID])->all();

        foreach ($products as $product) {
            $price = $product->getStartPrice();
            $priceRetailFinal = $product->calculatePriceRetailFinal($price);
            $priceWholesaleFinal = $product->calculatePriceWholesaleFinal($price);

            $product->updateAttributes([
                'price_retail_final' => $priceRetailFinal,
                'price_wholesale_final' => $priceWholesaleFinal,
            ]);
        }*/

        // переделанный пересчёт финальных цен
        Yii::$app->db
            ->createCommand("
                    UPDATE `product`
                    LEFT JOIN `brand` ON `product`.`brand_id` = `brand`.`id`
                    LEFT JOIN (
                        SELECT 
                            `product`.id as product_id,
                            @startPrice := IF(`product`.`price_discount_active` && `product`.`price_discount`, `product`.`price_discount`, `product`.`price`),
                            @priceRetailFinal := @startPrice,
                            @priceRetailFinal := @priceRetailFinal + `brand`.`wholesale_absolute_surcharge`, 
                            @priceRetailFinal := IF(`brand`.retail_surcharge_status = 1, @priceRetailFinal + `brand`.retail_absolute_surcharge, @priceRetailFinal),
                            @priceRetailFinal := IF(
                                `brand`.retail_relative_surcharge is not null,
                                IF(`brand`.retail_surcharge_status = 2, @priceRetailFinal * (`brand`.retail_relative_surcharge / 100 + 1), @priceRetailFinal),
                                IF(`common_surcharge`.retail_surcharge_status = 2, @priceRetailFinal * (`common_surcharge`.retail_relative_surcharge / 100 + 1), @priceRetailFinal)
                            ), 
                            @priceWholesaleFinal := `product`.`price`,
                            @priceWholesaleFinal := IF(`brand`.wholesale_surcharge_status = 1, @priceWholesaleFinal + `brand`.wholesale_absolute_surcharge, @priceWholesaleFinal),
                            @priceWholesaleFinal := IF(`brand`.wholesale_surcharge_status = 2, @priceWholesaleFinal * (`brand`.wholesale_relative_surcharge / 100 + 1), @priceWholesaleFinal),
                            @priceRetailFinal as priceRetailFinal,
                            @priceWholesaleFinal as priceWholesaleFinal
                        FROM `product`
                        LEFT JOIN `brand` ON `product`.`brand_id` = `brand`.`id`
                        LEFT JOIN `common_surcharge` ON 1
                    ) as newPriceTable ON `product`.`id` = newPriceTable.product_id
                    SET `product`.`price_retail_final` = newPriceTable.priceRetailFinal, `product`.`price_wholesale_final` = newPriceTable.priceWholesaleFinal
                    WHERE `brand`.`retail_relative_surcharge` IS null
                      AND `brand`.`id` = {$brandID}
                ")
            ->execute()
        ;
    }

    public function actionParseXmlCatalogLenataAndUpdateProductAvailability()
    {
        // manufacturer-catalog/parse-xml-catalog-lenata-and-update-product-availability

        $start = microtime(true);

        $client = new Client();
        $response = $client->createRequest()
            ->setMethod('GET')
            ->setUrl('https://cloud-api.yandex.net/v1/disk/public/resources?public_key=https://yadi.sk/d/n8WF-Fi8qNLNUg')
            ->send();

        if ($response->isOk) {
            $responseData = json_decode($response->content);
        } else {
            Yii::warning('Не удалось получить ссылку на скачиваение каталога LeNata', 'Каталог производителя');
            throw new \yii\web\HttpException(404, 'Не удалось получить ссылку на скачиваение каталога LeNata');
        }

        $data = new \SimpleXMLElement(file_get_contents($responseData->file));

        $brandID = 18; // 'LeNata'

        $dataFromXmlUnique = [];

        $allSizes = Size::getAll();

        //******************* работа с sku ********************
        foreach ($data->shop->offers->offer as $offer) {
            $params = [];
            foreach ($offer->param as $param) {
                $params [(string)$param['name']] = (string)$param;
            }
            $sizeId = array_search($params['Размер'], $allSizes);
            $dataFromXmlUnique[] = [
                'size_id' => $sizeId ? $sizeId : null,
                'manufacturer_color' => $params['Цвет'],
                'vendor_code' => (string)$offer->model,
                'quantity_manufacturer' => (int)$params['Остаток'],
                'brand_id' => $brandID, // brand_id
                'manufacturer_price' => (float)$offer->price,
                'barcode' => (string)$offer->barcode,
            ];
        }

        // обнуление наличия sku.quantity_manufacturer бренда
        Yii::$app->db
            ->createCommand(new Expression("
                        UPDATE sku
                        SET sku.quantity_manufacturer = 0
                        WHERE sku.brand_id = {$brandID}
                    "))
            ->execute();

        $command = Yii::$app->db
            ->createCommand()
            ->batchInsert('sku', ['size_id', 'manufacturer_color', 'vendor_code', 'quantity_manufacturer', 'brand_id', 'manufacturer_price', 'barcode'], $dataFromXmlUnique);
        $sql = $command->getRawSql();
        $sql .= ' ON DUPLICATE KEY UPDATE quantity_manufacturer = VALUES(quantity_manufacturer), manufacturer_price = VALUES(manufacturer_price)';
        $command->setRawSql($sql);
        $command->execute();

        Yii::$app->db
            ->createCommand(new Expression("
                        UPDATE sku
                        LEFT JOIN `brand` ON `brand`.`id` = `sku`.`brand_id`
                        LEFT JOIN `product` ON `brand`.`id` = `product`.`brand_id`
                                            AND `product`.`manufacturer_color` = `sku`.`manufacturer_color`
                                            AND `product`.`sku` = `sku`.`vendor_code`
                        SET sku.product_id = product.id, product.price = sku.manufacturer_price
                        WHERE `sku`.`brand_id` = {$brandID}
                    "))
            ->execute();
        //******************* конец работы с sku *************************

        $dataFromXmlUnique = [];

        //******************* работа с product ******************************
        $brand = Brand::findOne(['id' => $brandID]);
        $skus = Sku::find()
            ->addSelect(['DISTINCT(CONCAT(vendor_code, manufacturer_color)) as vendorCodeManufacturerColorIndex'])
            ->where(['product_id' => null])
            ->andWhere(['brand_id' => $brandID])
            ->indexBy(['vendorCodeManufacturerColorIndex'])
            ->all();

        foreach ($data->shop->offers->offer as $offer) {
            $params = $photos = [];
            foreach ($offer->param as $param) {
                $params [(string)$param['name']] = (string)$param;
            }
            foreach ($offer->picture as $photo) {
                $photos [] = $photo;
            }

            $dataFromXmlUnique[(string)$offer->model . $params['Цвет']] = [
                'vendor_code' => (string)$offer->model,
                'brand_id' => $brandID,
                'vendor_id' => $brand->vendor_id,
                'photos' => implode(', ', $photos),
                'description' => (string)$offer->description,
                'manufacturer_price' => (float)$offer->price,
                'manufacturer_color' => $params['Цвет'],
                'category_id' => Category::WITHOUT_CATEGORY,
                'name' => (string)$offer->typePrefix,
                'status' => STATUS_INACTIVE,
                'created_at' => time(),
                'updated_at' => time(),
            ];
        }

        $newProductsForRecords = array_intersect_key($dataFromXmlUnique, $skus);

        $command = Yii::$app->db
            ->createCommand()
            ->batchInsert('product', ['sku', 'brand_id', 'vendor_id', 'comment', 'description', 'price', 'manufacturer_color', 'category_id', 'name', 'status', 'created_at', 'updated_at'], $newProductsForRecords);
        $sql = $command->getRawSql();
        $command->setRawSql($sql);
        $command->execute();


        // переделанный пересчёт финальных цен
        Yii::$app->db
            ->createCommand("
                    UPDATE `product`
                    LEFT JOIN `brand` ON `product`.`brand_id` = `brand`.`id`
                    LEFT JOIN (
                        SELECT 
                            `product`.id as product_id,
                            @startPrice := IF(`product`.`price_discount_active` && `product`.`price_discount`, `product`.`price_discount`, `product`.`price`),
                            @priceRetailFinal := @startPrice,
                            @priceRetailFinal := @priceRetailFinal + `brand`.`wholesale_absolute_surcharge`, 
                            @priceRetailFinal := IF(`brand`.retail_surcharge_status = 1, @priceRetailFinal + `brand`.retail_absolute_surcharge, @priceRetailFinal),
                            @priceRetailFinal := IF(
                                `brand`.retail_relative_surcharge is not null,
                                IF(`brand`.retail_surcharge_status = 2, @priceRetailFinal * (`brand`.retail_relative_surcharge / 100 + 1), @priceRetailFinal),
                                IF(`common_surcharge`.retail_surcharge_status = 2, @priceRetailFinal * (`common_surcharge`.retail_relative_surcharge / 100 + 1), @priceRetailFinal)
                            ), 
                            @priceWholesaleFinal := `product`.`price`,
                            @priceWholesaleFinal := IF(`brand`.wholesale_surcharge_status = 1, @priceWholesaleFinal + `brand`.wholesale_absolute_surcharge, @priceWholesaleFinal),
                            @priceWholesaleFinal := IF(`brand`.wholesale_surcharge_status = 2, @priceWholesaleFinal * (`brand`.wholesale_relative_surcharge / 100 + 1), @priceWholesaleFinal),
                            @priceRetailFinal as priceRetailFinal,
                            @priceWholesaleFinal as priceWholesaleFinal
                        FROM `product`
                        LEFT JOIN `brand` ON `product`.`brand_id` = `brand`.`id`
                        LEFT JOIN `common_surcharge` ON 1
                    ) as newPriceTable ON `product`.`id` = newPriceTable.product_id
                    SET `product`.`price_retail_final` = newPriceTable.priceRetailFinal, `product`.`price_wholesale_final` = newPriceTable.priceWholesaleFinal
                    WHERE `brand`.`retail_relative_surcharge` IS null
                      AND `brand`.`id` = {$brandID}
                ")
            ->execute()
        ;
        //******************* конец работы с product ******************************

        /* удаление размеров, которых нет в наличии */
        self::updateProductAvailability($brandID);

        Console::output('Время выполнения: ' . round(microtime(true) - $start, 2) . ' сек');
    }

    public function actionRun()
    {
        $start = microtime(true);

        $brands = [
            118 => 'Panda',
            116 => 'Prio',
        ];

        foreach ($brands as $brandID => $brandName) {
            self::parseXmlCatalog($brandID, $brandName);
            self::updateProductAvailability($brandID);
        }

        Console::output('Время выполнения: ' . round(microtime(true) - $start, 2) . ' сек');
    }

    public static function updateProductAvailability($brandID)
    {
        /* удаление размеров, которых нет в наличии */
        $sizesForRemove = ProductSize::find()
            ->joinWith('product')
            ->leftJoin('sku', 'sku.product_id = product.id AND sku.size_id = product_size.size_id')
            ->where(['product.brand_id' => $brandID])
            ->andWhere(['or', ['sku.quantity_manufacturer' => null], ['sku.quantity_manufacturer' => 0]])
           /* ->where(['not', ['sku.product_id' => null]])
            ->andWhere(['sku.quantity_manufacturer' => 0])*/
            ->all();
        ;

        foreach ($sizesForRemove as $size) {
            $size->delete();
        }

        /* добавление размеров, которые есть в наличии */
        $models = Sku::find()
            ->joinWith('product', false)
            ->leftJoin('product_size', 'product.id = product_size.product_id AND sku.size_id = product_size.size_id')
            ->where(['not', ['sku.product_id' => null]])
            ->andWhere(['product_size.id' => null])
            ->andWhere(['not', ['sku.quantity_manufacturer' => 0]])
            ->asArray()
            ->all()
        ;

        $sku = ArrayHelper::getColumn($models, function ($element) {
            return [$element['product_id'], $element['size_id']];
        });

        $command = Yii::$app->db
            ->createCommand()
            ->batchInsert('product_size', ['product_id', 'size_id'], $sku);
        $command->execute();
    }
}