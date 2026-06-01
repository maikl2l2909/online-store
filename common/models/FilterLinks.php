<?php

namespace common\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "filter_links".
 *
 * @property int $id
 * @property int|null $filter_group_id
 * @property string|null $link_text
 * @property string|null $query_params
 * @property string|null $alias
 * @property int|null $status
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 *
 * @property FilterGroup $filterGroup
 */
class FilterLinks extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'filter_links';
    }

    public function behaviors()
    {
        return [
            BlameableBehavior::class,
            TimestampBehavior::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['filter_group_id', 'status', 'created_at', 'updated_at', 'created_by', 'updated_by'], 'integer'],
            [['filter_group_id', 'alias', 'query_params'], 'required'],
            [['link_text', 'alias'], 'string', 'max' => 255],
            [['query_params'], 'string', 'max' => 2000],
            [['filter_group_id'], 'exist', 'skipOnError' => true, 'targetClass' => FilterGroup::className(), 'targetAttribute' => ['filter_group_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'filter_group_id' => 'Группа',
            'link_text' => 'Текст ссылки',
            'query_params' => 'Параметры ссылки',
            'alias' => 'Алиас',
            'status' => 'Статус',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
        ];
    }

    /**
     * Gets query for [[FilterGroup]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFilterGroup()
    {
        return $this->hasOne(FilterGroup::className(), ['id' => 'filter_group_id']);
    }
}
