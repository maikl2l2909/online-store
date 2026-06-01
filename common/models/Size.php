<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "size".
 *
 * @property integer $id
 * @property string $value
 * @property string $chest
 * @property string $hips
 *
 * @property ProductSize[] $productSizes
 * @property ProductTypeSize[] $productTypeSizes
 * @property ProductType[] $productTypes
 */
class Size extends \yii\db\ActiveRecord
{
    public $size;
    public $sizeValue;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'size';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['value'], 'required'],
            [['value', 'chest', 'hips'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'value' => Yii::t('common', 'Value'),
            'chest' => Yii::t('common', 'Chest (cm)'),
            'hips' => Yii::t('common', 'Hips (cm)'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProductSizes()
    {
        return $this->hasMany(ProductSize::className(), ['size_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProductTypeSizes()
    {
        return $this->hasMany(ProductTypeSize::className(), ['size_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProductTypes()
    {
        return $this->hasMany(ProductType::className(), ['id' => 'product_type_id'])->viaTable('product_type_size', ['size_id' => 'id']);
    }

    /**
     * @inheritdoc
     * @return \common\models\query\SizeQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\SizeQuery(get_called_class());
    }
    
    public static function getAll()
    {
        return self::find()
            ->select(['value', 'id'])
            ->indexBy('id')
            ->orderBy('value')
            ->column()
        ;
    }
}
