<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%sku}}`.
 */
class m191022_132702_add_quantity_reserved_stock_column_to_sku_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('sku', 'quantity_reserved_stock', $this->integer()->defaultValue(null)->after('quantity_manufacturer'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('sku', 'quantity_reserved_stock');
    }
}
