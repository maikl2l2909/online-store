<?php

use yii\db\Migration;

/**
 * Handles adding user_id to table `order`.
 */
class m170918_143239_add_user_id_column_to_order_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%order}}', 'user_id', $this->integer()->defaultValue(null)->comment('Пользователь'));
    }

    public function down()
    {
        $this->dropColumn('{{%order}}', 'user_id');
    }
}
