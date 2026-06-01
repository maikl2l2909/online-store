<?php

use yii\db\Migration;

/**
 * Handles adding order to table `order`.
 */
class m180111_084146_add_order_column_to_order_status_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $this->addColumn('{{%order_status}}', 'order', $this->integer()->defaultValue(0)->comment('Порядок статусов для списков'));
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropColumn('{{%order_status}}', 'order');
    }
}
