<?php

use yii\db\Migration;

class m170824_081301_add_color_id_column_to_product_photo extends Migration
{
    public function up()
    {
        $this->addColumn('{{%product_photo}}', 'color_id', $this->integer()->defaultValue(null)->after('product_id'));

        $this->db->createCommand()->setSql('SET FOREIGN_KEY_CHECKS = 0')->execute();
        $this->createIndex('idx-product_photo-color', '{{%product_photo}}', 'color_id');
        $this->addForeignKey('fk-product_photo-color_id', '{{%product_photo}}', 'color_id', '{{%color}}', 'id', 'cascade', 'cascade');
        $this->db->createCommand()->setSql('SET FOREIGN_KEY_CHECKS = 1')->execute();
    }

    public function down()
    {

    }

}
