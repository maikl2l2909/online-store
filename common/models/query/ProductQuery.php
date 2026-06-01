<?php

namespace common\models\query;

use common\models\Attribute;
use common\models\Brand;
use yii\db\Expression;

/**
 * This is the ActiveQuery class for [[\common\models\Product]].
 *
 * @see \common\models\Product
 */
class ProductQuery extends \yii\db\ActiveQuery
{
    public function active()
    {
        return $this->andWhere(['product.status' => STATUS_ACTIVE]);
    }
    
    public function activeOrInactive()
    {
        $activeAndInactive = [STATUS_INACTIVE, STATUS_ACTIVE];
        
        return $this->andWhere(['in', 'product.status', $activeAndInactive]);
    }

    public function fromCategory($categoryIds)
    {
        return $this->andWhere(['product.category_id' => $categoryIds]);
    }
    
    public function fromBrand($brandId)
    {
        return $this->andWhere(['product.brand_id' => $brandId]);
    }

    public function fromSaleBrandAndSaleView()
    {
        return $this->andWhere([
            'or',
            ['product.brand_id' => Brand::SALE_BRAND_ID],
            ['product.sale_view' => STATUS_ACTIVE],
            ]);
    }
    
    public function withSizeOnly()
    {
        return $this
            ->joinWith('sizes')
            ->select(['{{%product}}.*', 'sizeCount' => new Expression('COUNT({{%product_size}}.id)')])
            ->having(['>=', 'sizeCount', 1])
            ->groupBy('{{%product}}.id')
            ;
    }

    public function isNotNull($fieldName)
    {
        return $this
            ->andWhere(new Expression($fieldName . ' IS NOT NULL'));
    }
    
    public function fetchSizes($fieldValue = '{{%size}}.value')
    {
        return $this
            ->joinWith('sizes.size')
            ->select($fieldValue)
            ->distinct($fieldValue)
            ->orderBy($fieldValue)
            ->isNotNull($fieldValue)
        ;
    }
    public function random($limit)
    {
        $rand = new Expression('RAND()');

        return $this
            ->orderBy($rand)
            ->limit($limit);
    }

    public function inStock () {
        return $this
            ->leftJoin('category', 'product.category_id = category.id')
            ->andWhere(['brand.status' => STATUS_ACTIVE])
            ->andWhere(['vendor.status' => STATUS_ACTIVE])
            ->andWhere([
                'or',
                ['not', ['size_id' => null]],
                ['in', 'category.product_type_id', \common\models\ProductType::getNotClothesTypes()]
            ])
        ;
    }
    
    /**
     * Выбирает товары по размерам
     * 
     * @param int|array $sizes
     * 
     * @return ProductQuery
     */
    public function withSizes($sizes = null)
    {
        arrayize($sizes);
        
        if ($sizes) {
            return $this
                ->joinWith('sizes.size')
                ->andWhere(['{{%size}}.value' => $sizes])
                ->groupBy('{{%product}}.id')
            ;
        }
        
        return $this;
    }

    /**
     * Выбирает товары по росту
     *
     * @param int|array $height
     *
     * @return ProductQuery
     */
    public function withHeight($height = null)
    {
        arrayize($height);

        if ($height) {
            return $this
                //->joinWith(['attributeValues.attributeOptions'])
                ->leftJoin('attribute_value', 'product.id = attribute_value.product_id AND attribute_value.attribute_id = ' . Attribute::HEIGHT)
                ->leftJoin('attribute_options', 'attribute_value.value = attribute_options.id')
                ->andWhere(['{{%attribute_options}}.value' => $height])
                //->groupBy('{{%product}}.id')
                ;
        }

        return $this;
    }
    
    /**
     * @inheritdoc
     * @return \common\models\Product[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\Product|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    /**
     * @param $productId
     * @return ProductQuery
     * получение похожих товаров для карточки товара
     */
    public function fromRelatedProduct($productId)
    {
        return $this
            ->distinct()
            ->joinWith(['productSizes', 'brand', 'vendor'])
            ->with(['productPhotos'])
            ->andWhere(['not', [ 'product.id' => $productId]])
            ->active()
            ->inStock()
            ->orderBy(['created_at' => SORT_DESC]);
    }
}
