<?php

use yii\db\Migration;

/**
 * Handles the creation of table `shipment_report`.
 */
class m180829_090325_create_shipment_report_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('shipment_report', [
            'id' => $this->primaryKey(),
            'shipment_id' => $this->integer(),
            'data' => $this->text(),
        ], $tableOptions);

        $this->createIndex('idx-shipment_report_shipment', '{{%shipment_report}}', 'shipment_id');
        $this->addForeignKey('fk-shipment_report_shipment', '{{%shipment_report}}', 'shipment_id', '{{%shipment}}', 'id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('shipment_report');
    }
}
