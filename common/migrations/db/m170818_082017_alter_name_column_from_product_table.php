<?php

use yii\db\Migration;

class m170818_082017_alter_name_column_from_product_table extends Migration
{
    public function safeUp()
    {
        $this->alterColumn('{{%product}}', 'name', $this->string()->defaultValue(null));
    }

    public function safeDown()
    {
        $this->alterColumn('{{%product}}', 'name', $this->string()->notNull());
    }
}
