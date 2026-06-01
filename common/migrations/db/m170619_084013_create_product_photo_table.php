<?php

use yii\db\Migration;

/**
 * Handles the creation of table `product_photo`.
 */
class m170619_084013_create_product_photo_table extends Migration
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
        $this->createTable('{{%product_photo}}', [
            'id' => $this->primaryKey(),
            'product_id' => $this->integer()->notNull(),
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

        $this->createIndex('idx-product_photo_product_id', '{{%product_photo}}', 'product_id');
        $this->addForeignKey('fk-product_photo_product', '{{%product_photo}}', 'product_id', '{{%product}}', 'id', 'cascade', 'cascade');
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('product_photo');
    }
}
