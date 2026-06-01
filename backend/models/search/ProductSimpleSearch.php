<?php

namespace backend\models\search;

use yii\data\ActiveDataProvider;
use common\models\Product;

class ProductSimpleSearch extends Product
{
    public function rules()
    {
        return [
            [['sku'], 'string'],
        ];
    }
    
    public function formName()
    {
        return '';
    }
    
    public function search($params)
    {
        $query = Product::find();
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 100,
            ],
        ]);
        
        $this->load($params);
        
        if (!$this->validate()) {
            return $dataProvider;
        }
        
        //$query->andFilterWhere(['sku' => $this->sku]);
         $query->andFilterWhere(['like', 'sku', $this->sku]);
        
        return $dataProvider;
    }
}
