<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 11.04.2019
 * Time: 15:00
 */

namespace backend\models\search;

use common\models\Order;
use common\models\OrderStatus;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use yii\db\Expression;

class OrderReportConversionToSentSearch extends Order
{
    /**
     * @var string $startDate Дата начала периода в формате Y-m-d
     * @var string $endDate   Дата окончания периода в формате Y-m-d
     */
    public
        $startDate,
        $endDate
    ;

    public  $date,
            $madeOrders,
            $notSentOrders,
            $archiveOrders,
            $CV1,
            $sentOrders;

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
            [['madeOrders', 'notSentOrders', 'archiveOrders', 'sentOrders'], 'integer'],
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
        $this->startDate = (new \DateTime($startDate));
        $this->endDate = (new \DateTime($endDate));

        $orderStatusIdsNotSent = [
            OrderStatus::ADOPTED,
            OrderStatus::PROCESSING,
            OrderStatus::EQUIPMENT,
            OrderStatus::READY_TO_SENT,
            OrderStatus::AVAILABILITY_REQUESTED,
            OrderStatus::COULD_BE_COLLECTED,
            OrderStatus::ORDER_IS_COLLECTED,
            OrderStatus::DOCUMENTS_PREPARED,
        ];

        $orderStatusIdsSent = [
            OrderStatus::SENT,
            OrderStatus::DELIVERED_TO_THE_CLIENT,
            OrderStatus::RECEIVED_BY_THE_CLIENT,
            OrderStatus::SENTED_TO_US,
        ];

        $subQueryMadeOrders = (new \yii\db\Query)
            ->select([
                'madeOrders' => new Expression('COUNT(*)'),
                'date' => new Expression('FROM_UNIXTIME(`created_at`, \'%d-%m-%Y\')'),
            ])
            ->from('order')
            ->where(['between', 'created_at', $this->startDate->format('U'), $this->endDate->setTime(23,59,59)->format('U')])
            ->groupBy(['date'])
        ;

        $subQueryNotSentOrders = (new \yii\db\Query)
            ->select([
                'notSentOrders' => new Expression('COUNT(*)'),
                'date' => new Expression('FROM_UNIXTIME(`created_at`, \'%d-%m-%Y\')'),
            ])
            ->from('order')
            ->where(['in', 'order.order_status_id', $orderStatusIdsNotSent])
            ->andWhere(['between', 'created_at', $this->startDate->format('U'), $this->endDate->setTime(23,59,59)->format('U')])
            ->groupBy(['date'])
        ;

        $subQueryArchiveOrders = (new \yii\db\Query)
            ->select([
                'archiveOrders' => new Expression('COUNT(*)'),
                'date' => new Expression('FROM_UNIXTIME(`created_at`, \'%d-%m-%Y\')'),
            ])
            ->from('order')
            ->where(['order.order_status_id' => OrderStatus::ARCHIVED])
            ->andWhere(['between', 'created_at', $this->startDate->format('U'), $this->endDate->setTime(23,59,59)->format('U')])
            ->groupBy(['date'])
        ;

        $subQuerySentOrders = (new \yii\db\Query)
            ->select([
                'sentOrders' => new Expression('COUNT(*)'),
                'date' => new Expression('FROM_UNIXTIME(`created_at`, \'%d-%m-%Y\')'),
            ])
            ->from('order')
            ->where(['in', 'order.order_status_id', $orderStatusIdsSent])
            ->andWhere(['between', 'created_at', $this->startDate->format('U'), $this->endDate->setTime(23,59,59)->format('U')])
            ->groupBy(['date'])
        ;

        $query = Order::find()
            ->select([
                'date' => new Expression('FROM_UNIXTIME(`created_at`, \'%d-%m-%Y\')'),
                'created_at',
                'madeOrders',
                'notSentOrders',
                'archiveOrders',
                'CV1' => new Expression('sentOrders / (archiveOrders + sentOrders)'),
                'sentOrders',
            ])
            ->leftJoin(['madeOrdersTable' => $subQueryMadeOrders], 'madeOrdersTable.date = FROM_UNIXTIME(`created_at`, \'%d-%m-%Y\')')
            ->leftJoin(['notSentOrdersTable' => $subQueryNotSentOrders], 'notSentOrdersTable.date = FROM_UNIXTIME(`created_at`, \'%d-%m-%Y\')')
            ->leftJoin(['archiveOrdersTable' => $subQueryArchiveOrders], 'archiveOrdersTable.date = FROM_UNIXTIME(`created_at`, \'%d-%m-%Y\')')
            ->leftJoin(['sentOrdersTable' => $subQuerySentOrders], 'sentOrdersTable.date = FROM_UNIXTIME(`created_at`, \'%d-%m-%Y\')')
            ->where([
                'between',
                'created_at',
                $this->startDate->format('U'),
                $this->endDate->setTime(23,59,59)->format('U'),
            ])
            ->groupBy('date')
        ;

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=> [
                'defaultOrder' => [
                    'created_at' => SORT_DESC,
                ],
                'attributes' => [
                    'created_at',
                    'madeOrders',
                    'notSentOrders',
                    'archiveOrders',
                    'CV1',
                    'sentOrders',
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