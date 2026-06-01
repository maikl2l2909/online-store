<?php

namespace backend\models\search;

class WebsiteReviewSearch extends \common\models\WebsiteReview
{
    public function rules()
    {
        return [
            [['id', 'created_at'], 'integer'],
            [['name', 'phone', 'content'], 'string'],
            [['active'], 'boolean'],
        ];
    }
    
    public function search($params)
    {
        $query = \common\models\WebsiteReview::find()
            //->orderBy(['id' => SORT_DESC])
        ;
        
        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'created_at' => SORT_DESC,
                ]
            ],
        ]);
        
        $this->load($params);
        
        if (!$this->validate()) {
            return $dataProvider;
        }
        
        $query->andFilterWhere([
            'id' => $this->id,
            'active' => $this->active,
            'created_at' => $this->created_at,
        ]);

        $query
            ->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'content', $this->content])
        ;
        
        return $dataProvider;
    }
}
