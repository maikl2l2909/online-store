<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\behaviors\BlameableBehavior;

/**
 * This is the model class for table "product_size".
 *
 * @property integer $id
 * @property integer $product_id
 * @property integer $size_id
 *
 * @property Product $product
 * @property Size $size
 */
class ProductSize extends \yii\db\ActiveRecord
{
    public $name;

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => false,
            ],
            [
                'class' => BlameableBehavior::class,
                'createdByAttribute' => 'created_by',
                'updatedByAttribute' => false,
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'product_size';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['product_id', 'size_id'], 'integer'],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::className(), 'targetAttribute' => ['product_id' => 'id']],
            [['size_id'], 'exist', 'skipOnError' => true, 'targetClass' => Size::className(), 'targetAttribute' => ['size_id' => 'id']],
            [['name'], 'safe']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'product_id' => Yii::t('common', 'Product ID'),
            'size_id' => Yii::t('common', 'Size ID'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProduct()
    {
        return $this->hasOne(Product::className(), ['id' => 'product_id']);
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
     * @return \common\models\query\ProductSizeQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\ProductSizeQuery(get_called_class());
    }

    public function productSizesList($id)
    {
        $productSizeModels = $this::find()->where(['product_id' => $id])->orderBy(['size_id' => SORT_ASC])->all();
        $productSizeArray = [];
        foreach ($productSizeModels as $productSizeModel) {
            foreach ($productSizeModel->getSize()->all() as $productSizeModelOne) {
                $productSizeArray[$productSizeModelOne->id] = $productSizeModelOne->value;
            }
        }
        return $productSizeArray;
    }
    public function productSizeAttributeList($id)
    {
        $productSizeModels = $this::find()
            ->where(['product_id' => $id])
            ->joinWith('size')
            ->orderBy('size.value')
            ->all();
        $productSizeAttributeArray = [];
        foreach ($productSizeModels as $productSizeModel) {
            foreach ($productSizeModel->getSize()->all() as $productSizeModelOne) {
                $productSizeAttributeArray[$productSizeModelOne->id] = $productSizeModelOne;
            }
        }

        return $productSizeAttributeArray;
    }
}
