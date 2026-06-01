<?php

use yii\db\Migration;

/**
 * Handles adding comment to table `vendor`.
 */
class m180423_082901_add_comment_column_to_vendor_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function up()
    {
        $this->addColumn('{{%vendor}}', 'comment', $this->text()->defaultValue(null));
    }

    /**
     * {@inheritdoc}
     */
    public function down()
    {
        $this->dropColumn('{{%vendor}}', 'comment');
    }
}
