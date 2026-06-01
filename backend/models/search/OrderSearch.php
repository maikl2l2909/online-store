<?php

namespace backend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Order;
use yii\db\Expression;
use common\enums\PriceType;
use Carbon\Carbon;
use common\models\query\OrderProductQuery;
use kartik\daterange\DateRangeBehavior;

/**
 * OrderSearch represents the model behind the search form about `common\models\Order`.
 */
class OrderSearch extends Order
{
    /**
     * @var bool $payment_date_only_empty
     * @var bool $payment_date_not_empty
     * @var bool $money_available_only_empty
     * @var bool $money_available_not_empty
     */
    public $payment_date_only_empty,
           $payment_date_not_empty,
           $money_available_only_empty,
           $money_available_not_empty,
           $turnoverDays_only_empty,
           $turnoverDays_not_empty;
    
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
            [['id', 'created_at', 'order_status_id', 'payment_id', 'delivery_id', 'productCount', 'transport_company_id', 'deliveryMethod', 'paymentMethod'], 'integer'],
            [['orderPrimeCost', 'orderCost', 'delivery_cost_total', 'delivery_cost', 'delivery_cost_us', 'delivery_cost_ru', 'delivery_cost_by'], 'number'],
            [['id', 'created_at', 'order_status_id', 'payment_id', 'manager_id', 'delivery_id', 'productCount', 'deliveryMethod', 'paymentMethod'], 'integer'],
            [['orderPrimeCost', 'orderCost', 'delivery_cost_total', 'delivery_cost_us', 'delivery_cost_ru', 'delivery_cost_by', 'totalCost'], 'number'],
            [['sentAtDatePickerField', 'payment_date', 'money_available'], 'filter', 'filter' => [$this, 'filterDatePickerField']],
            [['name', 'address', 'phone', 'comment', 'orderStatusType'], 'safe'],
            [['email'], 'email'],
            [['payment_date_only_empty', 'payment_date_not_empty', 'money_available_only_empty', 'money_available_not_empty', 'turnoverDays_only_empty', 'turnoverDays_not_empty'], 'boolean'],
            
            // turnover days columns
            [['turnoverDays'], 'integer'],
            
            [['sentAtDateRange', 'payedAtDateRange'], 'match', 'pattern' => '/^.+\s\-\s.+$/'],
            [['track_code'], 'string']
        ];
    }
    
    public function behaviors()
    {
        return [
            [
                'class' => DateRangeBehavior::className(),
                'attribute' => 'sentAtDateRange',
                'dateStartAttribute' => 'startSentAtDateRange',
                'dateEndAttribute' => 'endSentAtDateRange',
            ],
            [
                'class' => DateRangeBehavior::className(),
                'attribute' => 'payedAtDateRange',
                'dateStartAttribute' => 'startPayedAtDateRange',
                'dateEndAttribute' => 'endPayedAtDateRange',
            ],
        ];
    }
    
    /**
     * Преобразует Y-m-d в UNIX timestamp
     * 
     * @param $date
     * 
     * @return int|null
     */
    public function filterDatePickerField($date)
    {
        if ($timestamp = strtotime($date)) {
            return $timestamp;
        }
        
        return null;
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
     * @param Carbon|null $startDate
     * @param Carbon|null $endDate
     *
     * @return ActiveDataProvider
     */
    public function search($params, Carbon $startDate = null, Carbon $endDate = null)
    {
        $query = Order::find()
            ->joinWith(['orderProducts' => function (OrderProductQuery $query) {
                // для связи orderProducts уберём {{%order_product}}.status = 1
                // чтобы выбрать заказы без товаров, т. е. все товары к заказу
                // (это нужно для отображения всех заказов, т. к. заказы без товаров
                // не отображаются)
                $query->where = null;
                $query->notHiddenWithEmptyProduct();
            }, 'orderProducts.product', 'delivery', 'payment', 'orderStatus'], false)
            ->select([
                '{{%order}}.*',
                'productCount' => new Expression('COUNT({{%order_product}}.id)'),
                'sentAtDatePickerField' => new Expression("UNIX_TIMESTAMP(DATE(FROM_UNIXTIME({{%order}}.sent_at)))"),
                'orderPrimeCost' => new Expression("SUM(IF({{%order_product}}.price_discount_active = 1, {{%order_product}}.price_discount, {{%order_product}}.price))"),
                'orderCost' => new Expression("SUM(IF({{%order}}.price_type = " . PriceType::RETAIL . ", {{%order_product}}.price_retail_final, {{%order_product}}.price_wholesale_final))"),
                'deliveryCost' => new Expression("{{%order}}.delivery_cost / {{%order}}.currency_rate"),
                'deliveryMethod' => new Expression("{{%delivery}}.id"),
                'paymentMethod' => new Expression("{{%payment}}.id"),
                'orderStatusType' => new Expression("{{%order_status}}.id"),
                'paymentDate' => new Expression("UNIX_TIMESTAMP(DATE(FROM_UNIXTIME({{%order}}.payment_date)))"),
                'moneyAvailable' => new Expression("UNIX_TIMESTAMP(DATE(FROM_UNIXTIME({{%order}}.money_available)))"),
                'totalCost' => new Expression("SUM(IF({{%order}}.price_type = 1, {{%order_product}}.price_retail_final, {{%order_product}}.price_wholesale_final)) * {{%order}}.currency_rate + IFNULL({{%order}}.delivery_cost, 0)"),
                
                // формула для "Оборот дней" = "Деньги получены" (если NULL, то CURDATE()) [[money_available]] - "Дата отправки" [[sent_at]]
                'turnoverDays' => new Expression("DATEDIFF("
                    . "IF({{%order}}.money_available > 0, FROM_UNIXTIME({{%order}}.money_available, '%Y-%m-%d'), CURDATE()),"
                    . "FROM_UNIXTIME({{%order}}.sent_at, '%Y-%m-%d')"
                    . ")"),
            ])
            ->groupBy('{{%order}}.id')
        ;
        
        if ($startDate && $endDate) {
            $query
                ->andWhere(['>=', '{{%order}}.created_at', $startDate->startOfDay()->getTimestamp()])
                ->andWhere(['<=', '{{%order}}.created_at', $endDate->endOfDay()->getTimestamp()])
            ;
        }
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=> [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                ],
                'attributes' => [
                    'id',
                    'manager_id',
                    'delivery_cost',
                    'delivery_cost_total',
                    'delivery_cost_us',
                    'delivery_cost_ru',
                    'delivery_cost_by',
                    'productCount',
                    'name',
                    'phone',
                    'created_at',
                    'sentAtDatePickerField',
                    'orderPrimeCost',
                    'orderCost',
                    'deliveryMethod',
                    'transport_company_id',
                    'paymentMethod',
                    'orderStatusType',
                    'payment_date',
                    'money_available',
                    'turnoverDays',
                    'track_code',
                    'totalCost',
                ],
            ],
        ]);
        
        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }
        
