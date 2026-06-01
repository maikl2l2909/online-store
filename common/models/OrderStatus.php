<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "order_status".
 *
 * @property integer $id
 * @property string $name
 * @property integer $order
 *
 * @property Order[] $orders
 */
class OrderStatus extends \yii\db\ActiveRecord
{
    // extended button statuses
    const ACTUAL = 0;
    
    // statuses in database
    const ADOPTED = 1; // принят
    const PROCESSING = 2; // наличие уточнено
    const EQUIPMENT = 3; // согласован с клиентом
    //const READY = 4; // товар готов к оплате
    const SENT = 5; // товар отправлен клиенту
    const ARCHIVED = 6; // в архиве
    const READY_TO_SENT = 7; // Готов к отправке
    const AVAILABILITY_REQUESTED  = 8; // запрошено наличие
    const COULD_BE_COLLECTED = 9; // можно собирать
    const ORDER_IS_COLLECTED = 10; // заказ собран
    const DOCUMENTS_PREPARED = 11; // Документы подготовлены
    const DELIVERED_TO_THE_CLIENT = 13; // Доставлен клиенту
    const RECEIVED_BY_THE_CLIENT = 12; // Получен клиентом
    const SENTED_TO_US = 14; // Отправлен нам
    
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'order_status';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name', 'order'], 'required'],
            [['order'], 'integer'],
            [['name'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'name' => Yii::t('common', 'Name'),
            'order' => Yii::t('common', 'Order')
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrders()
    {
        return $this->hasMany(Order::className(), ['order_status_id' => 'id']);
    }

    public static function getOrderStatusColumn()
    {
        return self::find()
            ->select(['name', 'id'])
            ->orderBy('order')
            ->indexBy('id')
            ->column()
        ;
    }
    
    public static function getOrderStatusColumnWithExtended()
    {
        $data = self::getOrderStatusColumn();
        
        return [self::ACTUAL => 'Актуальные'] + $data;
    }
    
    public static function getActualStatuses()
    {
        return [
            self::ADOPTED,
            self::PROCESSING,
            self::EQUIPMENT,
            self::AVAILABILITY_REQUESTED,
            self::READY_TO_SENT,
            //self::READY,
            self::SENT,
            self::COULD_BE_COLLECTED,
            self::ORDER_IS_COLLECTED
        ];
    }
    
    /**
     * @inheritdoc
     * @return \common\models\query\OrderStatusQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\OrderStatusQuery(get_called_class());
    }
    
    /**
     * Получит имя константы статуса
     * @param int $orderStatusId
     * @return string
     */
    public static function getLabel($orderStatusId)
    {
        return (new \yii\db\Query)
            ->from('{{%order_status}}')
            ->select(['name'])
            ->where(['id' => $orderStatusId])
            ->scalar()
        ;
    }
}
