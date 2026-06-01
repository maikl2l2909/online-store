<?php

namespace frontend\models\search;

use common\enums\PriceType;
use common\models\query\ProductQuery;
use Yii;
use yii\data\ActiveDataProvider;
use common\models\Product;
use common\models\Category;
use yii\db\ActiveQuery;
use yii\db\Expression;
use common\models\Brand;
use yii\db\Query;

class ProductSearch extends Product
{
    public $price_retail_from,
           $price_retail_to,
           $price_wholesale_from,
           $price_wholesale_to,
           $price_discount_active;
    
    public $size;
    public $sizeValue;

    public $height;

    public $discount_range;
    
    public $brand_id;

    public $price_range;
    public $productSizes_ids, $productColors_ids;

    public function rules()
    {
        return [
            [['price_retail_from', 'price_retail_to', 'price_wholesale_from', 'price_wholesale_to', 'price_discount_active'], 'number'],
            [['sku'], 'string'],
            [['size', 'height'], 'safe'],
            [['price_range'], 'match', 'pattern' => '~^\d+;\d+$|^\d+;max$~'],
            ['price_range', 'filter', 'filter' => function ($value) {
                $ranges = explode(';', $value);
                if (array_search('max', $ranges)) {
                    $this->price_retail_from = $ranges[0];
                    return $value;
                };
                $this->price_retail_from = $ranges[0] ?? null;
                $this->price_retail_to = $ranges[1] ?? null;
                return $value;
            }],
            [['category_id'], 'integer'],
            [['productColors_ids', 'productSizes_ids', 'discount_range', 'brand_id'], 'each', 'rule' => ['integer']]
        ];
    }
    
    public function formName()
    {
        return '';
    }
    
    public function search(array $params, Category $category = null)
    {
        $query = $category
            ? $category->getProductsRecursive()
            : Product::find();

        if (Yii::$app->controller->id == 'site') { // тестирование оптимизации запроса, пока только для site controller
            $query
                ->from([new Expression('{{product}} USE INDEX (idxOrdersCountConversionCtr)')])
                ->active()
                ->select('{{%product}}.*')
                ->leftJoin('brand', 'product.brand_id = brand.id')
                ->leftJoin('vendor', 'product.vendor_id = vendor.id')
                ->leftJoin(['ps' => 'product_size'], 'ps.id = ( SELECT psps.id                
                                                                 FROM product_size AS psps
                                                                 where product.id = psps.product_id
                                                                 ORDER BY psps.product_id 
                                                                 limit 1
                                                               )')
                ->with('productPhotos', 'category.categoryPhotos', 'productSizes', 'videos', 'vendor')
            ;
        } else {
            $query
                ->active()
                ->select('{{%product}}.*')
                ->with('productPhotos', 'category.categoryPhotos', 'videos', 'vendor')
                ->joinWith(['brand', 'vendor', 'productSizes'])
                //->orderBy(['{{%brand}}.status' => SORT_DESC]) // у нас показываются все товары с brand.status = 1
                ->groupBy('product.id')
            ;
        }
        
        // Показывать по
        array_key_exists('per-page', $params) ? $perPage = (int)$params['per-page'] : $perPage = 48;
        
        $dataProvider = new ActiveDataProvider([
            'query'      => $query,
            'pagination' => [
                'pageSize' => $perPage,
            ],
        ]);
        
        $this->load($params);
        
        if (!$this->validate() || !$this->sizeValidate()) {
            return $dataProvider;
        }

        // джоиним таблицу, только если выбран фильр по цветам, так ускоряем выполнение запроса
        if (array_key_exists('productColors_ids', $params)) {
            $query
                ->leftJoin('product_color','product.id = product_color.product_id')
                ->andFilterWhere(['color_id' => $this->productColors_ids]);
        }

        if (array_key_exists('productSizes_ids', $params)) {
            $query
                ->andFilterWhere(['size_id' => $this->productSizes_ids]);
        }
        
        $query
            ->andFilterWhere(['like', 'sku', $this->sku])
            ->andFilterCompare('price_retail_final', '>=' . Product::convertToUsd($this->price_retail_from))
            ->andFilterCompare('price_retail_final', '<=' . Product::convertToUsd($this->price_retail_to))
            ->andFilterCompare('price_wholesale_final', '>=' . Product::convertToUsd($this->price_wholesale_from))
            ->andFilterCompare('price_wholesale_final', '<=' . Product::convertToUsd($this->price_wholesale_to))
            ->withHeight($this->height)
        ;

        if(isset($params['brand_id']) && in_array(Brand::SALE_BRAND_ID, $params['brand_id'])){
            $query->andFilterWhere([
                'or',
                ['{{%brand}}.id' => $this->brand_id],
                ['product.sale_view' => STATUS_ACTIVE]]);
        }else{
            $query->andFilterWhere(['{{%brand}}.id' => $this->brand_id]);
        }

        if (isset($params['category_id'])) {
            $query->andFilterWhere(['product.category_id' => $this->category_id]);
        }

        if (isset($params['discount_range']) && !empty($params['discount_range'])) {
            $query->andWhere(['price_discount_active' => '1']);
            $query
                ->addSelect(new Expression('[[brand.wholesale_absolute_surcharge]] AS [[brand_wholesale_absolute_surcharge]]'))
                ->addSelect(new Expression('(SELECT [[retail_relative_surcharge]] FROM [[common_surcharge]] WHERE [[id]] = 1) AS [[common_surcharge_value]]'))
            ;
            $subQuery = [];
            foreach ($this->discount_range as $range) {
                if ($range >= 0) {
                    $subQuery[] = [
                        '>=',
                        new Expression('([[price]]+[[brand.wholesale_absolute_surcharge]]) - IFNULL(([[price_discount]]+[[brand.wholesale_absolute_surcharge]]), 0)'),
                        new Expression("(([[price]]+[[brand.wholesale_absolute_surcharge]]))*$range/100")
                    ];
                } else {
                    $range = abs($range);
                    $subQuery[] = [
                        '<=',
                        new Expression('([[price]]+[[brand.wholesale_absolute_surcharge]]) - IFNULL(([[price_discount]]+[[brand.wholesale_absolute_surcharge]]), 0)'),
                        new Expression("(([[price]]+[[brand.wholesale_absolute_surcharge]]))*$range/100")
                    ];
                }
            }

            $query->andHaving(array_merge(['OR'], $subQuery));
        }

        if (isset($params['discount'])) {
            if($params['discount'] == 'active') {
                $query
                    ->andWhere(['price_discount_active' => '1']);
            }
        }
        
        return $dataProvider;
    }
    
    public function sizeValidate()
    {
        arrayize($this->size);
        
        foreach ($this->size as $size) {
            if (!ctype_digit($size)) {
                return false;
            }
        }
        
        return true;
    }
}