//        if (!$this->startSentAtDateRange || !$this->endSentAtDateRange) {
//            if ($startDate && $endDate) {
//                $query
//                    ->andWhere(['>=', '{{%order}}.created_at', $startDate->startOfDay()->getTimestamp()])
//                    ->andWhere(['<=', '{{%order}}.created_at', $endDate->endOfDay()->getTimestamp()])
//                ;
//            }
//        }
        
        if ($this->manager_id == -1) {
            $query->andWhere(['{{%order}}.manager_id' => null]);
        } else {
            $query->andFilterWhere(['{{%order}}.manager_id' => $this->manager_id]);
        }
        
        // Фильтрация по пустым/заполненным полям
        if ($this->payment_date_only_empty) {
            $query->andWhere(['{{%order}}.payment_date' => null]);
        }
        
        if ($this->payment_date_not_empty) {
            $query->andWhere(['not', ['{{%order}}.payment_date' => null]]);
        }
        
        if ($this->money_available_only_empty) {
            $query->andWhere(['{{%order}}.money_available' => null]);
        }
        
        if ($this->money_available_not_empty) {
            $query->andWhere(['not', ['{{%order}}.money_available' => null]]);
        }
        
        if ($this->turnoverDays_only_empty) {
            $query->andHaving(['turnoverDays' => null]);
        }
        
        if ($this->turnoverDays_not_empty) {
            $query->andHaving(['not', ['turnoverDays' => null]]);
        }
        
        /* для статуса Актуальные : добавляем фильр для этого статуса, затем удаляем, что бы не было конфликта с %order_status, где такого значения нет */
        $orderStatusActualActive = false;
        if (!empty($this->orderStatusType) && in_array(0, $this->orderStatusType)) {
            $query->relevant();
            unset($this->orderStatusType[0]);
            $orderStatusActualActive = true;
        }
        
        $query->andFilterWhere([
            '{{%order}}.id' => $this->id,
            '{{%order}}.delivery_delivery_cost' => $this->delivery_cost,
            '{{%order}}.delivery_cost_total' => $this->delivery_cost_total,
            '{{%order}}.delivery_cost_us' => $this->delivery_cost_us,
            '{{%order}}.delivery_cost_ru' => $this->delivery_cost_ru,
            '{{%order}}.delivery_cost_by' => $this->delivery_cost_by,
            '{{%order}}.transport_company_id' => $this->transport_company_id,
            '{{%order}}.created_at' => $this->created_at,
            '{{%order}}.order_status_id' => $this->order_status_id,
            '{{%delivery}}.id' => $this->deliveryMethod,
            '{{%payment}}.id' => $this->paymentMethod,
            '{{%order_status}}.id' => $this->orderStatusType,
            '{{%order}}.email' => $this->email,
//            '{{%order}}.track_code' => $this->track_code,
        ]);
        
        $query
            ->andFilterWhere(['like', '{{%order}}.phone', $this->phone])
            ->andFilterWhere(['like', '{{%order}}.name', $this->name])
            ->andFilterWhere(['like', '{{%order}}.track_code', $this->track_code])
            ->andFilterHaving(['productCount' => $this->productCount])
            //->andFilterHaving(['sentAtDatePickerField' => $this->sentAtDatePickerField])
            ->andFilterHaving(['orderPrimeCost' => $this->orderPrimeCost])
            ->andFilterHaving(['orderCost' => $this->orderCost])
            ->andFilterHaving(['paymentDate' => $this->payment_date])
            ->andFilterHaving(['moneyAvailable' => $this->money_available])
            ->andFilterHaving(['turnoverDays' => $this->turnoverDays])
            ->andFilterHaving(['>=', 'sentAtDatePickerField', $this->startSentAtDateRange])
            ->andFilterHaving(['<=', 'sentAtDatePickerField', $this->endSentAtDateRange])
            ->andFilterHaving(['>=', 'paymentDate', $this->startPayedAtDateRange])
            ->andFilterHaving(['<=', 'paymentDate', $this->endPayedAtDateRange])
        ;
        
        /* для статуса Актуальные : если был такой статус, добавляем его обратно, что бы чекбокс в вьюхе был активный */
        if ($orderStatusActualActive) {
            $this->orderStatusType [] = 0;
        }

        return $dataProvider;
    }
}
