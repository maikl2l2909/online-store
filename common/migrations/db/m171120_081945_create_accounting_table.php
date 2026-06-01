<?php

use yii\db\Migration;

class m171120_081945_create_accounting_table extends Migration
{
    public function up()
    {
        $tableOptions = null;
        
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable('{{%accounting}}', [
            'id' => $this->primaryKey(),
            'order_id' => $this->integer()->notNull(),
            'product_id' => $this->integer()->notNull(),
            
            // Статусы
            'payment_method' => $this->integer()->notNull()->comment('Тип платежа: 1 — безналичный, 2 — наличный'),
            'delivery_method' => $this->integer()->notNull()->comment('Тип пересылки: 1 — неофициальный (почта РФ), 2 — официальный (все остальные)'),
            'status_record' => $this->integer()->defaultValue(null)->comment('Статусы товарной позиции (могут дополняться): 1 — "Оплачен", 2 — "Не оплачен", 3 — "Возврат", 4 — "Отмена"'),
            'status_invoice' => $this->integer()->defaultValue(null)->comment('Статусы документа (накладной): 1 — "Есть документ", 2 — "Нет документа", 3 — "Нет и не будет"'),
            
            // Цены
            'price_product' => $this->decimal(8,2)->notNull()->comment('Базовая цена товара без каких-либо наценок в USD (фиксированая на момент записи)'),
            'price_invoice_byn' => $this->decimal(8,4)->defaultValue(null)->comment('Цена товара в BYN (заполняет бухгалтер)'),
            'price_invoice_usd' => $this->decimal(8,4)->defaultValue(null)->comment('Цена по отношению цены товара в BYN к USD (заполняется после добавления price_invoice_byn)'),
            
            // Даты
            'created_at' => $this->integer()->defaultValue(null)->comment('Дата добавления записи в таблицу (при статусе "Собрано" в кабинете курьера)'),
            'updated_at' => $this->integer()->defaultValue(null)->comment('Дата изменения записи (при выставлении каких-либо статусов)'),
            'payed_at' => $this->integer()->defaultValue(null)->comment('Дата оплаты товарной позиции (автоматически присваивается статус "Оплачено")'),
            
            // Пользователь
            'created_by' => $this->integer()->defaultValue(null),
            'updated_by' => $this->integer()->defaultValue(null),
        ], $tableOptions);
        
        $this->createIndex('idx-accounting-order_id', '{{%accounting}}', 'order_id');
        $this->addForeignKey('fk-accounting-order_id', '{{%accounting}}', 'order_id', '{{%order}}', 'id', 'RESTRICT', 'CASCADE');
        
        $this->createIndex('idx-accounting-product_id', '{{%accounting}}', 'product_id');
        $this->addForeignKey('fk-accounting-product_id', '{{%accounting}}', 'product_id', '{{%product}}', 'id', 'RESTRICT', 'CASCADE');
    }
    
    public function down()
    {
        $this->dropTable('{{%accounting}}');
    }
}
