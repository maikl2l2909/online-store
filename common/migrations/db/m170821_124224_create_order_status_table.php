<?php

use yii\db\Migration;

/**
 * Handles the creation of table `order_status`.
 */
class m170821_124224_create_order_status_table extends Migration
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

        $this->createTable('order_status', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
        ], $tableOptions);

        $this->insert('{{%order_status}}', [
            'name' => 'Принят',
        ]);
        $this->insert('{{%order_status}}', [
            'name' => 'В обработке',
        ]);
        $this->insert('{{%order_status}}', [
            'name' => 'Комплектация',
        ]);
        $this->insert('{{%order_status}}', [
            'name' => 'Готов к оплате',
        ]);
        $this->insert('{{%order_status}}', [
            'name' => 'Отправлен',
        ]);
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('order_status');
    }
}
