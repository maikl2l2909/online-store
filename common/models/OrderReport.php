<?php

namespace common\models;

use yii\db\ActiveQuery;
use common\models\{Order, OrderStatus};
use common\enums\PriceType;
use Jenssegers\Date\Date;

class OrderReport extends \yii\base\Model
{
    public $orders;

    public $orderStatus;

    public function __construct($orderStatus)
    {
        $this->orders = $this->getOrders($orderStatus);
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            ['orderStatus', 'each', 'rule' => ['integer']],
        ];
    }
    
    public function getOrders($orderStatus)
    {
        $query = Order::find()
            ->joinWith(['orderProducts' => function (ActiveQuery $query) {
                $query->select([
                    '{{%order_product}}.id',
                    '{{%order_product}}.order_id',
                    '{{%order_product}}.quantity',
                    '{{%order_product}}.price_retail_final',
                    '{{%order_product}}.price_wholesale_final',
                ]);
            }])
            ->select([
                '{{%order}}.id',
                '{{%order}}.created_at',
                '{{%order}}.price_type',
                '{{%order}}.currency_code',
                '{{%order}}.currency_rate',
            ])
        ;

        if (!empty($orderStatus) && $orderStatus[0] == "0") {
            $orderStatusInt = array_map('intval', $orderStatus);
            array_splice($orderStatusInt,0,1);
            $orderStatusCurrent = $orderStatusInt + OrderStatus::getActualStatuses();
            $query->andWhere(['order_status_id' => $orderStatusCurrent]);
        } elseif ($orderStatus == OrderStatus::ACTUAL) {
            $query->andWhere(['order_status_id' => OrderStatus::getActualStatuses()]);
        } elseif ($orderStatus) {
            $query->andWhere(['order_status_id' => $orderStatus]);
        }
        
        return $query
            ->asArray()
            ->all()
        ;
    }
    
    public function getDaysReport()
    {
        $data = [];
        
        foreach ($this->orders as $order) {
            Date::setLocale('ru');
            $date = Date::createFromTimestamp($order['created_at']);
            $day = $date->format('j F');
            
            if (!isset($data[$day])) {
                $data[$day] = [
                    'countOrders' => 0,
                    'countProducts' => 0,
                    'totalCost' => 0.00,
                ];
            }
            
            $data[$day]['countOrders'] += 1;
            
            foreach ($order['orderProducts'] as $orderProduct) {
                $priceType = ($order['price_type'] == PriceType::RETAIL)
                    ? 'price_retail_final'
                    : 'price_wholesale_final';
                
                $quantity = $orderProduct['quantity'];
                $price = $orderProduct[$priceType];
                
                $data[$day]['countProducts'] += 1;
                $data[$day]['totalCost'] += $quantity * $price;
            }
        }
        
        return $data;
    }
    
    public function getWeeksReport()
    {
        $data = [];
        
        foreach ($this->orders as $order) {
            $beginDate = (new \DateTime)->setTimestamp($order['created_at']);
            $endDate = (new \DateTime)->setTimestamp($order['created_at']);
            
            $beginDate->modify('this week');
            $endDate->modify('next week -1 day');
            
            $beginWeek = $beginDate->format('j.n');
            $endWeek = $endDate->format('j.n');
            
            $week = sprintf('%s–%s', $beginWeek, $endWeek);
            
            if (!isset($data[$week])) {
                $data[$week] = [
                    'countOrders' => 0,
                    'countProducts' => 0,
                    'totalCost' => 0.00,
                ];
            }
            
            $data[$week]['countOrders'] += 1;
            
            foreach ($order['orderProducts'] as $orderProduct) {
                $priceType = ($order['price_type'] == PriceType::RETAIL)
                    ? 'price_retail_final'
                    : 'price_wholesale_final';
                
                $quantity = $orderProduct['quantity'];
                $price = $orderProduct[$priceType];
                
                $data[$week]['countProducts'] += 1;
                $data[$week]['totalCost'] += $quantity * $price;
            }
        }
        
        return $data;
    }
}
