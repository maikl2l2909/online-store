<?php

namespace common\components\instagram;

use Yii;
use yii\db\Query;

class InstagramUpdateHistory
{
    /**
     * Запишет последнее время обновления Instagram
     * 
     * @return int
     */
    public static function addLastUpdateTime()
    {
        return Yii::$app->db->createCommand()->insert('{{%instagram_update_history}}', [
            'time' => time(),
        ])->execute();
    }
    
    /**
     * Получит последнее время обновления Instagram
     * 
     * @return int|null
     */
    public static function getLastUpdateTime()
    {
        return (new Query)
            ->from('{{%instagram_update_history}}')
            ->select('time')
            ->orderBy(['id' => SORT_DESC])
            ->limit(1)
            ->scalar()
        ;
    }
}
