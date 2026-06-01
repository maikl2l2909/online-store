<?php

use yii\db\Migration;

/**
 * Handles the creation of table `sales_receipt`.
 */
class m180216_114407_create_sales_receipt_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('sales_receipt', [
            'id' => $this->primaryKey(),
            'order_id' => $this->integer()->notNull(),
            'check_number' => $this->integer()->notNull(),
            'created_at' => $this->integer()->defaultValue(null)->comment('Дата печати товарного чека'),
        ], $tableOptions);

        $this->createIndex('idx-sales_receipt_order_id', '{{%sales_receipt}}', 'order_id');
        $this->addForeignKey('fk-sales_receipt_order', '{{%sales_receipt}}', 'order_id', '{{%order}}', 'id', 'cascade', 'cascade');
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('sales_receipt');
    }
}
