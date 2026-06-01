<?php

use yii\db\Migration;

/**
 * Handles adding created_at to table `mailing_list`.
 */
class m181229_112611_add_created_at_column_to_mailing_list_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('mailing_list', 'created_at', $this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('mailing_list', 'created_at');
    }
}
