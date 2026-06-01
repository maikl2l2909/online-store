<?php

namespace backend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Product;
use yii\db\Expression;

/**
 * ProductSearch represents the model behind the search form about `common\models\Product`.
 */
class ProductSearch extends Product
{
    public $createdSince;
    
    /**
     * @var string $createdAtRange
     * @var int $createdAtStart
     * @var int $createdAtEnd
     */
    public
        $createdAtRange,
        $createdAtStart,
        $createdAtEnd;
    
    /**
     * @var string $updatedAtRange
     * @var int $updatedAtStart
     * @var int $updatedAtEnd
     */
    public
        $updatedAtRange,
        $updatedAtStart,
        $updatedAtEnd;

    /**
     * @var int $$productType
     */
    public $productType;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['category_id', 'brand_id', 'vendor_id', 'createdSince', 'score', 'created_at', 'productType'], 'integer'],
            [['price', 'price_discount'], 'number'],
            [['price_discount_active', 'status', 'under_order_status'], 'boolean'],
            [['sku', 'name', 'comment', 'manufacturer_color'], 'string'],
            [['renouncement_coefficient'], 'number'],
            [['productColors_ids'], 'each', 'rule' => ['integer']],
            [['createdAtRange', 'updatedAtRange'], 'match', 'pattern' => '/^.+\s\-\s.+$/'],
        ];
    }
    
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \kartik\daterange\DateRangeBehavior::className(),
                'attribute' => 'createdAtRange',
                'dateStartAttribute' => 'createdAtStart',
                'dateEndAttribute' => 'createdAtEnd',
            ],
            [
                'class' => \kartik\daterange\DateRangeBehavior::className(),
                'attribute' => 'updatedAtRange',
                'dateStartAttribute' => 'updatedAtStart',
                'dateEndAttribute' => 'updatedAtEnd',
            ],
            [
                'class' => \voskobovich\linker\LinkerBehavior::class,
                'relations' => [
                    'productColors_ids' => 'productColors',
                ],
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = self::find()
            ->activeOrInactive()
            ->with('productPhotos', 'brand', 'productSizes')
            ->joinWith(['productColors', 'category.productType', 'productPhotos'])
            ->groupBy('product.id')
        ;
        
        $sortSkuAsc = new Expression('`sku` + 0 ASC');
        $sortSkuDesc = new Expression('`sku` + 0 DESC');

        if (isset($params['per-page'])) {
            $sizePage = $params['per-page'];
        } else {
            $sizePage = 100;
        }
        // add conditions that should always apply here
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'forcePageParam' => false,
                'pageSizeParam' => false,
                'pageSize' => $sizePage,
            ],
            'sort' => [
                'defaultOrder' => [
//                    'sku' => $sortSkuAsc,
                    
                    /** @see https://trello.com/c/2MTrFKTL */
                    'product.created_at' => SORT_DESC,
                ],
                'attributes' => [
                    'sku' => [
                        'asc' => $sortSkuAsc,
                        'desc' => $sortSkuDesc,
                    ],
                    
                    // other fields
                    'category_id',
                    'brand_id',
                    'vendor_id',
                    'name',
                    'price',
                    'price_discount',
                    'price_discount_active',
                    'status',
                    'comment',
                    'score',
                    'renouncement_coefficient',
                    'product.created_at',
                    'updated_at',
                    'under_order_status',
                ],
            ],
        ]);
        
        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }
        
        // grid filtering conditions
        $query->andFilterWhere([
            'category_id' => $this->category_id,
            'color_id' => $this->productColors_ids,
            'product_type.id' => $this->productType,
            'product.brand_id' => $this->brand_id,
            'vendor_id' => $this->vendor_id,
            'name' => $this->name,
            'price' => $this->price,
            'price_discount' => $this->price_discount,
            'price_discount_active' => $this->price_discount_active,
            'product.status' => $this->status,
            'score' => $this->score,
            'under_order_status' => $this->under_order_status
        ]);
        
        $query
            ->andFilterWhere(['like', 'sku', $this->sku])
            ->andFilterWhere(['like', 'manufacturer_color', $this->manufacturer_color])
            ->andFilterWhere(['like', 'comment', $this->comment])
            ->andFilterWhere(['>=', 'created_at', $this->createdSince])
            ->andFilterWhere(['>=', 'renouncement_coefficient', $this->renouncement_coefficient])
        ;
        
        if ($this->createdAtStart && $this->createdAtEnd) {
            $query
                ->andFilterWhere(['>=', 'created_at', $this->createdAtStart])
                ->andFilterWhere(['<=', 'created_at', \Carbon\Carbon::createFromTimestamp($this->createdAtEnd)->endOfDay()->format('U')])
            ;
        }
        
        if ($this->updatedAtStart && $this->updatedAtEnd) {
            $query
                ->andFilterWhere(['>=', 'product.updated_at', $this->updatedAtStart])
                ->andFilterWhere(['<=', 'product.updated_at', \Carbon\Carbon::createFromTimestamp($this->updatedAtEnd)->endOfDay()->format('U')])
            ;
        }

        
        return $dataProvider;
    }
}
