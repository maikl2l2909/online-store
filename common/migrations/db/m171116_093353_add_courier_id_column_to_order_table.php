<?php

use yii\db\Migration;

/**
 * Handles adding courier_id to table `order`.
 */
class m171116_093353_add_courier_id_column_to_order_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $this->addColumn('{{%order}}', 'courier_id', $this->integer());

        $this->createIndex('idx-order_courier_user_id', '{{%order}}', 'courier_id');
        $this->addForeignKey('fk-order_courier_user', '{{%order}}', 'courier_id', '{{%user}}', 'id', 'cascade', 'cascade');
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropColumn('{{%order}}', 'courier_id');
    }
}
