<?php

namespace backend\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Sku;

/**
 * SkuSearch represents the model behind the search form of `common\models\Sku`.
 */
class SkuSearch extends Sku
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['barcode', 'vendor_code', 'manufacturer_color', 'manufacturer_price'], 'safe'],
            [['product_id', 'size_id', 'quantity_in_stock', 'quantity_manufacturer', 'brand_id'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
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
        $query = Sku::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'product_id' => $this->product_id,
            'size_id' => $this->size_id,
            'quantity_in_stock' => $this->quantity_in_stock,
            'quantity_manufacturer' => $this->quantity_manufacturer,
            'brand_id' => $this->brand_id,
            'manufacturer_price' => $this->manufacturer_price,
        ]);

        $query->andFilterWhere(['like', 'barcode', $this->barcode])
            ->andFilterWhere(['like', 'vendor_code', $this->vendor_code])
            ->andFilterWhere(['like', 'manufacturer_color', $this->manufacturer_color]);

        return $dataProvider;
    }
}
