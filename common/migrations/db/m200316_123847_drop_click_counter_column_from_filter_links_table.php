<?php

use yii\db\Migration;

/**
 * Handles dropping columns from table `{{%filter_links}}`.
 */
class m200316_123847_drop_click_counter_column_from_filter_links_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('filter_links', 'click_counter');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->addColumn('filter_links', 'click_counter', $this->integer());
    }
}
