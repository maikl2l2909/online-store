<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\{TimestampBehavior, BlameableBehavior};
use common\models\{Order, Product, OrderProduct, Delivery, Payment, TransportCompany};
use common\enums\{PaymentMethod, DeliveryMethod, RecordStatus, InvoiceStatus, CourierStatus, OrderProductStatus};
use common\behaviors\DateToTimeBehavior;
use common\models\ExchangeRate;

class Accounting extends ActiveRecord
{
    /** @var string Имя бренда товара */
    public $productVendorName;
    
    /** @var string Имя бренда товара */
    public $productBrandName;
    
    /** @var string Артикул товара */
    public $productSku;
    
    /** @var string Размер товара */
    public $orderProductSize;
    
    /** @var string Дата добавления записи в формате Y-m-d */
    public $createdAtDatePickerField;
    
    /** @var string Дата оплаты в формате Y-m-d */
    public $payedAtDatePickerField;
    
    /**
     * @var int|null $turnoverDays_1 Поле "Оборот 1"
     * @var int|null $turnoverDays_2 Поле "Оборот 2"
     */
    public $turnoverDays_1,
           $turnoverDays_2;
    
    /**
     * @var int $orderSentAt
     * @var int $orderCreatedAt
     */
    public $orderSentAt,
           $orderMoneyAvailable;
    
