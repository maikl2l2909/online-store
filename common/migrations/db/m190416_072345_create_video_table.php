<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%video}}`.
 */
class m190416_072345_create_video_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%video}}', [
            'id' => $this->primaryKey(),
            'product_id' => $this->integer()->notNull(),
            'link' => $this->string(1024),
        ], $tableOptions);

        $this->createIndex('fk_video_product_id', '{{%video}}', 'product_id');
        $this->addForeignKey('fk_video_product', '{{%video}}', 'product_id', '{{%product}}', 'id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%video}}');
    }
}
