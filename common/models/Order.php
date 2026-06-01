<?php

namespace common\models;

use common\enums\CourierStatus;
use common\enums\OrderProductStatus;
use Yii;
use yii\behaviors\TimestampBehavior;
use common\enums\PriceType;
use yii\helpers\ArrayHelper;
use common\behaviors\DateToTimeBehavior;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "order".
 *
 * @property integer $id
 * @property string $name
 * @property string $phone
 * @property string $address
 * @property string $email
 * @property string $comment
 * @property integer $created_at
 * @property integer $order_status_id
 * @property integer $payment_id
 * @property integer $delivery_id
 * @property integer $user_id
 * @property integer $courier_id
 * @property integer $manager_id
 * @property integer $transport_company_id
 * @property float $delivery_cost
 * @property float $delivery_cost_ru
 * @property float $delivery_cost_by
 * @property float $delivery_cost_us
 * @property float $delivery_cost_total
 * @property boolean $payment_status
 * @property integer $payment_date
 * @property integer $money_available
 * @property integer $shipment_id
 * @property string $time_of_order_code
 * @property integer $time_of_order_rate
 * @property integer $sale
 * @property integer $order_source_id
 * @property string $order_region
 *
 * @property Delivery $delivery
 * @property OrderStatus $orderStatus
 * @property Payment $payment
 * @property SalesReceipt $salesReceipt
 * @property TransportCompany $transportCompany
 *
 * @property integer $deliveredToTheClientDate
 * @property integer $receivedByTheClientDate
 */
class Order extends ActiveRecord
{
    const ORDER_STATUS_DEFAULT = 1;
    
    /** @var int Количество единиц товара в заказе */
    public $productCount;
    
    /** @var string Дата в формате Y-m-d */
    public $sentAtDatePickerField;
    
    /** @var float Стоимость заказа (сумма всех базовых цен, без доставки) */
    public $orderCost;
    
    /** @var float Себестоимость заказа (сумма всех цен, без доставки) */
    public $orderPrimeCost;
    
    /** @var int Id способа доставки */
    public $deliveryMethod;
    
    /** @var int Id способа оплаты */
    public $paymentMethod;
    
    /** @var int Id статуса заказа */
    public $orderStatusType;

    /** @var bool */
    public $postRusAndTrackCodeEmpty = false;
    
    /** @var float|null */
    public $deliveryCost;
    
    /** @var int|null */
    public $turnoverDays;
    
    /** @var string Диапазон дат в формате /^.+\s\-\s.+$/ */
    public $sentAtDateRange;
    
    /** @var int Начало диапазона в UNIX timestamp */
    public $startSentAtDateRange;
    
    /** @var int Конец диапазона в UNIX timestamp */
    public $endSentAtDateRange;
    
    /** @var string Диапазон дат в формате /^.+\s\-\s.+$/ */
    public $payedAtDateRange;
    
    /** @var int Начало диапазона в UNIX timestamp */
    public $startPayedAtDateRange;
    
    /** @var int Конец диапазона в UNIX timestamp */
    public $endPayedAtDateRange;
    
    /** @var float Итоговая стоимость заказа */
    public $totalCost;

    public $day; // для виджета Лиды
    public $ordersDay; // для виджета Лиды

    public $orderCount;
    public $averageCheck;
    public $averageOrderProduct;
    public $deliveryCountry;

    public $deliveredToTheClientDate, $receivedByTheClientDate;

