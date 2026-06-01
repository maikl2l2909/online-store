<?php

use yii\db\Migration;

/**
 * Handles the creation of table `category_photo`.
 */
class m170619_084027_create_category_photo_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }
        $this->createTable('{{%category_photo}}', [
            'id' => $this->primaryKey(),
            'category_id' => $this->integer()->notNull(),
            'path' => $this->string(1024)->notNull(),
            'base_url' => $this->string(),
            'type' => $this->string(),
            'size' => $this->integer(),
            'name' => $this->string(),
            'order' => $this->integer(),
            'created_at' => $this->integer(),
            'image_width' => $this->integer(4)->unsigned(),
            'image_height' => $this->integer(4)->unsigned(),

        ], $tableOptions);

        $this->createIndex('idx-category_photo_category_id', '{{%category_photo}}', 'category_id');
        $this->addForeignKey('fk-category_photo_category', '{{%category_photo}}', 'category_id', '{{%category}}', 'id', 'cascade', 'cascade');
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('category_photo');
    }
}