    /**
     * @var string $vendorName Название поставщика
     * @var string $brandName Название бренда
     * @var float $priceProductTotal Сумма базовой цены товара в USD
     * @var float $priceInvoiceBynTotal Сумма цены товара по накладной в BYN
     */
    public $vendorName,
           $brandName,
           $priceProductTotal,
           $priceInvoiceBynTotal;
    
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%accounting}}';
    }
    
    /**
     * @inheritdoc
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {

            /* при выставлениии способа оплаты в нал. -> дату оплаты записываем равной дате прихода */
            if ($this->payment_method == PaymentMethod::CASH_PAYMENT) {
                $this->payed_at = $this->created_at;
            }

            // установим status_record, когда бухгалтер
            // заполнит дату оплаты payed_at
            if (!$this->getIsNewRecord()) {
                $this->updatePaidStatusRecordWhenIssetPayedAt();
            }
            
            // обновим цену товара по документам в USD, когда
            // бухгалетром будет заполнена цену товара по документам в BYN
            // по курсу на дату заполнения
            $this->updatePriceInvoiceUsdWhenIssetPriceInvoiceByn();
            
            return true;
        }

        return false;
    }
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['order_id', 'product_id', 'order_product_id', 'payment_method', 'delivery_method', 'price_product'], 'required'],
            [['order_id', 'product_id', 'order_product_id', 'created_at', 'updated_at', 'payed_at', 'created_by', 'updated_by'], 'integer'],
            [['payment_method'], 'in', 'range' => PaymentMethod::getConstantsByName()],
            [['delivery_method'], 'in', 'range' => DeliveryMethod::getConstantsByName()],
            [['status_record'], 'in', 'range' => RecordStatus::getConstantsByName()],
            [['status_invoice'], 'in', 'range' => InvoiceStatus::getConstantsByName()],
            [['price_invoice_byn'], 'filter', 'filter' => [$this, 'normalizePriceValue']],
            [['price_product', 'price_invoice_byn', 'price_invoice_usd'], 'number'],
            [['order_id'], 'exist', 'skipOnError' => true, 'targetClass' => Order::className(), 'targetAttribute' => ['order_id' => 'id']],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::className(), 'targetAttribute' => ['product_id' => 'id']],
            [['order_product_id'], 'exist', 'skipOnError' => true, 'targetClass' => OrderProduct::className(), 'targetAttribute' => ['order_product_id' => 'id']],
            [['payedAtDatePickerField'], 'date', 'format' => 'php:Y-m-d'],
        ];
    }
    
    /**
     * Удаляет пробелы и запятую заменяет на точку, т. е. приводит
     * значение к DECIMAL. Например, "1 234,56" -> "1234.56"
     * 
     * @param string $value
     * 
     * @return string
     */
    public function normalizePriceValue($value)
    {
        $valueWithoutSpaces = preg_replace('/\s/', '', $value);
        
        return str_replace(',', '.', $valueWithoutSpaces);
    }
    
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
            BlameableBehavior::class,
            /*[
                'class' => DateToTimeBehavior::class,
                'attribute' => 'payed_at',
                'format' => 'Y-m-d',
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_VALIDATE => 'payedAtDatePickerField',
                    ActiveRecord::EVENT_AFTER_FIND => 'payedAtDatePickerField',
                ],
            ],*/
        ];
    }
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('backend', 'Accounting id'),
            'order_id' => Yii::t('backend', 'Order id'),
            'product_id' => Yii::t('backend', 'Product id'),
            'payment_method' => Yii::t('backend', 'Payment method'),
            'delivery_method' => Yii::t('backend', 'Delivery method'),
            'status_record' => Yii::t('backend', 'Payment'),
            'status_invoice' => Yii::t('backend', 'Invoice'),
            'price_product' => Yii::t('backend', 'Price product'), // USD
            'price_invoice_byn' => Yii::t('backend', 'Price invoice in BYN'),
            'price_invoice_usd' => Yii::t('backend', 'Price invoice in USD'),
            'created_at' => Yii::t('backend', 'Created at'),
            'updated_at' => Yii::t('backend', 'Updated at'),
            'payed_at' => Yii::t('backend', 'Payed at'),
            'created_by' => Yii::t('backend', 'Created by'),
            'updated_by' => Yii::t('backend', 'Updated by'),
            'productVendorName' => Yii::t('backend', 'Vendor name'),
            'productBrandName' => Yii::t('backend', 'Brand name'),
            'productSku' => Yii::t('backend', 'Product sku'),
            'createdAtDatePickerField' => Yii::t('backend', 'Created at'),
            'payedAtDatePickerField' => Yii::t('backend', 'Payed at'),
            'orderProductSize' => Yii::t('backend', 'Order product size'),
        ];
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrder()
    {
        return $this->hasOne(Order::className(), ['id' => 'order_id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProduct()
    {
        return $this->hasOne(Product::className(), ['id' => 'product_id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrderProduct()
    {
        return $this
            ->hasOne(OrderProduct::className(), ['id' => 'order_product_id'])
            ->orWhere(['{{%order_product}}.status' => OrderProductStatus::getConstantsByName()])
        ;
    }
    
    /**
     * @param int $userId
     * 
     * @return \common\models\User
     */
    public function getUser($userId)
    {
        return User::findOne($userId);
    }
    
    /**
     * Создаст новую запись в таблице учёта на основе данных из товарной позиции в заказе
     * 
     * @param \common\models\OrderProduct $orderProduct
     * 
     * @throws \RuntimeException
     * 
     * @return false|\common\models\Accounting
     */
    public static function createRecordFromOrderProductWhenCourierStaffed(OrderProduct $orderProduct)
    {
        if ($orderProduct->staffed || $orderProduct->courier_status != CourierStatus::STAFFED) {
            return false;
        }
        
        $accounting = new self;
        
        $accounting->order_id = $orderProduct->order_id;
        $accounting->product_id = $orderProduct->product_id;
        $accounting->order_product_id = $orderProduct->id;
        $accounting->payment_method = $orderProduct->payment_method;
        $accounting->delivery_method = DeliveryMethod::OFFICIAL;
        
        $deliveryId = $orderProduct->order->delivery->id ?? null;

        if ($orderProduct->payment_method == PaymentMethod::CASH_PAYMENT) {
            $accounting->status_invoice = InvoiceStatus::ABSENCE_DOCUMENT;
        }
        
        // Простая почтовая пересылка (РФ) = неофициальные отправки в учёте
        if ($deliveryId == Delivery::RU_POSTAL_TRANSFER) {
            $accounting->delivery_method = DeliveryMethod::UNOFFICIAL;
        }
        
        $accounting->price_product = $orderProduct->product->getStartPrice();
        
        if ($accounting->validate() && $accounting->save()) {
            $orderProduct->updateAttributes(['staffed' => true]);
            
            return $accounting;
        }
        
        throw new \RuntimeException('In the record of a product position'
            . 'in the accounting table there was an error');
    }
    
    public function updatePaidStatusRecordWhenIssetPayedAt()
    {
        if ($this->payed_at) {
            $this->status_record = RecordStatus::PAID;
        }
    }
    
    public function updatePriceInvoiceUsdWhenIssetPriceInvoiceByn()
    {
        if ($this->price_invoice_byn) {
            $exchangeRate = ExchangeRate::findOne(['code' => 'BYN']);
            $this->price_invoice_usd = $this->price_invoice_byn / $exchangeRate->value;
        }
    }
    
    /**
     * Делает запрос в БД и считает среднее время оплаты в днях
     * 
     * @return string
     */
    public function getPayedDaysCountAverage()
    {
        $sql = <<<SQL
SELECT CEIL(
    AVG(
        (`payed_at` - `created_at`) / 86400)
    ) as `daysCountAverage`
FROM `accounting`
WHERE `created_at` IS NOT NULL
    AND `payed_at` IS NOT NULL
    AND `payed_at` > `created_at`;
SQL;
        
        $result = Yii::$app->db
            ->createCommand($sql)
            ->queryOne()
        ;
        
        $days = $result['daysCountAverage'];
        $decline = $this->declOfNum($days, ['день', 'дня', 'дней']);
        
        return sprintf('%d %s', $days, $decline); // ex.: 5 дней
    }
    
    /**
     * Склоняет числительные
     * 
     * @param int $number
     * @param array $declines
     * 
     * @return string
     */
    public function declOfNum($number, array $declines)
    {
        $cases = [2, 0, 1, 1, 1, 2];
        
        return $declines[($number % 100 > 4 && $number % 100 < 20) ? 2 : $cases[min($number % 10, 5)]];
    }
}
