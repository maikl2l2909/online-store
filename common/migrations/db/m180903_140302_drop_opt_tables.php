<?php

use yii\db\Migration;

/**
 * Class m180903_140302_drop_opt_tables
 */
class m180903_140302_drop_opt_tables extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropTable('opt_user_phone');
        $this->dropTable('opt_user_profile');
        $this->dropTable('opt_user');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180903_140302_drop_opt_tables cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180903_140302_drop_opt_tables cannot be reverted.\n";

        return false;
    }
    */
}
