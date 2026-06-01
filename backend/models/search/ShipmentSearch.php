<?php

namespace backend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Shipment;

/**
 * ShipmentSearch represents the model behind the search form about `common\models\Shipment`.
 */
class ShipmentSearch extends Shipment
{
    /**
     * @var int $ordersCount
     * @var int $productsCount
     */
    public
        $ordersCount,
        $productsCount
    ;
    
    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $ordersCountQuery = (new \yii\db\Query)
            ->from('order')
            ->select('COUNT(*)')
            ->where('order.shipment_id = shipment.id')
        ;
        
        $productsCountQuery = (new \yii\db\Query)
            ->from('order_product')
            ->leftJoin('order', 'order.id = order_product.order_id')
            ->select('COUNT(*)')
            ->where('order.shipment_id = shipment.id')
            ->andWhere(['order_product.status' => 1])
        ;
        
        $query = self::find()
            ->select('shipment.*')
            ->addSelect(['ordersCount' => $ordersCountQuery])
            ->addSelect(['productsCount' => $productsCountQuery])
        ;
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'attributes' => [
                    'id',
                    'transporter_id',
                    'ordersCount',
                    'productsCount',
                    'created_at',
                ],
                'defaultOrder' => [
                    'id' => SORT_DESC,
                ],
            ],
        ]);
        
        return $dataProvider;
    }
}
