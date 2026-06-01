<?php

use yii\db\Migration;

/**
 * Handles the creation of table `banner_photo`.
 */
class m171017_120304_create_banner_photo_table extends Migration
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

        $this->createTable('{{%banner_photo}}', [
            'id'         => $this->primaryKey(),
            'banner_id'  => $this->integer()->notNull(),
            'path'       => $this->string()->notNull(),
            'base_url'   => $this->string()->notNull(),
            'type'       => $this->string()->notNull(),
            'size'       => $this->integer()->notNull(),
            'name'       => $this->string()->notNull(),
            'order'      => $this->integer(),
            'created_at' => $this->integer(),
        ], $tableOptions);


        $this->createIndex('idx-banner_photo_banner_id', '{{%banner_photo}}', 'banner_id');
        $this->addForeignKey('fk-banner_photo_banner', '{{%banner_photo}}', 'banner_id', '{{%banner}}', 'id', 'cascade', 'cascade');
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('banner_photo');
    }
}
