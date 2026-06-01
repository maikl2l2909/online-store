<?php

use yii\db\Migration;

/**
 * Handles adding payment_date to table `order`.
 */
class m180111_093720_add_payment_date_column_to_order_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $this->addColumn('{{%order}}', 'payment_date', $this->integer()->defaultValue(null));
        $this->addColumn('{{%order}}', 'money_available', $this->integer()->defaultValue(null));
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropColumn('{{%order}}', 'payment_date');
        $this->dropColumn('{{%order}}', 'money_available');
    }
}
