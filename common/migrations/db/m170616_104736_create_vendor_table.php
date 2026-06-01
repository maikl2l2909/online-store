<?php

use yii\db\Migration;

/**
 * Handles the creation of table `vendor`.
 */
class m170616_104736_create_vendor_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $this->createTable('{{%vendor}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'email' => $this->string(50),
            'phone' => $this->string(50),
        ]);
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('vendor');
    }
}
