<?php

use yii\db\Migration;

/**
 * Handles the dropping of table `category_photo`.
 */
class m170619_083857_drop_category_photo_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $this->dropTable('{{%category_photo%}}');
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->createTable('category_photo', [
            'id' => $this->primaryKey(),
        ]);
    }
}
