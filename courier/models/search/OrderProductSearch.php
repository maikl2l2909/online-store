<?php

namespace courier\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\OrderProduct;

/**
 * OrderProductSearch represents the model behind the search form about `common\models\OrderProduct`.
 */
class OrderProductSearch extends OrderProduct
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'order_id', 'product_id', 'quantity', 'stocked_at', 'courier_status', 'payment_method', 'status', 'vendor_status'], 'integer'],
            [['variants', 'size', 'courier_comment', 'staffed', 'vendor_comment'], 'safe'],
            [['price_retail_final', 'price_wholesale_final'], 'number'],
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
        $query = OrderProduct::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'order_id' => $this->order_id,
            'product_id' => $this->product_id,
            'quantity' => $this->quantity,
            'price_retail_final' => $this->price_retail_final,
            'price_wholesale_final' => $this->price_wholesale_final,
            'stocked_at' => $this->stocked_at,
            'courier_status' => $this->courier_status,
            'payment_method' => $this->payment_method,
            'status' => $this->status,
            'vendor_status' => $this->vendor_status,
        ]);

        $query->andFilterWhere(['like', 'variants', $this->variants])
            ->andFilterWhere(['like', 'size', $this->size])
            ->andFilterWhere(['like', 'courier_comment', $this->courier_comment])
            ->andFilterWhere(['like', 'staffed', $this->staffed])
            ->andFilterWhere(['like', 'vendor_comment', $this->vendor_comment]);

        return $dataProvider;
    }
}
