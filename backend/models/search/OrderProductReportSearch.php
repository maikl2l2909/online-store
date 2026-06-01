<?php

namespace backend\models\search;

use yii\data\ActiveDataProvider;
use common\models\OrderProduct;

class OrderProductReportSearch extends OrderProduct
{
    /**
     * @var int $orderCreatedAt
     * @var string $productVendorName
     * @var int $productShortName
     */
    public $orderCreatedAt,
           $productVendorName,
           $productShortName;
    
    public function rules()
    {
        return [
            [['order_id', 'stocked_at', 'orderCreatedAt', 'courier_status'], 'integer'],
            [['productVendorName', 'productShortName'], 'string'],
        ];
    }
    
    public function search($params)
    {
        $query = OrderProduct::find()
            ->joinWith(['order', 'product', 'product.vendor'])
            ->groupBy('{{%order_product}}.id')
        ;
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'order_id' => SORT_DESC,
                ],
                'attributes' => [
                    'order_id',
                    'stocked_at',
                    'orderCreatedAt',
                    'productVendorName',
                    'productShortName',
                ],
            ],
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }
        
        $query->andFilterWhere([
            'order_id' => $this->order_id,
            'stocked_at' => $this->stocked_at,
            'courier_status' => $this->courier_status,
            '{{%order}}.created_at' => $this->orderCreatedAt,
            '{{%product}}.sku' => $this->productShortName,
        ]);
        
        $query->andFilterWhere(['like', '{{%vendor}}.name', $this->productVendorName]);

        return $dataProvider;
    }
}
