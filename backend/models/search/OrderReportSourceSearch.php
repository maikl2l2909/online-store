<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 05.06.2019
 * Time: 14:19
 */

namespace backend\models\search;

use common\models\Order;
use common\models\OrderStatus;
use DateTime;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use yii\db\Expression;

class OrderReportSourceSearch extends Order
{
    /**
     * @var string $startDate Дата начала периода в формате Y-m-d
     * @var string $endDate   Дата окончания периода в формате Y-m-d
     */
    public
        $startDate,
        $endDate
    ;

    public  $countOrders, $costOrders, $averageCheck;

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
            [['countOrders', 'costOrders'], 'integer'],
            [['averageCheck'], 'number'],
            // startDate, endDate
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
     * @param string $startDate
     * @param string $endDate
     *
     * @return ActiveDataProvider
     */
    public function search($params, $startDate, $endDate)
    {
        $this->startDate = (new DateTime($startDate));
        $this->endDate = (new DateTime($endDate));

        $query = Order::find()
            ->select([
                'order_source.name',
                'orderCount' => new Expression('COUNT(DISTINCT order.id)'),
                'orderCost' =>  new Expression('SUM(IF(order.price_type = 1, order_product.price_retail_final, order_product.price_wholesale_final))'),
                'averageCheck' => new Expression(' SUM(IF(order.price_type = 1, order_product.price_retail_final, order_product.price_wholesale_final)) / COUNT(DISTINCT order.id)'),
            ])
            ->joinWith(['orderProducts', 'orderSource'])
            ->where([
                'between',
                'order.created_at',
                $this->startDate->format('U'),
                $this->endDate->setTime(23,59,59)->format('U'),
            ])
            ->groupBy('order.order_source_id')
        ;

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=> [
                'defaultOrder' => [
                    'orderCount' => SORT_DESC,
                ],
                'attributes' => [
                    'orderCount',
                    'orderCost',
                    'averageCheck',
                ],
            ],
        ]);

        $this->startDate = $this->startDate->format('Y-m-d');
        $this->endDate = $this->endDate->format('Y-m-d');

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        return $dataProvider;
    }
}