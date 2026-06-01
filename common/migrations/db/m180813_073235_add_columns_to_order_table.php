<?php

class m180813_073235_add_columns_to_order_table extends \yii\db\Migration
{
    public function up()
    {
        $this->dropColumn('{{%order}}', 'address_normalized');
        
        $this->addColumn('{{%order}}', 'dadata_address_qc', $this->tinyInteger(1));
        $this->addColumn('{{%order}}', 'dadata_address_qc_complete', $this->tinyInteger(1));
        $this->addColumn('{{%order}}', 'dadata_address_qc_house', $this->tinyInteger(1));
    }
    
    public function down()
    {
        $this->dropColumn('{{%order}}', 'dadata_address_qc');
        $this->dropColumn('{{%order}}', 'dadata_address_qc_complete');
        $this->dropColumn('{{%order}}', 'dadata_address_qc_house');
        
        $this->addColumn('{{%order}}', 'address_normalized', $this->boolean()->defaultValue(false));
    }
}
