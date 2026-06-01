<?php

namespace common\models;

class DuplicateProduct extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%product}}';
    }
    
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            \yii\behaviors\TimestampBehavior::class,
            \yii\behaviors\BlameableBehavior::class,
        ];
    }
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['category_id', 'brand_id'], 'required'],
            [['category_id', 'brand_id', 'vendor_id', 'status'], 'integer'],
            [['sku', 'slug'], 'string'],
            [['vendor_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Vendor::class, 'targetAttribute' => ['vendor_id' => 'id']],
            [['brand_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Brand::class, 'targetAttribute' => ['brand_id' => 'id']],
            [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Category::class, 'targetAttribute' => ['category_id' => 'id']],
        ];
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCategory()
    {
        return $this->hasOne(\common\models\Category::class, ['id' => 'category_id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getVendor()
    {
        return $this->hasOne(\common\models\Vendor::class, ['id' => 'vendor_id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBrand()
    {
        return $this->hasOne(\common\models\Brand::class, ['id' => 'brand_id']);
    }
}
