<?php

namespace backend\models\search;

class OrderBarcodeTrackingSearch extends \backend\models\OrderBarcodeTracking
{
    /**
     * @var float Стоимость заказа с доставкой в валюте заказа
     */
    public $orderCost;
    
    /**
     * @var int Количество товаров в заказе
     */
    public $productCount;
    
    /**
     * @var string Дата изменения трек-номера в формате Y-m-d
     */
    public $trackCodeEditAt;
    
    /** @var string Дата отправки заказа в формате Y-m-d */
    public $sentAt;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return array_merge(parent::rules(), [
            [['trackCodeEditAt', 'sentAt'], 'date', 'format' => 'php:Y-m-d'],
        ]);
    }
    
    /**
     * @param array $params
     * @return \yii\data\ActiveDataProvider
     */
    public function search($params)
    {
        $query = self::find()
            ->joinWith(['orderProducts'])
            ->select(['{{%order}}.*'])
            ->addSelect(['orderCost' => new \yii\db\Expression('SUM(IF({{%order}}.price_type = ' . \common\enums\PriceType::RETAIL . ', {{%order_product}}.price_retail_final, {{%order_product}}.price_wholesale_final)) * {{%order}}.currency_rate + IFNULL({{%order}}.delivery_cost, 0)')])
            ->addSelect(['productCount' => new \yii\db\Expression('COUNT({{%order_product}}.id)')])
            ->addSelect(['trackCodeEditAt' => new \yii\db\Expression('DATE(FROM_UNIXTIME({{%order}}.track_code_edit_at))')])
            ->addSelect(['sentAt' => new \yii\db\Expression('DATE(FROM_UNIXTIME({{%order}}.sent_at))')])
            ->where(['not', ['order_status_id' => \common\models\OrderStatus::ARCHIVED]])
            ->groupBy('{{%order}}.id')
        ;
        
        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 50,
            ],
            'sort'=> [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                ],
                'attributes' => [
                    'id',
                    'track_code',
                    'delivery_cost_ru',
                    'delivery_cost_by',
                    'delivery_cost_us',
                    'track_code_edit_at',
                    'send_track_code_by_sms' => [
                        'default' => SORT_DESC,
                    ],
                    'sent_at',
                    'orderCost',
                ],
            ],
        ]);
        
        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }
        
        $query->andFilterWhere([
            '{{%order}}.id' => $this->id,
            'delivery_id' => $this->delivery_id,
            'payment_id' => $this->payment_id,
            'transport_company_id' => $this->transport_company_id,
            'delivery_cost_ru' => $this->delivery_cost_ru,
            'delivery_cost_by' => $this->delivery_cost_by,
            'delivery_cost_us' => $this->delivery_cost_us,
            'send_track_code_by_sms' => $this->send_track_code_by_sms,
        ]);
        
        $query->andFilterHaving([
            'trackCodeEditAt' => $this->trackCodeEditAt,
            'sentAt'=> $this->sentAt,
        ]);
        
        $query
            ->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'address', $this->address])
            ->andFilterWhere(['like', 'track_code', $this->track_code])
        ;
        
        return $dataProvider;
    }
}
