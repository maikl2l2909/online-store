<?php

use yii\db\Migration;

class m180419_093223_add_additional_columns_to_vendor_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%vendor}}', 'country', $this->string()->defaultValue(null));
        $this->addColumn('{{%vendor}}', 'city', $this->string()->defaultValue(null));
        $this->addColumn('{{%vendor}}', 'neighbourhood', $this->string()->defaultValue(null));
        $this->addColumn('{{%vendor}}', 'address', $this->string()->defaultValue(null));
        
        /** @info перейти на тип POINT, если нужна точность */
        $this->addColumn('{{%vendor}}', 'lat', 'FLOAT(10, 6) DEFAULT NULL');
        $this->addColumn('{{%vendor}}', 'lon', 'FLOAT(10, 6) DEFAULT NULL');
    }
    
    public function down()
    {
        $this->dropColumn('{{%vendor}}', 'country');
        $this->dropColumn('{{%vendor}}', 'city');
        $this->dropColumn('{{%vendor}}', 'neighbourhood');
        $this->dropColumn('{{%vendor}}', 'address');
        $this->dropColumn('{{%vendor}}', 'lat');
        $this->dropColumn('{{%vendor}}', 'lon');
    }
}
