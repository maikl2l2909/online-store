<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\Banner]].
 *
 * @see Banner
 */
class BannerQuery extends \yii\db\ActiveQuery
{
    public function active()
    {
        return $this->andWhere(['status' => STATUS_ACTIVE]);
    }

    /**
     * @inheritdoc
     * @return [[\common\models\Banner]]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return [[\common\models\Banner]]|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
