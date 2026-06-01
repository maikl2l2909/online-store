<?php

use yii\db\Migration;

/**
 * Handles adding return_policy to table `vendor`.
 */
class m190116_140906_add_return_policy_column_to_vendor_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('vendor','return_policy', $this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('vendor', 'return_policy');
    }
}
