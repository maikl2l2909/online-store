<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%brand}}`.
 */
class m191011_114001_add_prepayment_column_to_brand_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('brand', 'prepayment', $this->boolean()->defaultValue(false));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('brand', 'prepayment');
    }
}
