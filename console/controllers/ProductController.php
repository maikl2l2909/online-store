<?php

namespace console\controllers;

use Yii;
use yii\console\Controller;
use yii\helpers\Console;
use yii\db\Query;
use common\models\Product;
use common\models\OrderProduct;
use common\models\ProductPhoto;
use yii\db\Expression;
use common\models\OrderStatus;
use common\models\ProductMetric;

class ProductController extends Controller
{
    public $brandVendor = [
        
        // brand_id    // vendor_id
        2           => 1,
        3           => 2,
        4           => 3,
        5           => 4,
        6           => 5,
        7           => 6,
        8           => 6,
        9           => 7,
        10          => 8,
        11          => 9,
        12          => 10,
        13          => 11,
        14          => 12,
        15          => 13,
        16          => 14,
        17          => 15,
        18          => 16,
        19          => 17,
        20          => 18,
        21          => 19,
        22          => 20,
        23          => 21,
        24          => 22,
        25          => 23,
        26          => 24,
        27          => 25,
        28          => 26,
        29          => 27,
        30          => 28,
        31          => 29,
        32          => 30,
        33          => 31,
        34          => 32,
        35          => 33,
        36          => 34,
        37          => 35,
        38          => 36,
        39          => 37,
        40          => 38,
        41          => 39,
    ];
    
    /**
     * @see https://trello.com/c/OBCdDL2j
     */
    public function actionGrowthAssignValues()
    {
        $start = microtime(true);
        
        ///////
        // 1 //
        ///////
        $productAllIds = (new Query)
            ->from('product')
            ->select('id')
            ->orderBy('id')
            ->column()
        ;
        
        $productIdsWithAttribute = (new Query)
            ->from('attribute_value')
            ->select('product_id')
            ->where(['attribute_id' => 2]) // Рост
            ->orderBy('product_id')
            ->column()
        ;
        
        $productIdsWithoutAttribute = array_diff($productAllIds, $productIdsWithAttribute);
        
        foreach ($productIdsWithoutAttribute as $productId) {
            Yii::$app->db->createCommand()->insert('attribute_value', [
                'product_id' => $productId,
                'attribute_id' => 2, // Рост
                'value' => 1, // 164
            ])->execute();
        }
        
        ///////
        // 2 //
        ///////
        $productAllIdsFromAxxa = (new Query)
            ->from('product')
            ->select('id')
            ->where(['vendor_id' => 2]) // AXXA
            ->orderBy('id')
            ->column()
        ;
        
        foreach ($productAllIdsFromAxxa as $productId) {
            Yii::$app->db->createCommand()->update('attribute_value', [
                'value' => 2, // 170
            ], [
                'product_id' => $productId,
                'attribute_id' => 2, // Рост
            ])->execute();
        }
        
        Console::output('Время заполнения ростовок: ' . round(microtime(true) - $start, 2) . ' сек');
    }
    
    public function actionFillVendor()
    {
        $start = microtime(true);
        
        $productWithoutVendorId = Product::find()
            ->where(['vendor_id' => null])
            ->all()
        ;
        
        foreach ($productWithoutVendorId as $product) {
            $vendorId = $this->brandVendor[$product->brand_id] ?? null;
            
            if (!$vendorId) {
                continue;
            }
            
            $product->updateAttributes([
                'vendor_id' => $vendorId,
            ]);
        }
        
        Console::output('Время добавления vendor_id: ' . round(microtime(true) - $start, 2) . ' сек');
    }
    
    public function actionFillFinalPrices()
    {
        $start = microtime(true);
        
        $products = Product::find()->each();
        
        foreach ($products as $product) {
            $price = $product->getStartPrice();
            $priceRetailFinal = $product->calculatePriceRetailFinal($price);
            $priceWholesaleFinal = $product->calculatePriceWholesaleFinal($price);
            
            $product->updateAttributes([
                'price_retail_final' => $priceRetailFinal,
                'price_wholesale_final' => $priceWholesaleFinal,
            ]);
        }
        
        Console::output('Время заполнения товаров финальными ценами: ' . round(microtime(true) - $start, 2) . ' сек');
    }
    
    public function actionFillOrderPrices()
    {
        $start = microtime(true);
        
        $orderProducts = OrderProduct::find()->all();
        
        foreach ($orderProducts as $orderProduct) {
            $product = Product::findOne($orderProduct->product_id);
            
            $orderProduct->price_retail_final = $product->price_retail_final;
            $orderProduct->price_wholesale_final = $product->price_wholesale_final;
            $orderProduct->save();
        }
        
        Console::output('Время заполнения товаров из заказа финальными ценами: ' . round(microtime(true) - $start, 2) . ' сек');
    }

    // Заполняем значения ширины и высоты фотографий
    public function actionFillPhotoParams ($limit = 0, $offset = 0) {

        $start = microtime(true);

        if ($limit == 0) {
            $photos = ProductPhoto::find()->all();
        } else {
            $photos = ProductPhoto::find()->limit($limit)->offset($offset)->all();
        }

        foreach ($photos as $photo) {

            $imageParams = @getimagesize($photo->base_url . '/' . $photo->path);
            $photo->image_width = $imageParams[0];
            $photo->image_height = $imageParams[1];
            $photo->updateAttributes(['image_width', 'image_height']);
        }

        Console::output('Время заполнения фотографий продукта их размерами: ' . round(microtime(true) - $start, 2) . ' сек');
    }
        
