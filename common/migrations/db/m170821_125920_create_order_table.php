<?php

use yii\db\Migration;

/**
 * Handles the creation of table `order`.
 */
class m170821_125920_create_order_table extends Migration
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

        $this->createTable('order', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'phone' => $this->string(18)->notNull(),
            'address' => $this->string(),
            'email' => $this->string(),
            'comment' => $this->string(),
            'created_at' => $this->integer(),
            'order_status_id' => $this->integer(5)->notNull()->defaultValue(1),
            'payment_id' => $this->integer(),
            'delivery_id' => $this->integer(),
        ], $tableOptions);

        $this->createIndex('idx-order_order_status_id', '{{%order}}', 'order_status_id');
        $this->addForeignKey('fk-order_order_status', '{{%order}}', 'order_status_id', '{{%order_status}}', 'id', 'cascade', 'cascade');

        $this->createIndex('idx-order_payment_id', '{{%order}}', 'payment_id');
        $this->addForeignKey('fk-order_payment', '{{%order}}', 'payment_id', '{{%payment}}', 'id', 'cascade', 'cascade');

        $this->createIndex('idx-order_delivery_id', '{{%order}}', 'delivery_id');
        $this->addForeignKey('fk-order_delivery', '{{%order}}', 'delivery_id', '{{%delivery}}', 'id', 'cascade', 'cascade');
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('order');
    }
}
