<?php

namespace common\components\adwords;

use Yii;
use yii\db\Query;

class GoogleAdwordsUpdateHistory
{
    /**
     * Запишет последнее время обновления Google AdWords
     * 
     * @return int
     */
    public static function addLastUpdateTime()
    {
        return Yii::$app->db->createCommand()->insert('{{%google_adwords_update_history}}', [
            'time' => time(),
        ])->execute();
    }
    
    /**
     * Получит последнее время обновления Google AdWords
     * 
     * @return int|null
     */
    public static function getLastUpdateTime()
    {
        return (new Query)
            ->from('{{%google_adwords_update_history}}')
            ->select('time')
            ->orderBy(['id' => SORT_DESC])
            ->limit(1)
            ->scalar()
        ;
    }
}
