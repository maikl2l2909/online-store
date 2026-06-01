<?php

use yii\db\Migration;

class m180418_141808_add_track_code_edit_at_column extends Migration
{
    public function up()
    {
        $this->addColumn('{{%order}}', 'track_code_edit_at', $this->integer()->defaultValue(null));
    }

    public function down()
    {
        $this->dropColumn('{{%order}}', 'track_code_edit_at');
    }
}
