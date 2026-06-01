<?php

use yii\db\Migration;

/**
 * Handles adding updated_at to table `banner`.
 */
class m181129_140209_add_updated_at_column_to_banner_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('banner', 'updated_at', $this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('banner', 'updated_at');
    }
}
