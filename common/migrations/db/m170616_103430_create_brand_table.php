<?php

use yii\db\Migration;

/**
 * Handles the creation of table `brand`.
 */
class m170616_103430_create_brand_table extends Migration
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
        $this->createTable('{{%brand}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'slug' => $this->string(150)->notNull(),
            'photo_base_url' => $this->string(),
            'photo_path' => $this->string(),
            'description' => $this->text(),
            'status' => $this->boolean(),
        ], $tableOptions);
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('brand');
    }
}
