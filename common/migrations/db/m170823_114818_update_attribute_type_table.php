<?php

use yii\db\Migration;

class m170823_114818_update_attribute_type_table extends Migration
{
    public function safeUp()
    {
        $this->update('{{%attribute_type}}', ['name' => 'checkboxlist'], ['name' => 'multiselect']);
    }
    
    public function safeDown()
    {
        $this->update('{{%attribute_type}}', ['name' => 'multiselect'], ['name' => 'checkboxlist']);
    }
}
