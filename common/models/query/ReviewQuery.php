<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\Review]].
 *
 * @see \common\models\Review
 */
class ReviewQuery extends \yii\db\ActiveQuery
{
    public function active()
    {
        return $this->andWhere(['review.status' => STATUS_ACTIVE]);
    }

    public function forProduct($product_id)
    {
        return $this->andWhere(['product_id' => $product_id]);
    }

    /**
     * @inheritdoc
     * @return \common\models\Review[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\Review|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
