<?php

namespace common\components\direct;

use Yii;
use yii\db\Query;

class YandexDirectUpdateHistory
{
    /**
     * Запишет последнее время обновления Яндекс.Директа
     * 
     * @return int
     */
    public static function addLastUpdateTime()
    {
        return Yii::$app->db->createCommand()->insert('{{%yandex_direct_update_history}}', [
            'time' => time(),
        ])->execute();
    }
    
    /**
     * Получит последнее время обновления Яндекс.Директа
     * 
     * @return int|null
     */
    public static function getLastUpdateTime()
    {
        return (new Query)
            ->from('{{%yandex_direct_update_history}}')
            ->select('time')
            ->orderBy(['id' => SORT_DESC])
            ->limit(1)
            ->scalar()
        ;
    }
}
