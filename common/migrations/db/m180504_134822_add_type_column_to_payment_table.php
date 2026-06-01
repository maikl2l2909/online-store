<?php

use yii\db\Migration;

/**
 * Handles adding type to table `payment`.
 */
class m180504_134822_add_type_column_to_payment_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%payment}}', 'type', $this->integer()->comment('наложенный/предоплата'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%payment}}', 'type');
    }
}
