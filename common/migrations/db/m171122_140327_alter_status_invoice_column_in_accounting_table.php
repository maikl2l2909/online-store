<?php

use yii\db\Migration;

use common\enums\InvoiceStatus;

class m171122_140327_alter_status_invoice_column_in_accounting_table extends Migration
{
    public $comment = 'Статусы документа (накладной): 1 — "Есть документ", 2 — "Нет документа", 3 — "Нет и не будет"';
    
    public function safeUp()
    {
        $this->alterColumn('{{%accounting}}', 'status_invoice', $this->integer()->defaultValue(InvoiceStatus::WITHOUT_DOCUMENT)->comment($this->comment));
    }
    
    public function safeDown()
    {
        $this->alterColumn('{{%accounting}}', 'status_invoice', $this->integer()->defaultValue(null)->comment($this->comment));
    }
}
