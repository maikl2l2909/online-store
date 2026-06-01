<?php

use yii\db\Migration;

/**
 * Handles the creation of table `color`.
 */
class m170824_080859_create_color_table extends Migration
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

        $this->createTable('color', [
            'id' => $this->primaryKey(),
            'name'  => $this->string()->notNull(),
            'hex' => $this->string()->notNull(),
        ], $tableOptions);

    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('color');
    }
}
