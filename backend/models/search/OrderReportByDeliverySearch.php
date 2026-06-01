<?php

namespace backend\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Order;
use yii\db\Expression;
use common\enums\PriceType;
use common\models\query\OrderProductQuery;

/**
 * OrderSearch represents the model behind the search form about `common\models\Order`.
 */
class OrderReportByDeliverySearch extends Order
{
    /**
     * @var string $startDate Дата начала периода в формате Y-m-d
     * @var string $endDate   Дата окончания периода в формате Y-m-d
     */
    public
        $startDate,
        $endDate
    ;

    public $orderCount;
    public $averageCheck;
    public $averageOrderProduct;
    public $deliveryCountry;

    /**
     * @inheritdoc
     */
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
            [['delivery_id', 'productCount', 'orderCount', 'deliveryCountry'], 'integer'],
            [['averageCheck', 'orderCost', 'averageOrderProduct'], 'number'],

            [['startDate'], 'required', 'message' => 'Укажите дату начала периода'],
            [['endDate'], 'required', 'message' => 'Укажите дату окончания периода'],
            [['startDate', 'endDate'], 'date', 'format' => 'php:Y-m-d'],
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
    public function search($params, $startDate, $endDate)
    {
        $this->startDate = (new \DateTime($startDate));
        $this->endDate = (new \DateTime($endDate));

        $query = Order::find()
            ->joinWith(['orderProducts' => function (OrderProductQuery $query) {
                // для связи orderProducts уберём {{%order_product}}.status = 1
                // чтобы выбрать заказы без товаров, т. е. все товары к заказу
                // (это нужно для отображения всех заказов, т. к. заказы без товаров
                // не отображаются)
                $query->where = null;
                $query->notHiddenWithEmptyProduct();
            }, 'orderProducts.product', 'delivery'], false)
            ->select([
                'productCount' => new Expression('COUNT({{%order_product}}.id)'),
                'orderCount' => new Expression('COUNT(DISTINCT{{%order}}.id)'),
                'orderCost' => new Expression("SUM(IF({{%order}}.price_type = " . PriceType::RETAIL . ", {{%order_product}}.price_retail_final, {{%order_product}}.price_wholesale_final))"),
                'delivery.id AS delivery_id',
                'delivery.country AS deliveryCountry',
                'averageCheck' => new Expression("(SUM(IF(`order`.price_type = 1, `order_product`.price_retail_final, `order_product`.price_wholesale_final)) /  COUNT( DISTINCT order.id))"),
                'averageOrderProduct' => new Expression("(COUNT(`order_product`.id) / COUNT(DISTINCT `order`.id))"),
            ])
            ->where([
                'between',
                'order.created_at',
                $this->startDate->format('U'),
                $this->endDate->setTime(23,59,59)->format('U'),
            ])
            ->groupBy('{{%delivery}}.id')
        ;

        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=> [
                'defaultOrder' => [
                    'deliveryCountry' => SORT_ASC,
                ],
                'attributes' => [
                    'averageCheck',
                    'orderCost',
                    'orderCount',
                    'deliveryCountry',
                    'delivery_id',
                    'averageOrderProduct',
                ],
            ],
        ]);

        $this->startDate = $this->startDate->format('Y-m-d');
        $this->endDate = $this->endDate->format('Y-m-d');
        
        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        
        $query->andFilterWhere([
            '{{%delivery}}.id' => $this->delivery_id,
        ]);
        
        $query
            ->andFilterHaving(['productCount' => $this->productCount])
            ->andFilterHaving(['deliveryCountry' => $this->deliveryCountry])
            ->andFilterHaving(['orderCost' => $this->orderCost])
        ;

        return $dataProvider;
    }
}
