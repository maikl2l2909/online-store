<?php

use yii\db\Migration;

class m180727_074401_add_comment_column_to_product_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%product}}', 'comment', $this->string()->defaultValue(null));
    }
    
    public function down()
    {
        $this->dropColumn('{{%product}}', 'comment');
    }
}
