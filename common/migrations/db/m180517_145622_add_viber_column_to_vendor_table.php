<?php

use yii\db\Migration;

/**
 * Handles adding viber to table `vendor`.
 */
class m180517_145622_add_viber_column_to_vendor_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%vendor}}', 'viber', $this->string()->defaultValue(null)->after('skype'));
        $this->addColumn('{{%vendor}}', 'contact_method', $this->integer()->defaultValue(null)->after('viber'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%vendor}}', 'viber');
        $this->dropColumn('{{%vendor}}', 'contact_method');
    }
}
