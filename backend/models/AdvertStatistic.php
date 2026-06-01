<?php

namespace backend\models;

use yii\db\ActiveRecord;

class AdvertStatistic extends ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%advert_statistic}}';
    }
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['date'], 'required'],
            [['date'], 'safe'],
            [['google_adwords_clicks', 'yandex_direct_clicks', 'instagram_clicks'], 'integer'],
            [['google_adwords_cost', 'yandex_direct_cost', 'instagram_cost'], 'number'],
            [['google_adwords_goals_ga', 'google_adwords_goals_ym'], 'integer'],
            [['yandex_direct_goals_ga', 'yandex_direct_goals_ym'], 'integer'],
            [['instagram_goals_ga', 'instagram_goals_ym'], 'integer'],
            [['date'], 'unique'],
        ];
    }
    
    /**
     * @return AdvertStatisticQuery
     */
    public static function find()
    {
        return new AdvertStatisticQuery(get_called_class());
    }
}
