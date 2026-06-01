<?php

namespace frontend\models\search;

use common\models\Brand;
use Yii;
use yii\data\ActiveDataProvider;
use common\models\Product;
use yii\db\Expression;

class BrandSearch extends Product
{
    public $price_retail_from,
           $price_retail_to,
           $price_wholesale_from,
           $price_wholesale_to;
    
    public $size;

    public $height;

    public $discount_range;

    public $price_range;
    
    public function rules()
    {
        return [
            [['price_retail_from', 'price_retail_to', 'price_wholesale_from', 'price_wholesale_to'], 'number'],
            [['sku'], 'string'],
            [['size', 'height'], 'safe'],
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
            [['productColors_ids', 'discount_range', 'productSizes_ids'], 'each', 'rule' => ['integer']],
        ];
    }
    
    public function formName()
    {
        return '';
    }
    
    public function search(array $params, $brandId)
    {
        $query = Product::find()
            ->active()
            ->select('{{%product}}.*')
            ->with(['productPhotos', 'brand', 'vendor', 'category.categoryPhotos', 'productColors'])
            ->joinWith(['brand', 'productColors', 'productSizes', 'vendor'])
            ->groupBy('product.id')
        ;

        if($brandId == Brand::SALE_BRAND_ID){
            $query->fromSaleBrandAndSaleView();
        }else{
            $query->fromBrand($brandId);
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
        
        $query
            ->andFilterWhere(['like', 'sku', $this->sku])
            ->andFilterWhere(['color_id' => $this->productColors_ids])
            ->andFilterWhere(['size_id' => $this->productSizes_ids])
            ->andFilterCompare('price_retail_final', '>=' . Product::convertToUsd($this->price_retail_from))
            ->andFilterCompare('price_retail_final', '<=' . Product::convertToUsd($this->price_retail_to))
            ->andFilterCompare('price_wholesale_final', '>=' . Product::convertToUsd($this->price_wholesale_from))
            ->andFilterCompare('price_wholesale_final', '<=' . Product::convertToUsd($this->price_wholesale_to))
            ->withHeight($this->height)
        ;

        if (isset($params['discount_range']) && !empty($params['discount_range'])) {
            $query->andWhere(['price_discount_active' => '1']);
            $query
                ->addSelect(new Expression('[[brand.wholesale_absolute_surcharge]] AS [[brand_wholesale_absolute_surcharge]]'))
                ->addSelect(new Expression('(SELECT [[retail_relative_surcharge]] FROM [[common_surcharge]] WHERE [[id]] = 1) AS [[common_surcharge_value]]'))
                ->joinWith('brand');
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
