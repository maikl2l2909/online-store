<?php

namespace common\models\query;

use common\enums\OrderProductStatus;

/**
 * This is the ActiveQuery class for [[\common\models\OrderProduct]].
 *
 * @see \common\models\OrderProduct
 */
class OrderProductQuery extends \yii\db\ActiveQuery
{
    /**
     * @return OrderProductQuery
     */
    public function active()
    {
        return $this->andWhere(['{{%order_product}}.status' => OrderProductStatus::ACTIVE]);
    }
    
    /**
     * @return OrderProductQuery
     */
    public function notHiddenWithEmptyProduct()
    {
        return $this
            ->andWhere(['!=', '{{%order_product}}.status', OrderProductStatus::CANCELED])
            ->andWhere(['!=', '{{%order_product}}.status', OrderProductStatus::DELETED])
            ->orWhere(['{{%order_product}}.status' => null])
        ;
    }

    /**
     * @inheritdoc
     * @return \common\models\OrderProduct[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\OrderProduct|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
