<?php

use yii\db\Migration;

/**
 * Handles the creation of table `order_product`.
 */
class m170822_071244_create_order_product_table extends Migration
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

        $this->createTable('order_product', [
            'id' => $this->primaryKey(),
            'order_id' => $this->integer()->notNull(),
            'product_id' => $this->integer()->notNull(),
            'variants' => $this->text(),
            'price' => $this->decimal(10,2)->notNull(),
            'quantity' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-order_product_order_id', '{{%order_product}}', 'order_id');
        $this->addForeignKey('fk-order_product_order', '{{%order_product}}', 'order_id', '{{%order}}', 'id', 'cascade', 'cascade');

        $this->createIndex('idx-order_product_product_id', '{{%order_product}}', 'product_id');
        $this->addForeignKey('fk-order_product_product', '{{%order_product}}', 'product_id', '{{%product}}', 'id', 'cascade', 'cascade');
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('order_product');
    }
}
