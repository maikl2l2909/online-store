<?php

use yii\db\Migration;

/**
 * Handles the creation of table `product_type_attribute`.
 * Has foreign keys to the tables:
 *
 * - `product_type`
 * - `attribute`
 */
class m170616_104139_create_junction_table_for_product_type_and_attribute_tables extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $this->createTable('{{%product_type_attribute}}', [
            'product_type_id' => $this->integer()->notNull(),
            'attribute_id' => $this->integer()->notNull(),
        ]);

        $this->createIndex('idx-product_type_attribute_product_type_id','{{%product_type_attribute}}', 'product_type_id');
        $this->createIndex('idx-product_type_attribute_attribute_id', '{{%product_type_attribute}}', 'attribute_id');

        $this->addForeignKey('fk-product_type_attribute_product_type_id', '{{%product_type_attribute}}', 'product_type_id', '{{%product_type}}', 'id', 'CASCADE');
        $this->addForeignKey('fk-product_type_attribute_attribute_id', '{{%product_type_attribute}}', 'attribute_id', '{{%attribute}}', 'id', 'CASCADE');
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('product_type_attribute');
    }
}
