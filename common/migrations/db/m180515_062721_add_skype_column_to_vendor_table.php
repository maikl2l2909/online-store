<?php

use yii\db\Migration;

/**
 * Handles adding skype to table `vendor`.
 */
class m180515_062721_add_skype_column_to_vendor_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%vendor}}', 'skype', $this->string()->defaultValue(null)->after('phone'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%vendor}}', 'skype');
    }
}
