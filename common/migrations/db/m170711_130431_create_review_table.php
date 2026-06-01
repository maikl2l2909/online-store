<?php

use yii\db\Migration;

/**
 * Handles the creation of table `review`.
 */
class m170711_130431_create_review_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }
        $this->createTable('{{%review}}', [
            'id' => $this->primaryKey(),
            'product_id' => $this->integer()->notNull(),
            'user_id' => $this->integer()->notNull(),
            'review' => $this->text(),
            'status' => $this->boolean(),
            'rating' => $this->integer(6),
            'created_at' => $this->integer(),
        ], $tableOptions);

        $this->createIndex('idx-review_product_id', '{{%review}}', 'product_id');
        $this->createIndex('idx-review_user_id', '{{%review}}', 'user_id');

        $this->addForeignKey('fk-review_product', '{{%review}}', 'product_id', '{{%product}}', 'id', 'cascade', 'cascade');
        $this->addForeignKey('fk-review_user', '{{%review}}', 'user_id', '{{%user}}', 'id', 'cascade', 'cascade');
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('review');
    }
}
