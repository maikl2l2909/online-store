<?php

use yii\db\Migration;

/**
 * Handles the dropping of table `product_photo`.
 */
class m170619_083908_drop_product_photo_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $this->dropTable('{{%product_photo}}');
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->createTable('product_photo', [
            'id' => $this->primaryKey(),
        ]);
    }
}
