<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%product_size}}`.
 */
class m191129_075825_add_created_at_and_created_by_columns_to_product_size_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('product_size', 'created_at', $this->integer());
        $this->addColumn('product_size', 'created_by', $this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('product_size', 'created_at');
        $this->dropColumn('product_size', 'created_by ');
    }
}
