<?php

use yii\db\Migration;

/**
 * Handles the creation of table `payment`.
 */
class m170821_125826_create_payment_table extends Migration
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

        $this->createTable('payment', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
        ], $tableOptions);

        $this->insert('{{%payment}}', [
            'name' => 'Наложный платёж',
        ]);
        $this->insert('{{%payment}}', [
            'name' => 'Предоплата',
        ]);
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('payment');
    }
}
