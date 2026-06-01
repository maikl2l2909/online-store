<?php

use yii\db\Migration;

/**
 * Class m180523_133447_change_foreign_key_for_shipment_id_in_order_table
 */
class m180523_133447_change_foreign_key_for_shipment_id_in_order_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropForeignKey('fk-order_shipment', '{{%order}}');
        $this->dropIndex('idx-order_shipment_id', '{{%order}}');

        $this->createIndex('idx-order_shipment_id', '{{%order}}', 'shipment_id');
        $this->addForeignKey('fk-order_shipment', '{{%order}}', 'shipment_id', '{{%shipment}}', 'id', 'set null');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {

    }

}
