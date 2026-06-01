<?php

namespace common\models;

use Yii;

use common\enums\{PriceType, CourierStatus, PaymentMethod, OrderProductStatus, RecordStatus, OrderProductVendorStatus};
use common\models\query\OrderProductQuery;

/**
 * This is the model class for table "order_product".
 *
 * @property integer $id
 * @property integer $order_id
 * @property integer $product_id
 * @property string $variants
 * @property string $price
 * @property integer $quantity
 * @property integer $vendor_status
 * @property integer $sale
 * @property integer $safe_price_retail_final
 * @property integer $safe_price_wholesale_final
 * @property string $size
 * @property string $courier_status
 * @property string $courier_comment
 * @property string $vendor_comment
 * @property boolean $payment_method
 *
 * @property Order $order
 * @property Product $product
 */
class OrderProduct extends \yii\db\ActiveRecord
{
    public $countGroupProduct;
    
    public $productName;

    public $countOrderProducts; // всего товаров в заказе
    public $countOrderProductsInProcessing; // ('Забираем 100 %')
    
    /**
     * @var int|float Итоговая цена товара
     */
    public $priceFinal;
    
    /**
     * @var int Количество товаров производителя
     * @see \courier\models\search\VendorSearch
     */
    public $vendorOrderProductCount;
    
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'order_product';
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        // id из backend/order/view приходит
        $orderProductId  = Yii::$app->request->post('id') ?? NULL;

        // orderProductId из кабинета курьера
        if (!$orderProductId) {
            $orderProductId = Yii::$app->request->post('orderProductId') ?? NULL;
        }

        if ($orderProductId) {
            $orderProduct = OrderProduct::findOne($orderProductId);
            $order = $orderProduct->order;

            // если у всех продуктов статус 'У курьера' или 'На складе' то заказу ставим статус 'Заказ собран'
            if ($order->getOrderProducts()->count() == $orderProduct->order->getOrderProducts()->where(['courier_status' => [CourierStatus::STAFFED, CourierStatus::IN_STOCK], 'status' => OrderProductStatus::ACTIVE])->count()) {
                /*log*/$this->writeLog($order->id, OrderStatus::ORDER_IS_COLLECTED, $order->order_status_id);
                /*log*/\common\models\OrderStatusChangeLog::logRaw($order->id, OrderStatus::ORDER_IS_COLLECTED, $order->order_status_id);
                $order->updateAttributes(['order_status_id' => OrderStatus::ORDER_IS_COLLECTED]);
            }
        }
    }
    
    private function writeLog($id, $currentStatus, $previousStatus)
    {
        \Yii::$app->commandBus->handle(new \common\events\OrderStatusChangedLogCommand([
            'id' => $id,
            'currentStatus' => $currentStatus,
            'previousStatus' => $previousStatus,
        ]));
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['order_id', 'product_id', 'quantity'], 'required'],
            [['order_id', 'product_id', 'quantity', 'stocked_at', 'countGroupProduct', 'countOrderProducts', 'countOrderProductsInProcessing', 'sale'], 'integer'],
            [['variants', 'size', 'courier_comment', 'vendor_comment'], 'string'],
            [['price_retail_final', 'price_wholesale_final'], 'required'],
            [['price_retail_final', 'price_wholesale_final'], 'number'],
            [['price', 'price_discount', 'safe_price_retail_final', 'safe_price_wholesale_final'], 'number'],
            [['price_discount_active'], 'boolean'],
            [['courier_status'], 'in', 'range' => CourierStatus::getConstantsByName()],
            [['payment_method'], 'in', 'range' => PaymentMethod::getConstantsByName()],
            [['status'], 'in', 'range' => OrderProductStatus::getConstantsByName()],
            [['vendor_status'], 'in', 'range' => OrderProductVendorStatus::getConstantsByName()],
            [['order_id'], 'exist', 'skipOnError' => true, 'targetClass' => Order::className(), 'targetAttribute' => ['order_id' => 'id']],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::className(), 'targetAttribute' => ['product_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'order_id' => Yii::t('common', 'Order ID'),
            'product_id' => Yii::t('common', 'Product ID'),
            'variants' => Yii::t('common', 'Variants'),
            'quantity' => Yii::t('common', 'Quantity'),
            'size' => Yii::t('common', 'Size'),
            'stocked_at' => Yii::t('backend', 'Date of receipt to the warehouse'),
            'courier_status' => Yii::t('common', 'Courier Status'),
            'courier_comment' => Yii::t('common', 'Courier Comment'),
            'payment_method' => Yii::t('common', 'Тип платежа'),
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
     * @inheritdoc
     * @return \common\models\query\OrderProductQuery the active query used by this AR class.
     */
    public static function find()
    {
        $orderProductQuery = new OrderProductQuery(get_called_class());
        
        return $orderProductQuery->active();
    }
    
    public function cancel()
    {
        // ставим статус "Отменён" в {{%order_product}}.status
        $this->updateAttributes(['status' => OrderProductStatus::CANCELED]);
        
        // ставим статус "Отмена" в {{%accounting}}.status_record
        $accounting = Accounting::findOne(['order_product_id' => $this->id]);
        $accounting->updateAttributes(['status_record' => RecordStatus::CANCEL]);
    }
    
    public function markDeleted()
    {
        $this->updateAttributes([
            'status' => OrderProductStatus::DELETED,
        ]);
    }

    public function RevertModelToOrder()
    {
        $this->updateAttributes([
            'status' => OrderProductStatus::ACTIVE,
        ]);
    }

    public static function create($orderId, $productId, $variants = null, $priceRetailFinal, $priceWholesaleFinal, $quantity, $size, $price, $priceDiscount, $priceDiscountActive)
    {
        $orderProduct = new static();
        $orderProduct->order_id = $orderId;
        $orderProduct->product_id = $productId;
        $orderProduct->variants = $variants;
        $orderProduct->price_retail_final = $priceRetailFinal;
        $orderProduct->price_wholesale_final = $priceWholesaleFinal;
        $orderProduct->quantity = $quantity;
        $orderProduct->size = $size;
        $orderProduct->price = $price;
        $orderProduct->price_discount = $priceDiscount;
        $orderProduct->price_discount_active = $priceDiscountActive;
        $orderProduct->safe_price_retail_final = $priceRetailFinal;
        $orderProduct->safe_price_wholesale_final = $priceWholesaleFinal;

        return $orderProduct;
    }
    
    /**
     * Получит финальную цену товара на момент оформления заказа в валюте заказа.
     * Цена может быть розничной или оптовой. Они сохраняются в момент заказа и
     * не могут быть изменены.
     * 
     * @param float $currencyRate
     * @param int $priceType
     * 
     * @throws LogicException
     * 
     * @return float
     */
    public function getFinalPrice($currencyRate, $priceType)
    {
        $finalPrice = ($priceType === PriceType::RETAIL)
            ? $this->price_retail_final
            : (($priceType === PriceType::WHOLESALE)
                ? $this->price_wholesale_final
                : false);
        
        if (false === $finalPrice) {
            throw new \LogicException('Финальная цена товара должна быть розничной или оптовой.');
        }
        
        return $finalPrice * $currencyRate;
    }

    public function getSafeFinalPrice($currencyRate, $priceType)
    {
        $finalPrice = ($priceType === PriceType::RETAIL)
            ? $this->safe_price_retail_final
            : (($priceType === PriceType::WHOLESALE)
                ? $this->safe_price_wholesale_final
                : false);

        if (false === $finalPrice) {
            throw new \LogicException('Финальная цена товара должна быть розничной или оптовой.');
        }

        return $finalPrice * $currencyRate;
    }

}
