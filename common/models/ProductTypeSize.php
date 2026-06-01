<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "product_type_size".
 *
 * @property integer $product_type_id
 * @property integer $size_id
 *
 * @property ProductType $productType
 * @property Size $size
 */
class ProductTypeSize extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'product_type_size';
    }


    /**
     * @inheritdoc
     */
    public function afterSave($insert, $changedAttributes)
    {
        $this->updateSizeArray();

        parent::afterSave($insert, $changedAttributes);
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['product_type_id', 'size_id'], 'required'],
            [['product_type_id', 'size_id'], 'integer'],
            [['product_type_id'], 'exist', 'skipOnError' => true, 'targetClass' => ProductType::className(), 'targetAttribute' => ['product_type_id' => 'id']],
            [['size_id'], 'exist', 'skipOnError' => true, 'targetClass' => Size::className(), 'targetAttribute' => ['size_id' => 'id']],
            [['sizeArray'], 'safe']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'product_type_id' => Yii::t('common', 'Product Type ID'),
            'size_id' => Yii::t('common', 'Size ID'),
            'sizeArray' => Yii::t('common', 'Size'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProductType()
    {
        return $this->hasOne(ProductType::className(), ['id' => 'product_type_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSize()
    {
        return $this->hasOne(Size::className(), ['id' => 'size_id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\ProductTypeSizeQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\ProductTypeSizeQuery(get_called_class());
    }
}
