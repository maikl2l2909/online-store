<?php

namespace courier\models\search;

use common\enums\CourierStatus;
use common\models\OrderStatus;
use common\models\Vendor;
use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * VendorSearch represents the model behind the search form about `common\models\Vendor`.
 */
class VendorSearch extends Vendor
{
    public function formName()
    {
        return '';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'neighbourhood_id'], 'integer'],
            [['name'], 'string'],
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
        // $query = Vendor::find();
        
        $query = \common\models\OrderProduct::find()
            ->joinWith([
                'product' => function (\yii\db\ActiveQuery $query) {
                    $query->select([
                        '{{%product}}.id',
                        '{{%product}}.vendor_id',
                    ]);
                },
                'order' => function (\yii\db\ActiveQuery $query) {
                    $query->select([
                        '{{%order}}.id',
                        '{{%order}}.order_status_id',
                    ]);
                },
                'product.vendor',
            ])
            ->select([
                '{{%order_product}}.id',
                '{{%order_product}}.order_id',
                '{{%order_product}}.product_id',
            ])
            ->addSelect(['vendorOrderProductCount' => new \yii\db\Expression('COUNT({{%order_product}}.id)')])
            //->where(['not', ['{{%product}}.vendor_id' => null]])
            ->andWhere([
                '{{%order}}.order_status_id' => OrderStatus::COULD_BE_COLLECTED,
                /*'{{%order_product}}.courier_status' => [
                    CourierStatus::IN_PROCESSING,
                    CourierStatus::STAFFED
                ]*/
            ])
            ->groupBy('{{%vendor}}.id')
            ->orderBy('{{%vendor}}.name')
        ;
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            // 'sort'=> ['defaultOrder' => ['{{%vendor}}.name' => SORT_ASC]]
        ]);
        
        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }
        
        $query->andFilterWhere([
            '{{%vendor}}.id' => $this->id,
        ]);
        
        $query
            ->andFilterWhere(['like', '{{%vendor}}.name', $this->name])
            ->andFilterWhere(['like', '{{%vendor}}.neighbourhood_id', $this->neighbourhood_id])
        ;
        
        return $dataProvider;
    }
}
