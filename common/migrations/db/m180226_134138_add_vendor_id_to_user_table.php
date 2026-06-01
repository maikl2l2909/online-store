<?php

use yii\db\Migration;

class m180226_134138_add_vendor_id_to_user_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%user}}', 'vendor_id', $this->integer()->defaultValue(null));
        
        // MyISAM to InnoDB
        $this->db->createCommand('ALTER TABLE {{%vendor}} ENGINE=InnoDB;')->execute();
        
        $this->createIndex('{{%idx-user-vendor_id}}', '{{%user}}', 'vendor_id');
        $this->addForeignKey('{{%fk-user-vendor_id}}', '{{%user}}', 'vendor_id', '{{%vendor}}', 'id', 'CASCADE', 'RESTRICT');
    }
    
    public function down()
    {
        $this->dropColumn('{{%user}}', 'vendor_id');
    }
}
