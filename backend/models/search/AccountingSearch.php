<?php

namespace backend\models\search;

use yii\data\ActiveDataProvider;
use common\models\Accounting;
use yii\db\Expression;
use kartik\daterange\DateRangeBehavior;

class AccountingSearch extends Accounting
{
    /** @var string Диапазон дат в формате /^.+\s\-\s.+$/ */
    public $createdAtDateRangeField;
    
    /** @var int Начало диапазона в UNIX timestamp */
    public $startCreatedAtDateRangeField;
    
    /** @var int Конец диапазона в UNIX timestamp */
    public $endCreatedAtDateRangeField;
    
    /**
     * @var bool $turnoverDays_1_only_empty
     * @var bool $turnoverDays_1_not_empty
     * @var bool $turnoverDays_2_only_empty
     * @var bool $turnoverDays_2_not_empty
     */
    public $turnoverDays_1_only_empty,
           $turnoverDays_1_not_empty,
           $turnoverDays_2_only_empty,
           $turnoverDays_2_not_empty;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'order_id', 'payment_method', 'delivery_method', 'status_record', 'status_invoice'], 'integer'],
            [['price_product', 'price_invoice_byn'], 'number'],
            [['productVendorName', 'productBrandName', 'productSku'], 'string'],
            [['createdAtDatePickerField', 'payedAtDatePickerField', 'orderSentAt', 'orderMoneyAvailable'], 'filter', 'filter' => [$this, 'filterDatePickerField']],
            [['createdAtDateRangeField'], 'match', 'pattern' => '/^.+\s\-\s.+$/'],
            [['turnoverDays_1_only_empty', 'turnoverDays_1_not_empty', 'turnoverDays_2_only_empty', 'turnoverDays_2_not_empty'], 'boolean'],
            
            // turnover days columns
            [['turnoverDays_1', 'turnoverDays_2', 'orderSentAt', 'orderMoneyAvailable'], 'integer'],
        ];
    }
    
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => DateRangeBehavior::className(),
                'attribute' => 'createdAtDateRangeField',
                'dateStartAttribute' => 'startCreatedAtDateRangeField',
                'dateEndAttribute' => 'endCreatedAtDateRangeField',
            ]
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
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = Accounting::find()
            ->joinWith(['product', 'product.brand', 'product.vendor', 'order'], false)
            ->select(['{{%accounting}}.*'])
            ->addSelect(['productVendorName' => new Expression('{{%vendor}}.name')])
            ->addSelect(['productBrandName' => new Expression('{{%brand}}.name')])
            ->addSelect(['productSku' => new Expression('{{%product}}.sku')])
            ->addSelect(['createdAtDatePickerField' => new Expression("UNIX_TIMESTAMP(DATE(FROM_UNIXTIME({{%accounting}}.created_at)))")])
            ->addSelect(['payedAtDatePickerField' => new Expression("UNIX_TIMESTAMP(DATE(FROM_UNIXTIME({{%accounting}}.payed_at)))")])
            ->groupBy('{{%accounting}}.id')
        ;
        
        $query
            // формула для "Оборот 1" = "Дата оплаты" из учёта - "Деньги получены" из журнала заказов
            // если два пустых значения для подсчёта оборота (оба NULL), то возвращаем пустое значение (NULL)
            // если в одном из значений для подсчёта оборота NULL, то берём сегодняшнюю дату
            ->addSelect(['turnoverDays_1' => new Expression("DATEDIFF("
                . "IF({{%accounting}}.payed_at > 0, FROM_UNIXTIME({{%accounting}}.payed_at, '%Y-%m-%d'), CURDATE()),"
                . "IF({{%order}}.money_available > 0, FROM_UNIXTIME({{%order}}.money_available, '%Y-%m-%d'), CURDATE())"
                . ")")])
            
            // формула для "Оборот 2" = "Дата прихода" из учёта - "Деньги получены" из журнала заказов
            // если два пустых значения для подсчёта оборота (оба NULL), то возвращаем пустое значение (NULL)
            // если в одном из значений для подсчёта оборота NULL, то берём сегодняшнюю дату
            ->addSelect(['turnoverDays_2' => new Expression("DATEDIFF("
                . "IF({{%accounting}}.created_at > 0, FROM_UNIXTIME({{%accounting}}.created_at, '%Y-%m-%d'), CURDATE()),"
                . "IF({{%order}}.money_available > 0, FROM_UNIXTIME({{%order}}.money_available, '%Y-%m-%d'), CURDATE())"
                . ")")])
        ;
        
        $query->addSelect(['orderSentAt' => new Expression("UNIX_TIMESTAMP(DATE(FROM_UNIXTIME({{%order}}.sent_at)))")]);
        $query->addSelect(['orderMoneyAvailable' => new Expression("UNIX_TIMESTAMP(DATE(FROM_UNIXTIME({{%order}}.money_available)))")]);
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 100,
            ],
            'sort' => [
                'defaultOrder' => [
                    'createdAtDatePickerField' => SORT_DESC,
                ],
                'attributes' => [
                    'id',
                    'order_id',
                    'productVendorName',
                    'productBrandName',
                    'productSku',
                    'payment_method',
                    'delivery_method',
                    'status_record',
                    'status_invoice',
                    'price_product',
                    'price_invoice_byn',
                    'createdAtDatePickerField',
                    'payedAtDatePickerField',
                    'turnoverDays_1',
                    'turnoverDays_2',
                    'orderSentAt',
                    'orderMoneyAvailable',
                ],
            ],
        ]);
        
        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }
        
        if ($this->turnoverDays_1_only_empty) {
            $query->andHaving(['turnoverDays_1' => 0]);
        }
        
        if ($this->turnoverDays_1_not_empty) {
            $query->andHaving(['not', ['turnoverDays_1' => 0]]);
        }
        
        if ($this->turnoverDays_2_only_empty) {
            $query->andHaving(['turnoverDays_2' => 0]);
        }
        
        if ($this->turnoverDays_2_not_empty) {
            $query->andHaving(['not', ['turnoverDays_2' => 0]]);
        }
        
        $query->andFilterWhere([
            '{{%accounting}}.id' => $this->id,
            '{{%accounting}}.order_id' => $this->order_id,
            '{{%accounting}}.payment_method' => $this->payment_method,
            '{{%accounting}}.delivery_method' => $this->delivery_method,
            '{{%accounting}}.status_record' => $this->status_record,
            '{{%accounting}}.status_invoice' => $this->status_invoice,
            '{{%accounting}}.price_product' => $this->price_product,
            '{{%accounting}}.price_invoice_byn' => $this->price_invoice_byn,
        ]);
        
        $query
            ->andFilterWhere(['like', '{{%vendor}}.name', $this->productVendorName])
            ->andFilterWhere(['like', '{{%brand}}.name', $this->productBrandName])
            ->andFilterWhere(['like', '{{%product}}.sku', $this->productSku])
            ->andFilterHaving(['createdAtDatePickerField' => $this->createdAtDatePickerField])
            ->andFilterHaving(['payedAtDatePickerField' => $this->payedAtDatePickerField])
            ->andFilterHaving(['>=', 'createdAtDatePickerField', $this->startCreatedAtDateRangeField])
            ->andFilterHaving(['<=', 'createdAtDatePickerField', $this->endCreatedAtDateRangeField])
            ->andFilterHaving(['turnoverDays_1' => $this->turnoverDays_1])
            ->andFilterHaving(['turnoverDays_2' => $this->turnoverDays_2])
            ->andFilterHaving(['orderSentAt' => $this->orderSentAt])
            ->andFilterHaving(['orderMoneyAvailable' => $this->orderMoneyAvailable])
        ;
        
        return $dataProvider;
    }
}
