<?php

namespace backend\models\search;

class AccountingReportSearch extends \common\models\Accounting
{
    /**
     * @var int Порядковый номер месяца в формате php:n (от 1 до 12)
     * @var int Год в формате php:Y
     */
    public $month,
           $year;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['month'], 'required', 'message' => 'Выберите месяц'],
            [['year'], 'required', 'message' => 'Выберите год'],
            [['month'], 'integer'],
            [['year'], 'integer'],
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
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return null|\yii\data\ActiveDataProvider
     */
    public function search($params)
    {
        if (!($this->load($params) && $this->validate())) {
            return null;
        }
        
        $startDate = new \DateTime("{$this->year}-{$this->month}-01");
        $endDate = clone $startDate;
        $endDate->modify('+1 month -1 second');
        
        $query = self::find()
            ->joinWith([
                'product' => function (\yii\db\ActiveQuery $query) {
                    $query->select(['id', 'brand_id', 'vendor_id']);
                },
                'product.brand' => function (\yii\db\ActiveQuery $query) {
                    $query->select(['id', 'name']);
                },
                'product.vendor' => function (\yii\db\ActiveQuery $query) {
                    $query->select(['id', 'name']);
                },
            ])
            ->select([
                '{{%accounting}}.id',
                '{{%accounting}}.product_id',
                'vendorName' => new \yii\db\Expression('{{%vendor}}.name'),
                'brandName' => new \yii\db\Expression('{{%brand}}.name'),
                'priceProductTotal' => new \yii\db\Expression('SUM({{%accounting}}.price_product)'),
                'priceInvoiceBynTotal' => new \yii\db\Expression('SUM({{%accounting}}.price_invoice_byn)'),
                '{{%accounting}}.created_at',
            ])
            ->where(['not', ['{{%brand}}.id' => 89]]) // исключаем распродажу
            ->andWhere([
                'payment_method' => \common\enums\PaymentMethod::CASHLESS_PAYMENT, // Тип расчёта: безнал
                'status_record' => \common\enums\RecordStatus::NOT_PAID, // Оплата: не оплачен
            ])
            ->andWhere(['not', ['{{%product}}.vendor_id' => null]])
            
            ->andWhere(['>=', '{{%accounting}}.created_at', $startDate->format('U')])
            ->andWhere(['<=', '{{%accounting}}.created_at', $endDate->format('U')])
            
            ->groupBy('{{%vendor}}.id')
        ;
        
        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => false,
            ],
            'sort' => [
                'attributes' => [
                    'vendorName',
                    'brandName',
                    'priceProductTotal',
                    'priceInvoiceBynTotal',
                ],
            ],
        ]);
        
        return $dataProvider;
    }
}