    /**
     * @todo Запускать каждый день после 00:00:00
     */
    public function actionUpdateMetrics()
    {
        $start = microtime(true);
        
        $transaction = Yii::$app->db->beginTransaction();
        
        try {
            // Переносим все [[impressions]] и [[transitions]] из {{%product}}
            // в {{%product_metric}}. Дата фиксируется вчерашняя, значит Cron
            // нужно вызывать после 00:00:00. Для правильной фиксации времени
            // должно быть синхронизировано время MySQL и сервера.
            ProductMetric::moveMetrics();

            // Обнуляем все метрики (impressions, transitions, ctr, conversion) из
            // таблицы {{%product}}. Дальше CTR и конверсию пересчитавем из таблицы
            // {{%product_metric}} по нужным интервалам времени.
            ProductMetric::resetMetrics();
            
            // Пересчитываем CTR за последние 2 недели
            ProductMetric::recalculateCtr();
            
            // Пересчитываем конверсию за последнии 2 недели
            ProductMetric::recalculateConversion();
            
            // Пересчитываем количество заказов за последниие 2 недели
            ProductMetric::recalculateOrdersCount();
            
            $transaction->commit();
            
            Console::output('Время ежедневного обновления метрик товаров (CTR, конверсии, количества заказов): ' . round(microtime(true) - $start, 2) . ' сек');
        } catch (\Throwable $e) {
            $transaction->rollBack();
            
            throw $e;
        }
    }
    
    public function actionNormalizeOrderProductQuantity () {
        // разделяем order_product с quantity > 1 на одиночные order_product

        $orderProducts = OrderProduct::find()->where(['>', 'quantity', 1])->all();

        foreach ($orderProducts as $orderProduct) {
            $cloneOrderProduct = clone $orderProduct;

            for ($i = 0; $i < $orderProduct->quantity; $i++) {
                $cloneOrderProduct->isNewRecord = true;
                $cloneOrderProduct->id = null;
                $cloneOrderProduct->quantity = 1;
                $cloneOrderProduct->save();
            }

            $orderProduct->delete();
         }
    }

    public function actionFillDescription()
    {
        Product::updateAll(['description' => new \yii\db\Expression('name')], [
            'product.description' => ' ',
            'product.status' => STATUS_ACTIVE,
        ]);
    }


    public function actionParseVendorCode() {
        //распарсить артикул. прим. "6257-синий-с-красным" на артикул:6257, цвет:синий-с-красным бренд Golden Valley

        $products = Product::find()
            ->where([
                'brand_id' => 43, // Golden Valley
            ])
            ->andWhere(['NOT REGEXP', 'sku', '^[^0-9]*([0-9]*)$'])
            ->all();

        foreach ($products as $product) {
            $match = explode('-', $product->sku);
            $newSku = trim($match[0]);
            unset($match[0]);
            $product->updateAttributes([
                'sku' => $newSku,
                'manufacturer_color' => implode('-', $match),
            ]);
        }
    }

    public function actionFillFictitiousPricePandaAndTeffiStyleBrands()
    {
        // product/fill-fictitious-price-panda-and-teffi-style-brands
        $brandsIds = [
            'teffi' => 12,
            'panda' => 118,
        ];

        $brandsIdsString = implode(',', $brandsIds);

        Yii::$app->db
            ->createCommand("
                    UPDATE `product`
                    LEFT JOIN (
                        SELECT 
                            `product`.id as product_id,
                            @priceRetailFinal := `product`.`price`,
                            @priceRetailFinal := @priceRetailFinal + `brand`.`wholesale_absolute_surcharge`, 
                            @priceRetailFinal := IF(`brand`.retail_surcharge_status = 1, @priceRetailFinal + `brand`.retail_absolute_surcharge, @priceRetailFinal),
                            @priceRetailFinal := IF(
                                `brand`.retail_relative_surcharge is not null,
                                IF(`brand`.retail_surcharge_status = 2, @priceRetailFinal * (`brand`.retail_relative_surcharge / 100 + 1), @priceRetailFinal),
                                IF(`common_surcharge`.retail_surcharge_status = 2, @priceRetailFinal * (`common_surcharge`.retail_relative_surcharge / 100 + 1), @priceRetailFinal)
                            ), 
                            @priceRetailFinal as priceRetailFinal
                        FROM `product`
                        LEFT JOIN `brand` ON `product`.`brand_id` = `brand`.`id`
                        LEFT JOIN `common_surcharge` ON 1
                    ) as newPriceTable ON `product`.`id` = newPriceTable.product_id
                    SET `product`.`fictitious_price` = (newPriceTable.priceRetailFinal * 1.54) 
                    WHERE `product`.`brand_id` IN ($brandsIdsString)
                ")
            ->execute() // 1.54 - фиктивная цена товара на 54% больше обычной, чтобы реальная цена получилась на 35% меньше
        ;
    }
}