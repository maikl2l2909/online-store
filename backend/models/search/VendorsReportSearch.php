<?php

namespace backend\models\search;

use common\enums\CourierStatus;
/**
 * @link https://prnt.sc/jsfsuc
 * @link https://prnt.sc/ko5qbq
 */
class VendorsReportSearch extends \common\models\Vendor
{
    /** @var int Id поставщика */
    public $vendorId;
    
    /** @var int Количество товаров отсутствующих у поставщика */
    public $notAvailableProductsCount;
    
    /** @var int Количество заказанных товаров */
    public $orderedProductsCount;
    
    /** @var float Коэффициент отсутствия у поставщика */
    public $notAvailableSupplierCoefficient;
    
    /** @var int Количество отправленных товаров */
    public $sentOrderProductsCount;
    
    /** @var float Сумма отправленных товаров */
    public $costOrderedProducts;

    /** @var float Маржа */
    public $margin;

    /** @var float Маржинальность */
    public $marginality;

    /** @var float Закупочная цена */
    public $purchasePrice;

    /** @var float Затраты на рекламу */
    public $advertisingCosts;

    /** @var float Сумма затрат на рекламу */
    public $sumAdvertisingCosts;

    /** @var float Маржа за вычетом рекламы */
    public $marginWithoutAdvertingCost;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['vendorId', 'notAvailableProductsCount', 'orderedProductsCount', 'sentOrderProductsCount', 'marginality'], 'integer'],
            [['notAvailableSupplierCoefficient', 'costOrderedProducts', 'margin', 'purchasePrice', 'advertisingCosts', 'marginWithoutAdvertingCost'], 'number'],
            [['name'], 'string'],
        ];
    }
    
    /**
     * @inheritdoc
     */
    public function formName()
    {
        return '';
    }
    
    /**
     * @param array $params
     * 
     * @return \yii\data\ActiveDataProvider
     */
    public function search($params)
    {
        $startDate = isset($params['startDate'])
            ? (new \DateTime($params['startDate']))->format('U')
            : (new \DateTime(date('Y-m-d')))->modify('-29 days')->format('U');

        $endDate = isset($params['endDate'])
            ? (new \DateTime($params['endDate']))->modify('+1 day -1 second')->format('U')
            : (new \DateTime(date('Y-m-d')))->modify('+1 day -1 second')->format('U');

        $startDateYmdFormat = date('Y-m-d', $startDate);
        $endDateYmdFormat = date('Y-m-d', $endDate);


        $notAvailableProductsCount = <<<SQL
(
    SELECT COUNT(*)
    FROM {{%order_product}}
    LEFT JOIN {{%order}} ON {{%order}}.id = {{%order_product}}.order_id
    LEFT JOIN {{%product}} ON {{%product}}.id = {{%order_product}}.product_id
    WHERE
        {{%order_product}}.courier_status = 1
        AND {{%product}}.vendor_id = [[vendorId]]
        AND ({{%order}}.created_at BETWEEN {$startDate} AND {$endDate})
)
SQL;
        $courierStatusRemoveReserve = CourierStatus::REMOVE_RESERVE;
        $orderedProductsCount = <<<SQL
(
    SELECT COUNT(DISTINCT {{%order_product}}.id)
    FROM {{%order_product}}
    LEFT JOIN {{%order}} ON {{%order}}.id = {{%order_product}}.order_id
    LEFT JOIN {{%product}} ON {{%product}}.id = {{%order_product}}.product_id
    LEFT JOIN {{%order_status_change_log}} ON {{%order_status_change_log}}.order_id = {{%order_product}}.order_id
    WHERE
        {{%product}}.vendor_id = [[vendorId]]
        AND {{%order_product}}.courier_status != {$courierStatusRemoveReserve}
        AND ({{%order}}.created_at BETWEEN {$startDate} AND {$endDate})
)
SQL;
        $courierStatusSentToClient = CourierStatus::SENT_TO_CLIENT;
        $sentOrderProductsCount = <<<SQL
(
    SELECT COUNT(*)
    FROM {{%order_product}}
    LEFT JOIN {{%order}} ON {{%order}}.id = {{%order_product}}.order_id
    LEFT JOIN {{%product}} ON {{%product}}.id = {{%order_product}}.product_id
    WHERE
        {{%product}}.vendor_id = [[vendorId]]
        AND {{%order_product}}.courier_status = {$courierStatusSentToClient}
        AND ({{%order}}.created_at BETWEEN {$startDate} AND {$endDate})
)
SQL;
        
        $costOrderedProducts = <<<SQL
(
    SELECT IFNULL(SUM(IF({{%order}}.price_type = 1, {{%order_product}}.price_retail_final, {{%order_product}}.price_wholesale_final)), 0)
    FROM {{%order_product}}
    LEFT JOIN {{%order}} ON {{%order}}.id = {{%order_product}}.order_id
    LEFT JOIN {{%product}} ON {{%product}}.id = {{%order_product}}.product_id
    WHERE
        {{%product}}.vendor_id = [[vendorId]]
        AND {{%order_product}}.courier_status = {$courierStatusSentToClient}
        AND ({{%order}}.created_at BETWEEN {$startDate} AND {$endDate})
)
SQL;

        $margin = <<<SQL
(
    SELECT IFNULL(SUM(IF({{%order}}.price_type = 1, {{%order_product}}.price_retail_final, {{%order_product}}.price_wholesale_final) - IF({{%order_product}}.price_discount_active = 1, {{%order_product}}.price_discount, {{%order_product}}.price)), 0)
    FROM {{%order_product}}
    LEFT JOIN {{%order}} ON {{%order}}.id = {{%order_product}}.order_id
    LEFT JOIN {{%product}} ON {{%product}}.id = {{%order_product}}.product_id
    WHERE
        {{%product}}.vendor_id = [[vendorId]]
        AND {{%order_product}}.courier_status = {$courierStatusSentToClient}
        AND ({{%order}}.created_at BETWEEN {$startDate} AND {$endDate})
)
SQL;

        $purchasePrice = <<<SQL
(
    SELECT IFNULL(SUM(IF({{%order_product}}.price_discount_active = 1, {{%order_product}}.price_discount, {{%order_product}}.price)), 0)
    FROM {{%order_product}}
    LEFT JOIN {{%order}} ON {{%order}}.id = {{%order_product}}.order_id
    LEFT JOIN {{%product}} ON {{%product}}.id = {{%order_product}}.product_id
    WHERE
        {{%product}}.vendor_id = [[vendorId]]
        AND {{%order_product}}.courier_status = {$courierStatusSentToClient}
        AND ({{%order}}.created_at BETWEEN {$startDate} AND {$endDate})
)
SQL;

        $advertisingCosts = <<<SQL
(
    SELECT ROUND(SUM(sumAdvertisingCosts / countOrders / countActuallyOrderProducts), 2)
FROM
  (SELECT order_product.id AS orderProductID,
          `product`.`vendor_id`,
          `product`.`id` AS productID,
          `order`.`id` AS orderID,
          `order_product`.`status` AS orderProductStatus,
          `order_product`.`courier_status`,

     (SELECT SUM(google_adwords_cost + yandex_direct_cost / yandex_direct_rates + instagram_cost)
      FROM `advert_statistic`
      WHERE (`advert_statistic`.date >= "{$startDateYmdFormat}")
        AND (`advert_statistic`.date <= "{$endDateYmdFormat}") ) AS sumAdvertisingCosts,

     (SELECT COUNT(DISTINCT(order_id))
      FROM `order_product`
      LEFT JOIN `order` ON `order`.`id` = `order_product`.`order_id`
      WHERE `order`.created_at BETWEEN {$startDate} AND {$endDate}
        AND `order_product`.`courier_status` != 11 ) AS countOrders,

     (SELECT COUNT(*)
      FROM `order_product`
      WHERE order_product.order_id = `orderID`
        AND `order_product`.`courier_status` != 11 ) AS countActuallyOrderProducts
   FROM `order_product`
   LEFT JOIN `order` ON `order`.id = `order_product`.order_id
   LEFT JOIN `product` ON `product`.id = `order_product`.product_id
   WHERE ({{%order}}.created_at BETWEEN {$startDate} AND {$endDate})
     AND {{%order_product}}.courier_status != {$courierStatusRemoveReserve}) AS actuallyOrderProductsTable
WHERE countActuallyOrderProducts > 0
  AND `vendor_id` = `vendorId`
)
SQL;
        
        $query = self::find()
            ->select(['{{%vendor}}.id [[vendorId]]', '{{%vendor}}.name', 'vendor.status'])
            ->addSelect(['notAvailableProductsCount' => new \yii\db\Expression($notAvailableProductsCount)])
            ->addSelect(['orderedProductsCount' => new \yii\db\Expression($orderedProductsCount)])
            ->addSelect(['notAvailableSupplierCoefficient' => new \yii\db\Expression('(SELECT IFNULL([[notAvailableProductsCount]] / [[orderedProductsCount]], 0))')])
            ->addSelect(['sentOrderProductsCount' => new \yii\db\Expression($sentOrderProductsCount)])
            ->addSelect(['costOrderedProducts' => new \yii\db\Expression($costOrderedProducts)])
            ->addSelect(['purchasePrice' => new \yii\db\Expression($purchasePrice)])
            ->addSelect(['margin' => new \yii\db\Expression($margin)])
            ->addSelect(['marginality' => new \yii\db\Expression('(SELECT IFNULL([[margin]] / [[costOrderedProducts]], 0))')])
            ->addSelect(['advertisingCosts' => new \yii\db\Expression($advertisingCosts)])
            ->addSelect(['marginWithoutAdvertingCost' => new \yii\db\Expression('(SELECT [[margin]] - [[advertisingCosts]])')])
        ;
        
        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => false,
            ],
            'sort' => [
                'attributes' => [
                    'vendorId',
                    'status',
                    'name',
                    'notAvailableProductsCount',
                    'orderedProductsCount',
                    'notAvailableSupplierCoefficient',
                    'sentOrderProductsCount',
                    'costOrderedProducts',
                    'purchasePrice',
                    'margin',
                    'marginality',
                    'advertisingCosts',
                    'marginWithoutAdvertingCost'
                ],
            ],
        ]);
        
        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }
        
        $query
            ->andFilterHaving(['vendorId' => $this->vendorId])
            ->andFilterWhere(['like', '{{%vendor}}.name', $this->name])
            ->andFilterHaving(['>=', 'notAvailableProductsCount', $this->notAvailableProductsCount])
            ->andFilterHaving(['>=', 'orderedProductsCount', $this->orderedProductsCount])
            ->andFilterHaving(['>=', 'notAvailableSupplierCoefficient', $this->notAvailableSupplierCoefficient])
            ->andFilterHaving(['>=', 'sentOrderProductsCount', $this->sentOrderProductsCount])
            ->andFilterHaving(['>=', 'costOrderedProducts', $this->costOrderedProducts])
            ->andFilterHaving(['>=', 'purchasePrice', $this->purchasePrice])
            ->andFilterHaving(['>=', 'margin', $this->margin])
            ->andFilterHaving(['>=', 'marginality', $this->marginality])
            ->andFilterHaving(['>=', 'advertisingCosts', $this->advertisingCosts])
            ->andFilterHaving(['>=', 'marginWithoutAdvertingCost', $this->marginWithoutAdvertingCost])
        ;
        
        return $dataProvider;
    }
}
