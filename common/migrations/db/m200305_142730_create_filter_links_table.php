<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%filter_links}}`.
 */
class m200305_142730_create_filter_links_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%filter_links}}', [
            'id' => $this->primaryKey(),
            'filter_group_id' => $this->integer(),
            'link_text' => $this->string(255),
            'query_params' => $this->string(255),
            'alias' => $this->string(255),
            'status' => $this->boolean(),
            'click_counter' => $this->integer(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer()
        ]);

        $this->createIndex('idx-filter_links-filter_group_id', '{{%filter_links}}', 'filter_group_id');
        $this->addForeignKey('fk-filter_links-filter_group_id', '{{%filter_links}}', 'filter_group_id', '{{%filter_group}}', 'id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%filter_links}}');
    }
}
