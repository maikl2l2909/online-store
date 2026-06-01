<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\BannerBrand]].
 *
 * @see \common\models\BannerBrand
 */
class BannerBrandQuery extends \yii\db\ActiveQuery
{
    public function active()
    {
        return $this->andWhere(['status' => STATUS_ACTIVE]);
    }

    /**
     * @inheritdoc
     * @return \common\models\BannerBrand[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\BannerBrand|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
