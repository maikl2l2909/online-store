<?php

use yii\db\Migration;

/**
 * Handles the creation of table `delivery`.
 */
class m170821_125837_create_delivery_table extends Migration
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

        $this->createTable('delivery', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
        ], $tableOptions);

        $this->insert('{{%delivery}}', [
            'name' => 'Простая почтовая пересылка',
        ]);
        $this->insert('{{%delivery}}', [
            'name' => 'Курьерская доставка',
        ]);
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('delivery');
    }
}
