<?php

namespace frontend\modules\user\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Order;
use yii\db\Expression;

/**
 * OrderSearch represents the model behind the search form about `common\models\Order`.
 */
class OrderSearch extends Order
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'created_at', 'order_status_id', 'payment_id', 'delivery_id', 'totalCost'], 'integer'],
            [['name', 'address', 'email', 'phone', 'comment'], 'safe'],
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
        $query = Order::find()
            ->joinWith(['orderProducts'])
            // лучше через контроллер было бы прокидывать Yii::$app->user->id
            ->where(['user_id' => Yii::$app->user->id])
            ->select([
            '{{%order}}.*',
            'totalCost' => new Expression("SUM(IF({{%order}}.price_type = 1, {{%order_product}}.price_retail_final, {{%order_product}}.price_wholesale_final)) * {{%order}}.currency_rate + IFNULL({{%order}}.delivery_cost, 0)"),
        ])
            ->groupBy('{{%order}}.id')
        ;

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=> ['defaultOrder' => ['id' => SORT_DESC]]
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'created_at' => $this->created_at,
            'order_status_id' => $this->order_status_id,
            'payment_id' => $this->payment_id,
            'delivery_id' => $this->delivery_id,
        ]);

        $query->andFilterWhere(['like', 'phone', $this->phone])
            ->andFilterWhere(['like', 'address', $this->address])
            ->andFilterWhere(['like', 'email', $this->email])
            ->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'comment', $this->comment]);

        return $dataProvider;
    }
}
