<?php

namespace console\controllers;

use common\models\Product;
use yii\console\Controller;
use yii\helpers\Console;
use common\models\Brand;

class BrandController extends Controller
{
    public function actionUpdateRetailRelativeSurcharge()
    {
        $start = microtime(true);
        
        $transaction = \Yii::$app->db->beginTransaction();
        
        try {
            $brands = Brand::findAll([
                'retail_relative_surcharge' => 35,
            ]);
            
            foreach ($brands as $brand) {
                $brand->retail_relative_surcharge = null;
                $brand->save();
            }
            
            $transaction->commit();
        } catch (\Throwable $e) {
            $transaction->rollBack();
            
            throw $e;
        }
        
        Console::output('Время обновления относительной надбавки для розницы: ' . round(microtime(true) - $start, 2) . ' сек');
    }

    // функция для пересчёта финальной цены бренда Golden Valley
    public function actionChangePriceFinal ()
    {
        $start = microtime(true);

        $products = Product::find()->active()->where(['brand_id' => 43])->all();

        foreach ($products as $product) {
            $product->price_discount = $product->price - 5;
            $product->save();
        }

        Console::output('Время пересчёта цены со скидкой: ' . round(microtime(true) - $start, 2) . ' сек');
    }
}
