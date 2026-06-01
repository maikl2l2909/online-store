<?php

use yii\db\Migration;

/**
 * Handles adding payment_status to table `order`.
 */
class m180426_133141_add_payment_status_column_to_order_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%order}}', 'payment_status', $this->boolean()->notNull()->after('sent_at'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%order}}', 'payment_status');
    }
}
