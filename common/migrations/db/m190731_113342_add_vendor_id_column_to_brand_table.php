<?php

use yii\db\Migration;

/**
 * Handles adding vendor_id to table `{{%brand}}`.
 */
class m190731_113342_add_vendor_id_column_to_brand_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('brand', 'vendor_id', $this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('brand', 'vendor_id');
    }
}