    public  $date,
        $madeOrders,
        $notSentOrders,
        $archiveOrders,
        $CV1,
        $sentOrders;
    
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'order';
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes); //

        $order  = Yii::$app->request->post()['Order'] ?? NULL;

        if (isset($order) && (int)$order['order_status_id'] != (int)$changedAttributes['order_status_id']) {
            if ($order['order_status_id'] == 5) {
                if (!empty($this->track_code) && !empty($this->transport_company_id)) {
                    $this->statusChange($order['order_status_id']);
                }
                if (empty($this->track_code) && $this->transport_company_id == TransportCompany::POST_OF_RUSSIA) {
                    $this->postRusAndTrackCodeEmpty = true;
                    $this->statusChange($order['order_status_id']);
                }
            } else {
                $this->statusChange($order['order_status_id']);
            }
        }

        // Изменение статуса из view
        $status = Yii::$app->request->post('value') ?? NULL;
        if ($status == 5 && empty($this->track_code)) {
            $this->postRusAndTrackCodeEmpty = true;
        }
        $this->statusChange($status);

        // изменение статуса оплаты
        $id = Yii::$app->request->post('id');
        $name = Yii::$app->request->post('name') ?? NULL;
        $value = Yii::$app->request->post('value') ?? NULL;

        // если статус оплаты меняется на Оплачено и есть товары со статусами Забираем 99% -> меняем статус на Забираем 100%
        if ($name == 'payment_status' && $value == 1) {
            $order = self::findOne($id);
            $orderProducts = $order->getOrderProducts()->where(['courier_status' => [CourierStatus::TAKE_AWAY], 'status' => OrderProductStatus::ACTIVE])->all();
            if (isset($order) && $orderProducts) {
                foreach ($orderProducts as $orderProduct) {
                    $orderProduct->updateAttributes(['courier_status' => CourierStatus::IN_PROCESSING]);
                }
            }
        }
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::className(),
                'updatedAtAttribute' => false
            ],
            [
                'class' => DateToTimeBehavior::class,
                'attribute' => 'sent_at',
                'format' => 'Y-m-d',
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_VALIDATE => 'sentAtDatePickerField',
                    ActiveRecord::EVENT_AFTER_FIND => 'sentAtDatePickerField',
                ],
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name', 'phone'], 'required'],
            [['created_at', 'order_status_id', 'payment_id', 'delivery_id', 'shipment_id', 'price_type', 'manager_id', 'user_id', 'courier_id', 'sent_at', 'payment_date', 'money_available', 'sale', 'order_source_id'], 'integer'],
            [['currency_code', 'time_of_order_code'], 'string', 'max' => 3],
            [['currency_rate', 'time_of_order_rate'], 'trim'],
            [['currency_rate', 'time_of_order_rate'], 'number'],
            [['name', 'address', 'email', 'comment', 'comment_private', 'order_region'], 'string', 'max' => 255],
            [['phone'], 'string', 'max' => 18],
            [['delivery_id'], 'exist', 'skipOnError' => true, 'targetClass' => Delivery::className(), 'targetAttribute' => ['delivery_id' => 'id']],
            [['order_status_id'], 'exist', 'skipOnError' => true, 'targetClass' => OrderStatus::className(), 'targetAttribute' => ['order_status_id' => 'id']],
            [['payment_id'], 'exist', 'skipOnError' => true, 'targetClass' => Payment::className(), 'targetAttribute' => ['payment_id' => 'id']],
            [['sentAtDatePickerField'], 'date', 'format' => 'php:Y-m-d'],
            [['postRusAndTrackCodeEmpty', 'changed_wholesale_price_type', 'payment_status'], 'boolean'],
            ['address', 'filter', 'filter' => function ($value) { return preg_replace('/([,.;]|[0-9^,]+)\s*/', "$1 ", $value); }],
            [['postal_code'], 'integer'],
            [['address'], 'trim'],
            /*dadata*/[['dadata_address_qc', 'dadata_address_qc_complete', 'dadata_address_qc_house'], 'integer'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'Order ID'),
            'name' => Yii::t('common', 'Customer Name'),
            'phone' => Yii::t('common', 'Phone'),
            'address' => Yii::t('common', 'Address'),
            'email' => Yii::t('common', 'Email'),
            'comment' => Yii::t('common', 'Comment'),
            'created_at' => Yii::t('common', 'Order Created At'),
            'order_status_id' => Yii::t('common', 'Order Status ID'),
            'payment_id' => Yii::t('common', 'Payment ID'),
            'delivery_id' => Yii::t('common', 'Delivery ID'),
            'comment_private' => Yii::t('common', 'Comment Private'),
            'manager_id' => Yii::t('common', 'Manager'),
            'currency_code' => Yii::t('common', 'Currency'),
            'currency_rate' => Yii::t('common', 'Rate to USD'),
            'delivery_cost' => Yii::t('common', 'Delivery Cost'),
            'delivery_cost_ru' => Yii::t('common', 'Delivery Cost RU'),
            'delivery_cost_by' => Yii::t('common', 'Delivery Cost BY'),
            'delivery_cost_us' => Yii::t('common', 'Delivery Cost US'),
            'delivery_cost_total' => Yii::t('common', 'Delivery Cost Total'),
            'track_code' => Yii::t('common', 'Track Code'),
            'priceTypeName' => Yii::t('common', 'Price Type'),
            'productCount' => Yii::t('backend', 'Product count'),
            'courier_id' => Yii::t('common', 'Courier'),
            'sent_at' => Yii::t('common', 'Sent at'),
            'sentAtDatePickerField' => Yii::t('common', 'Sent at'),
            'orderCost' => Yii::t('common', 'Order cost'),
            'orderPrimeCost' => Yii::t('common', 'Order prime cost'),
            'deliveryMethod' => Yii::t('common', 'Delivery Method'),
            'paymentMethod' => Yii::t('common', 'Payment Method'),
            'orderStatusType' => Yii::t('common', 'Order Status ID'),
            'payment_date' => Yii::t('common', 'Payment date'),
            'payment_status' => Yii::t('common', 'Payment status'),
            'money_available' => Yii::t('common', 'Money available'),
            'sale' => Yii::t('common', 'Sale'),
            'order_source_id' => Yii::t('common', 'Order Source Id'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrderSource()
    {
        return $this->hasOne(OrderSource::class, ['id' => 'order_source_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRegionDefinition()
    {
        return $this->hasOne(RegionDefinition::class, ['postal_code' => 'order_region']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDelivery()
    {
        return $this->hasOne(Delivery::className(), ['id' => 'delivery_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getResponsible()
    {
        return $this->hasOne(User::className(), ['id' => 'manager_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrderStatus()
    {
        return $this->hasOne(OrderStatus::className(), ['id' => 'order_status_id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrderProducts()
    {
        return $this->hasMany(OrderProduct::className(), ['order_id' => 'id']);
    }

    public function getOrderSubtotal()
    {
        $orderSubtotal = null;
        foreach ($this->orderProducts as $orderProduct) {
            $orderSubtotal += $orderProduct->price_retail_final;
        }
        return $orderSubtotal;
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPayment()
    {
        return $this->hasOne(Payment::className(), ['id' => 'payment_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCourier()
    {
        return $this->hasOne(User::className(), ['id' => 'courier_id']);
    }

    /**
     * Возвращает название типа цены по числовому значению
     * @return string
     */
    public function getPriceTypeName()
    {
        return (new PriceType())->getPriceType($this->price_type);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTransportCompany()
    {
        return $this->hasOne(TransportCompany::className(), ['id' => 'transport_company_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPrintCondition()
    {
        return $this->hasOne(PrintCondition::class, ['order_id' => 'id']);
    }

    /**
     * Проверяем статус заказа, чтобы разрешить/запретить пользователю редактировать позиции заказа
     * @return bool
     */
    public function canUpdatePositions ()
    {
        // когда добавим больше статусов, нужно будет фильтровать по списку []
        return $this->order_status_id < 2 ? true : false;
    }

    /**
     * Возвращает стоимость доставки для клиента в USD
     * @return integer
     */
    public function getDeliveryCostUSD ()
    {
        return $this->delivery_cost / ExchangeRate::find()->where(['code' => $this->currency_code])->one()->value;
    }

    /**
     * @inheritdoc
     * @return \common\models\query\OrderQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\OrderQuery(get_called_class());
    }

    public static function create($name, $phone, $address, $email, $comment = null, $deliveryId, $paymentId)
    {
        $order = new static();
        $order->name = $name;
        $order->phone = $phone;
        $order->address = $address;
        $order->email = $email;
        $order->comment = $comment;
        $order->order_status_id = self::ORDER_STATUS_DEFAULT;
        $order->delivery_id = $deliveryId;
        $order->payment_id = $paymentId;

        return $order;
    }

    public function statusChange($statusId)
    {
        $orderStatus = OrderStatus::findOne($statusId);

        switch ($statusId) {
            case '3':
                $title    = 'Заказ №' . $this->id . ', статус: ' . $orderStatus->name;
                $template = 'status-is-completed';
                $this->sendEmailStatusChange($title, $template);
                break;
            case '4':
                $title    = 'Заказ №' . $this->id . ', статус: ' . $orderStatus->name;
                $template = 'status-ready-to-pay';
                $this->sendEmailStatusChange($title, $template);
                break;
            case '5':
                $title    = 'Заказ №' . $this->id . ', статус: ' . $orderStatus->name;
                $template = 'status-sent';
                $this->sendEmailStatusChange($title, $template);
                break;
        }
    }

    public function sendEmailStatusChange($title, $template)
    {
        if (empty($this->email)) {
            return false;
        }
        
        return Yii::$app->mailer
            ->compose(['html' => $template . '.php'], ['orderProducts' => OrderProduct::findAll(['order_id' => $this->id]), 'postRusAndTrackCodeEmpty' => $this->postRusAndTrackCodeEmpty])
            ->setTo($this->email)
            ->setFrom(env('ROBOT_EMAIL'))
            ->setSubject($title)
            ->send()
        ;
    }

    public function setResponsible()
    {
        $this->manager_id = Yii::$app->user->id;
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesReceipt()
    {
        return $this->hasOne(SalesReceipt::class, ['order_id' => 'id']);
    }
}
