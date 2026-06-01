<?php

use yii\db\Migration;

/**
 * Handles adding ip to table `user`.
 */
class m181017_115641_add_ip_column_to_user_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('user', 'ip', 'VARBINARY(16)');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('user', 'ip');
    }
}
