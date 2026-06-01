<?php

use yii\db\Migration;

/**
 * Handles adding chest to table `size`.
 */
class m170907_121929_add_chest_column_to_size_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $this->addColumn('{{%size}}', 'chest', $this->string());
        $this->addColumn('{{%size}}', 'hips', $this->string());
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
    }
}
