<?php

use yii\db\Migration;

class m180109_090641_alter_status_record_column extends Migration
{
    public function safeUp()
    {
        $this->alterColumn('{{%accounting}}', 'status_record', $this->integer()->defaultValue(2)->comment('Статусы товарной позиции (могут дополняться): 1 — "Оплачен", 2 — "Не оплачен", 3 — "Возврат", 4 — "Отмена"'));
        
    }
    
    public function safeDown()
    {
        $this->alterColumn('{{%accounting}}', 'status_record', $this->integer()->defaultValue(null)->comment('Статусы товарной позиции (могут дополняться): 1 — "Оплачен", 2 — "Не оплачен", 3 — "Возврат", 4 — "Отмена"'));
    }
}
