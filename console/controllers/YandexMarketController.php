<?php

namespace console\controllers;

use Bukashk0zzz\YmlGenerator\Settings;
use Bukashk0zzz\YmlGenerator\Generator;
use Bukashk0zzz\YmlGenerator\Model\ShopInfo;
use Bukashk0zzz\YmlGenerator\Model\Category;
use Bukashk0zzz\YmlGenerator\Model\Currency;
use Bukashk0zzz\YmlGenerator\Model\Delivery;
use Bukashk0zzz\YmlGenerator\Model\Offer\OfferSimple;
use Bukashk0zzz\YmlGenerator\Model\Offer\OfferParam;
use Yii;

class YandexMarketController extends \yii\console\Controller
{
    public function actionGenerateYmlCatalog($currencyCode = 'RUR', $catalogName = 'YandexMarketCatalog')
    {
        # /options
        $filename = \Yii::getAlias("@frontend/web/{$catalogName}.xml");
        $zipFilename = \Yii::getAlias("@frontend/web/{$catalogName}.gz");
        $categoriesSlugs = $this->getCategoriesSlugs();
        $usdRate = $this->getCurrencyRate($currencyCode);
        # ./options
        
        $settings = (new Settings)
            ->setOutputFile($filename)
            ->setEncoding('utf-8')
        ;
        
        $shopInfo = (new ShopInfo)
            ->setName('Модная мода')
            ->setCompany('ИП Кулич Екатерина Евгеньевна')
            ->setUrl('https://modnayamoda.by/')
        ;
        
        $currencies = [];
        
        $currencies[] = (new Currency)
            ->setId($currencyCode)
            ->setRate(1)
        ;
        
        $currencies[] = (new Currency)
            ->setId('USD')
            ->setRate($usdRate)
        ;
        
        $categories = [];
        
        foreach ($this->getCategories() as $category) {
            $categories[] = (new Category)
                ->setId($category['id'])
                ->setParentId($category['parent_id'])
                ->setName($category['name'])
            ;
        }
        
        $offers = [];
        
        foreach ($this->getProducts() as $product) {
            $offers[] = (new OfferSimple)
                ->setAvailable(true)
                ->setDelivery(false)
                ->setId($product['uniqueId'])
                ->setName(sprintf('%s %s %s', $product['typeName'], $product['brandName'], $product['sku']))
                ->setVendor($product['brandName'])
                ->setUrl(sprintf('https://modnayamoda.by/%s/%s?utm_source=market.yandex.ru&amp;utm_term=%s', $categoriesSlugs[$product['categoryId']], $product['slug'], $product['uniqueId']))
                ->setPrice(round($product['price'] * $usdRate, 2))
                ->setCurrencyId($currencyCode)
                ->setCategoryId($product['categoryId'])
                ->addPicture($product['photo'])
                ->setDescription($product['description'] ?: null)
                ->addParam(
                    (new OfferParam)
                        ->setName('Пол')
                        ->setValue('Женский')
                )
                ->addParam(
                    (new OfferParam)
                        ->setName('Возраст')
                        ->setValue('Взрослый')
                )
                ->addParam(
                    (new OfferParam)
                        ->setName('Цвет')
                        ->setValue($product['colorName'])
                )
                ->addParam(
                    (new OfferParam)
                        ->setName('Размер')
                        ->setUnit('RU')
                        ->setValue($product['sizeValue'])
                )
                ->setGroupId($product['id']);
        }
        
        $deliveries = [];
        
        /**
         * @see https://yandex.ru/support/partnermarket/elements/delivery-options.html
         */
        if ('RUR' === $currencyCode) {
            $deliveries[] = (new Delivery)
                ->setCost(450)
                ->setDays('')
            ;
        }
        
        # /generate .yml
        (new Generator($settings))->generate(
            $shopInfo,
            $currencies,
            $categories,
            $offers,
            $deliveries
        );
        # ./generate .yml
        
        # /generate .zip
        $zipFile = new \PhpZip\ZipFile();
        $zipFile->addFile($filename)->saveAsFile($zipFilename)->close();
        # ./generate .zip
        
        \yii\helpers\Console::output("Затрачено времени на генерацию {$catalogName}.xml: "
            . round(microtime(true) - $_SERVER['REQUEST_TIME_FLOAT'], 2)
            . ' сек');
    }
    
    /**
     * @param string $currencyCode Трёхбуквенный код валюты ISO 4217: RUB, BYN, ...
     * 
     * @return float
     */
    private function getCurrencyRate($currencyCode)
    {
        return (new \yii\db\Query)
            ->from('exchange_rates')
            ->select('value')
            ->where([
                'code' => str_replace(['RUR', 'BYR'], ['RUB', 'BYN'], $currencyCode),
            ])
            ->scalar()
        ;
    }
    
    private function getCategories()
    {
        return (new \yii\db\Query)
            ->from('category')
            ->select(['id', 'parent_id', 'name'])
            ->where(['status' => 1])
            ->orderBy('parent_id')
            ->all()
        ;
    }
    
    private function getCategoriesSlugs()
    {
        $categories = \common\models\Category::find()->all();
        
        $categoriesSlugs = [];
        
        foreach ($categories as $category) {
            $categoriesSlugs[$category->id] = $category->getPath();
        }
        
        return $categoriesSlugs;
    }
    
    /**
     * @return \yii\db\BatchQueryResult
     */
    private function getProducts()
    {
        $photoSubQuery = <<<SQL
(
    SELECT CONCAT(base_url, '/', path)
    FROM product_photo
    WHERE product_id = product.id
    LIMIT 1
)
SQL;
        
        return (new \yii\db\Query)
            ->from('product')
            ->select([
                'id' => 'product.id',
                'uniqueId' => new \yii\db\Expression('CONCAT(product.id, color.id, size.id)'),
                'categoryId' => 'category.id',
                'typeName' => 'product_type.name',
                'brandName' => 'brand.name',
                'sku' => 'product.sku',
                'slug' => 'product.slug',
                'price' => 'product.price_retail_final',
                'colorName' => 'color.name',
                'sizeValue' => 'size.value',
                'photo' => new \yii\db\Expression($photoSubQuery),
                'description' => 'product.description',
            ])
            ->leftJoin('category', 'category.id = product.category_id')
            ->leftJoin('product_type', 'product_type.id = category.product_type_id')
            ->leftJoin('brand', 'brand.id = product.brand_id')
            ->leftJoin('
              (SELECT product_color.*
                FROM product_color
                GROUP BY product_color.product_id) as product_color
            ', 'product_color.product_id = product.id')
            ->leftJoin('color', 'color.id = product_color.color_id')
            ->leftJoin('product_size', 'product_size.product_id = product.id')
            ->leftJoin('size', 'size.id = product_size.size_id')
            ->where(['product.status' => STATUS_ACTIVE])
            ->andWhere(['not', ['color.name' => null]])
            ->andWhere(['not', ['size.value' => null]])
            ->andWhere(['brand.status' => STATUS_ACTIVE])
            ->andWhere(['category.status' => STATUS_ACTIVE])
            //->groupBy('color.id') // -> see https://trello.com/c/AoL3BmyY
            ->each();
    }
}
