<?php

use yii\db\Migration;

/**
 * Handles the creation of table `product_type_size`.
 */
class m170823_112501_create_product_type_size_table extends Migration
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

        $this->createTable('{{%product_type_size}}', [
            'product_type_id' => $this->integer()->notNull(),
            'size_id' => $this->integer()->notNull(),
            'PRIMARY KEY(product_type_id, size_id)',
        ], $tableOptions);

        $this->createIndex('idx-product_type_size_product_type_id', '{{%product_type_size}}', 'product_type_id');
        $this->addForeignKey('fk-product_type_size_product_type', '{{%product_type_size}}', 'product_type_id', '{{%product_type}}', 'id', 'cascade', 'cascade');

        $this->createIndex('idx-product_type_size_size_id', '{{%product_type_size}}', 'size_id');
        $this->addForeignKey('fk-product_type_size_size', '{{%product_type_size}}', 'size_id', '{{%size}}', 'id', 'cascade', 'cascade');
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('product_type_size');
    }
}
