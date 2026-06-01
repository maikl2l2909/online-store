<?php

use yii\db\Migration;

/**
 * Handles adding manufacturer_price to table `{{%sku}}`.
 */
class m190726_083724_add_manufacturer_price_column_to_sku_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('sku', 'manufacturer_price', $this->decimal(8, 2));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('sku', 'manufacturer_price');
    }
}
