<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\Delivery]].
 *
 * @see \common\models\Delivery
 */
class DeliveryQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return \common\models\Delivery[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return \common\models\Delivery|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
