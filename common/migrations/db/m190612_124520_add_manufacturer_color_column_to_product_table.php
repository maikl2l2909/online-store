<?php

use yii\db\Migration;

/**
 * Handles adding manufacturer_color to table `{{%product}}`.
 */
class m190612_124520_add_manufacturer_color_column_to_product_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('product', 'manufacturer_color', $this->string());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('product', 'manufacturer_color');
    }
}
