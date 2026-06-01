<?php

namespace common\models;

use Yii;
use yii\behaviors\SluggableBehavior;
use trntv\filekit\behaviors\UploadBehavior;
use common\models\Product;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "brand".
 *
 * @property integer $id
 * @property string $name
 * @property string $slug
 * @property string $photo_base_url
 * @property string $photo_path
 * @property string $description
 * @property integer $status
 * @property integer $vendor_id
 * @property integer $prepayment
 *
 * @property Product[] $products
 */
class Brand extends \yii\db\ActiveRecord
{
    const SALE_BRAND_ID = 89;

    /**
     * @var array
     */
    public $photo;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'brand';
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => SluggableBehavior::className(),
                'attribute' => 'name',
                'ensureUnique' => true,
                'immutable' => true
            ],
            [
                'class' => UploadBehavior::className(),
                'attribute' => 'photo',
                'pathAttribute' => 'photo_path',
                'baseUrlAttribute' => 'photo_base_url'
            ]
        ];
    }

    public function afterFind()
    {
        if(isset(Yii::$app->controller->behaviorOffStatus) && Yii::$app->controller->behaviorOffStatus){
            $this->detachBehaviors();
        }
        parent::afterFind();
    }
    
    /**
     * @inheritdoc
     */
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);
        
        if (!$this->getIsNewRecord() && $this->isChangedSurchargeAttributes($changedAttributes)) {
            $products = Product::findAll(['brand_id' => $this->id]);
            
            foreach ($products as $product) {
                $product->updateFinalPrices();
            }
        }
    }
    
    /**
     * Проверяет, было ли изменено хотя бы одно поле для наценки
     * 
     * @return bool
     */
    public function isChangedSurchargeAttributes($changedAttributes)
    {
        $surchargeAttributes = [
            'retail_absolute_surcharge', 'wholesale_absolute_surcharge',
            'retail_relative_surcharge', 'wholesale_relative_surcharge',
            'retail_surcharge_status',   'wholesale_surcharge_status',
        ];
        
        foreach ($surchargeAttributes as $attribute) {
            if (array_key_exists($attribute,$changedAttributes)
                    && $this->getAttribute($attribute) != $changedAttributes[$attribute]) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['description', 'comment'], 'string'],
            [['status', 'vendor_id'], 'integer'],
            [['name', 'photo_base_url', 'photo_path'], 'string', 'max' => 255],
            [['slug'], 'string', 'max' => 150],
            [['photo', 'prepayment'], 'safe'],
            
            // surcharges
            [['wholesale_absolute_surcharge'], 'required'],
            [['retail_absolute_surcharge', 'wholesale_absolute_surcharge'], 'number'],
            [['retail_relative_surcharge', 'wholesale_relative_surcharge'], 'integer'],
            [['retail_surcharge_status',   'wholesale_surcharge_status'],   'integer'],
        ];
    }
    
    public function scenarios()
    {
        parent::scenarios();
        
        $scenarios['default'] = $this->attributes();
        $scenarios['default'][] = 'photo';

        $scenarios['parse'] = ['name', 'status'];
        
        return $scenarios;
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'slug' => 'Slug',
            'photo_base_url' => 'Photo Base Url',
            'photo_path' => 'Photo Path',
            'description' => 'Description',
            'status' => 'Status',
            'comment' => 'Комментарий',
            'vendor_id' => 'Производитель',
            'prepayment' => 'Предоплата',

            // surcharges
            'retail_absolute_surcharge' => Yii::t('common', 'Retail Absolute Surcharge, $'),
            'wholesale_absolute_surcharge' => Yii::t('common', 'Wholesale Absolute Surcharge, $'),
            'retail_relative_surcharge' => Yii::t('common', 'Retail Relative Surcharge, %'),
            'wholesale_relative_surcharge' => Yii::t('common', 'Wholesale Relative Surcharge, %'),
            'retail_surcharge_status' => Yii::t('common', 'Retail Surcharge Status'),
            'wholesale_surcharge_status' => Yii::t('common', 'Wholesale Surcharge Status'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProducts()
    {
        return $this->hasMany(Product::className(), ['brand_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getVendor()
    {
        return $this->hasOne(Vendor::className(), ['id' => 'vendor_id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActiveProducts()
    {
        return $this
            ->hasMany(Product::className(), ['brand_id' => 'id'])
            ->where(['status' => STATUS_ACTIVE])
        ;
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public static function getBrandColumn()
    {
        return ArrayHelper::map(self::findAll(['status' => STATUS_ACTIVE]), 'id', 'name');
    }

    /**
     * @inheritdoc
     * @return \common\models\query\BrandQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\BrandQuery(get_called_class());
    }
}
