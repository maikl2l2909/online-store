<?php

use yii\db\Migration;

class m180801_141740_add_comment_column_to_brand_table extends Migration
{
    public function up()
    {
        $this->addColumn('brand', 'comment', $this->string());
    }

    public function down()
    {
        $this->dropColumn('brand', 'comment');
    }
}
