<?php

use yii\db\Migration;

/**
 * Handles adding status to table `{{%vendor}}`.
 */
class m190731_065413_add_status_column_to_vendor_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('vendor', 'status', $this->boolean()->defaultValue(STATUS_ACTIVE));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('vendor', 'status');
    }
}
