<?php

use yii\db\Migration;

/**
 * Class m200316_125718_alter_query_params_column_to_filter_links_table
 */
class m200316_125718_alter_query_params_column_to_filter_links_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('filter_links', 'query_params', $this->string(2000));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200316_125718_alter_query_params_column_to_filter_links_table cannot be reverted.\n";

        return false;
    }
}
