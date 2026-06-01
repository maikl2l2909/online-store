<?php

use yii\db\Migration;

/**
 * Handles adding shipment_id to table `order`.
 */
class m180521_114734_add_shipment_id_column_to_order_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%order}}', 'shipment_id', $this->integer());

        $this->createIndex('idx-order_shipment_id', '{{%order}}', 'shipment_id');
        $this->addForeignKey('fk-order_shipment', '{{%order}}', 'shipment_id', '{{%shipment}}', 'id', 'cascade', 'cascade');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%order}}', 'shipment_id');
    }
}
