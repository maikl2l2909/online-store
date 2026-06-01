<?php

namespace frontend\modules\user\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\OrderProduct;
use common\models\query\OrderProductQuery;

/**
 * OrderSearch represents the model behind the search form about `common\models\OrderProduct`.
 */
class OrderProductSearch extends OrderProduct
{
    public $orderId;
    public $brandId;
    public $productSku;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'order_id', 'product_id', 'quantity', 'payment_method'], 'integer'],
            [['variants', 'size', 'courier_status', 'orderId', 'brandId', 'productSku'], 'safe'],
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
        $query = new OrderProductQuery(OrderProduct::class);
        

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id'         => $this->id,
            'order_id'   => $this->order_id,
            'product_id' => $this->product_id,
            'quantity'   => $this->quantity,
            'variants'   => $this->variants,
            'size'       => $this->size,
            'order.id'   => $this->orderId,
            'payment_method' => $this->payment_method,
            'brand.id' => $this->brandId,
        ]);
        $query->andFilterWhere(['like', 'courier_status', $this->courier_status]);
        $query->andFilterWhere(['like', 'product.sku', $this->productSku]);

        return $dataProvider;
    }
}
