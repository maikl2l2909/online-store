<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 30.01.2020
 * Time: 15:29
 */

namespace backend\models\search;

use common\enums\OrderProductStatus;
use common\models\Brand;
use common\models\ProductType;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use yii\db\Expression;
use common\models\Product;
use common\models\Order;
use common\models\OrderStatus;

class ProductsSentSearch extends Product
{
    /**
     * @var string $groupBy   Режим группировки (day, week, month)
     * @var string $startDate Дата начала периода в формате Y-m-d
     * @var string $endDate   Дата окончания периода в формате Y-m-d
     */

    public
        $groupBy,
        $startDate,
        $endDate
    ;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            // groupBy
            [['groupBy'], 'default', 'value' => 'day'],
            [['groupBy'], 'required', 'message' => 'Выберите режим группировки'],
            [['groupBy'], 'match', 'pattern' => '~(day|week|month)~'],

            // startDate, endDate
            [['startDate'], 'default', 'value' => (new \DateTime)->modify('-1 month')->format('Y-m-d')],
            [['startDate'], 'required', 'message' => 'Укажите дату начала периода'],
            [['endDate'], 'default', 'value' => (new \DateTime)->format('Y-m-d')],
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
    public function search($params)
    {
        $orderStatusIdsSent = [
            OrderStatus::SENT,
            OrderStatus::DELIVERED_TO_THE_CLIENT,
            OrderStatus::RECEIVED_BY_THE_CLIENT,
            OrderStatus::SENTED_TO_US,
        ];

        $subQuerySentProductsSale = (new \yii\db\Query)
            ->select([
                'date' => new Expression('FROM_UNIXTIME(`order`.`created_at`, \'%Y-%m-%d\')'),
                'countSentProductsSale' => new Expression('COUNT(`order_product`.`id`)'),
                'sumPriceFinalSale' => new Expression('SUM(IF(`order`.price_type = 1, `order_product`.`price_retail_final`, `order_product`.`price_wholesale_final`))'),
                'sumManufacturerPriceSale' => new Expression('SUM(IF(`order_product`.price_discount_active = 1, `order_product`.price_discount, `order_product`.price))'),
            ])
            ->from('order')
            ->leftJoin( 'order_product',  '`order_product`.`order_id` = `order`.`id`')
            ->leftJoin( 'product',  '`product`.`id` = `order_product`.`product_id`')
            ->where(['in', 'order.order_status_id', $orderStatusIdsSent])
            ->andWhere(['order_product.status' => OrderProductStatus::ACTIVE])
            ->andWhere(['or', ['product.brand_id' => Brand::SALE_BRAND_ID], ['product.sale_view' => STATUS_ACTIVE]])
            ->groupBy(['date'])
        ;

        $subQuerySentProductsNotSale = (new \yii\db\Query)
            ->select([
                'date' => new Expression('FROM_UNIXTIME(`order`.`created_at`, \'%Y-%m-%d\')'),
                'countSentProductsNotSale' => new Expression('COUNT(`order_product`.`id`)'),
                'sumPriceFinalNotSale' => new Expression('SUM(IF(`order`.price_type = 1, `order_product`.`price_retail_final`, `order_product`.`price_wholesale_final`))'),
                'sumManufacturerPriceNotSale' => new Expression('SUM(IF(`order_product`.price_discount_active = 1, `order_product`.price_discount, `order_product`.price))'),
            ])
            ->from('order')
            ->leftJoin( 'order_product',  '`order_product`.`order_id` = `order`.`id`')
            ->leftJoin( 'product',  '`product`.`id` = `order_product`.`product_id`')
            ->where(['in', 'order.order_status_id', $orderStatusIdsSent])
            ->andWhere(['order_product.status' => OrderProductStatus::ACTIVE])
            ->andWhere(['not',
                ['or',
                    ['product.brand_id' => Brand::SALE_BRAND_ID],
                    ['product.sale_view' => STATUS_ACTIVE]
                ]
            ])
            ->groupBy(['date'])
        ;


        $query = (new \yii\db\Query)
            ->select([
                    'advert_statistic.`date`',
                    'countSentProductsSale' => new Expression('SUM(sentProductsSale.countSentProductsSale)'),
                    'sumPriceFinalSale' => new Expression('SUM(sentProductsSale.sumPriceFinalSale)'),
                    'sumManufacturerPriceSale' => new Expression('SUM(sentProductsSale.sumManufacturerPriceSale)'),
                    'countSentProductsNotSale' => new Expression('SUM(sentProductsNotSale.countSentProductsNotSale)'),
                    'sumPriceFinalNotSale' => new Expression('SUM(sentProductsNotSale.sumPriceFinalNotSale)'),
                    'sumManufacturerPriceNotSale' => new Expression('SUM(sentProductsNotSale.sumManufacturerPriceNotSale)'),
            ])
            ->from('advert_statistic')
            ->leftJoin(['sentProductsSale' => $subQuerySentProductsSale], 'sentProductsSale.date = `advert_statistic`.`date`')
            ->leftJoin(['sentProductsNotSale' => $subQuerySentProductsNotSale], 'sentProductsNotSale.date = `advert_statistic`.`date`')
        ;


        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $groupMode = [
            'day' => [
                'startDate' => new Expression('@startDate := [[advert_statistic.date]]'),
                'endDate' => new Expression('@startDate'),
            ],
            'week' => [
                'startDate' => new Expression("IF('$this->startDate' > @startDate := TIMESTAMPADD(DAY, -WEEKDAY([[advert_statistic.date]]), [[advert_statistic.date]]), '$this->startDate', @startDate)"),
                'endDate' => new Expression("IF('$this->endDate' < @endDate := TIMESTAMPADD(DAY, 6 -WEEKDAY([[advert_statistic.date]]), [[advert_statistic.date]]), '$this->endDate', @endDate)"),
            ],
            'month' => [
                'startDate' => new Expression("IF('$this->startDate' > @startDate := DATE_FORMAT([[advert_statistic.date]], '%Y-%m-01'), '$this->startDate', @startDate)"),
                'endDate' => new Expression("IF('$this->endDate' < @endDate := LAST_DAY([[advert_statistic.date]]), '$this->endDate', @endDate)"),
            ],
        ];

        $query
            ->addSelect(['startDate' => $groupMode[$this->groupBy]['startDate']])
            ->addSelect(['endDate' => $groupMode[$this->groupBy]['endDate']])
            ->andWhere(['between', 'advert_statistic.date', $this->startDate, $this->endDate])
            ->groupBy($groupMode[$this->groupBy])
        ;

        return $dataProvider;
    }
}