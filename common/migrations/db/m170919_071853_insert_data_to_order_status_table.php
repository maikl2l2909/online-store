<?php

use yii\db\Migration;

class m170919_071853_insert_data_to_order_status_table extends Migration
{
    public function safeUp()
    {
        $this->insert('{{%order_status}}', [
            'name' => 'В архиве',
        ]);
    }

    public function safeDown()
    {
        echo "m170919_071853_insert_data_to_order_status_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m170919_071853_insert_data_to_order_status_table cannot be reverted.\n";

        return false;
    }
    */
}
