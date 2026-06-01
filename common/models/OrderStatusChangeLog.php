<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;
use common\models\Order;
use common\models\OrderStatus;
use common\commands\OrderStatusChangeLogCommand;

class OrderStatusChangeLog extends ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%order_status_change_log}}';
    }
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['order_id', 'current_order_status_id', 'changed_at'], 'required'],
            [['order_id', 'current_order_status_id', 'previous_order_status_id', 'changed_at'], 'integer'],
            [['order_id'], 'exist', 'skipOnError' => true, 'targetClass' => Order::class, 'targetAttribute' => ['order_id' => 'id']],
            [['current_order_status_id'], 'exist', 'skipOnError' => true, 'targetClass' => OrderStatus::class, 'targetAttribute' => ['current_order_status_id' => 'id']],
            [['previous_order_status_id'], 'exist', 'skipOnError' => true, 'targetClass' => OrderStatus::class, 'targetAttribute' => ['previous_order_status_id' => 'id']],
        ];
    }
    
    /**
     * @param int $orderId
     * @param int $currentOrderStatusId
     * @param int|null $previousOrderStatusId
     * 
     * @return bool
     */
    public static function create(int $orderId, int $currentOrderStatusId, int $previousOrderStatusId = null)
    {
        $orderStatusChangeLog = new self;
        
        $orderStatusChangeLog->order_id = $orderId;
        $orderStatusChangeLog->current_order_status_id = $currentOrderStatusId;
        $orderStatusChangeLog->previous_order_status_id = $previousOrderStatusId;
        $orderStatusChangeLog->changed_at = time();
        
        return $orderStatusChangeLog->save();
    }
    
    /**
     * @param Order $order
     * @param bool $isNewRecord
     * 
     * @return bool
     */
    public static function log(Order $order, bool $isNewRecord = false)
    {
        if (empty($order->id) || empty($order->order_status_id)) {
            throw new \LogicException(
                'Нельзя залогировать изменение статуса, '
                . 'если не заданы поля {{%order}}.id и {{%order}}.order_status_id '
                . 'в модели \\common\\models\\Order'
            );
        }
        
        if ($order->isAttributeChanged('order_status_id') || $isNewRecord) {
            return self::logRaw(
                $order->getAttribute('id'),
                $order->getAttribute('order_status_id'),
                $isNewRecord
                    ? null
                    : $order->getOldAttribute('order_status_id')
            );
        }
        
        return false;
    }
    
    /**
     * @param int $orderId
     * @param int $currentOrderStatusId
     * @param int|null $previousOrderStatusId
     * 
     * @return bool
     */
    public static function logRaw(int $orderId, int $currentOrderStatusId, int $previousOrderStatusId = null)
    {
        return Yii::$app->commandBus->handle(new OrderStatusChangeLogCommand([
            'order_id' => $orderId,
            'current_order_status_id' => $currentOrderStatusId,
            'previous_order_status_id' => $previousOrderStatusId,
        ]));
    }
}
