<?php

use yii\db\Migration;

/**
 * Handles adding token to table `{{%mailing_list}}`.
 */
class m190530_131055_add_token_column_to_mailing_list_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('mailing_list', 'token', $this->string(40));
        $this->addColumn('mailing_list', 'confirmed_subscribe', $this->boolean());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('mailing_list', 'token');
        $this->dropColumn('mailing_list', 'confirmed_subscribe');
    }
}
