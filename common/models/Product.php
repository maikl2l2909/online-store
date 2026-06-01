<?php

namespace common\models;

use Yii;
use trntv\filekit\behaviors\UploadBehavior;
use yii\base\Component;
use common\behaviors\UploadBehaviorExtend;
use yii\behaviors\TimestampBehavior;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\SluggableBehavior;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use yz\shoppingcart\CartPositionInterface;
use yz\shoppingcart\CartPositionTrait;
use common\components\ProductCsvParser;
//use Denisyuk\UploadedUrl;
use yii\helpers\StringHelper;
use yz\shoppingcart\CostCalculationEvent;
use yii\helpers\Url;
use common\models\CommonSurcharge;
use common\enums\{PriceType, SurchargeStatus, SortMode};

/**
 * This is the model class for table "product".
 *
 * @property integer $id
 * @property integer $category_id
 * @property integer $brand_id
 * @property integer $vendor_id
 * @property string $sku
 * @property string $name
 * @property string $slug
 * @property string $price
 * @property string $fictitious_price
 * @property string $price_discount
 * @property string $description
 * @property integer $status
 * @property integer $created_at
 * @property integer $updated_at
 * @property integer $created_by
 * @property integer $updated_by
 * @property double $conversion
 * @property boolean $under_order_status
 * @property string $under_order_description
 * @property string $parentCategoryName
 * @property string $categoryName
 * @property string $manufacturer_color
 * @property string $comment
 * @property boolean $price_discount_active
 *
 * @property Brand $brand
 * @property Category $category
 * @property ProductPhoto[] $productPhotos
 */
class Product extends \yii\db\ActiveRecord
{
    use CartPositionTrait;

    /**
     * @var string
     */
    public $parentCategoryName;
    public $categoryName;

    /**
     * @var array
     */
    public $photos;

    public $size;
    public $sizeValue;

    public $editSize;

    public $color;

    /**
     * @var float
     */
    public $priceWithoutDiscountRetailFinal;

    public $priceWithoutDiscountWholesaleFinal;

    public $priceWithDiscountRetailFinal;

    public $priceWithDiscountWholesaleFinal;

    public $priceFictitiousWholesaleFinal;
    public $priceFictitiousRetailFinal;

    /**
     * @var int Сколько раз заказывали товар
     * 
     * @see \console\controllers\ProductController
     */
    public $orderCount;
    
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
            TimestampBehavior::className(),
            BlameableBehavior::className(),
            [
                'class' => SluggableBehavior::className(),
                'attribute' => 'name',
                'ensureUnique' => true,
                'immutable' => true,
            ],
            [
                'class' => UploadBehaviorExtend::className(),
                'attribute' => 'photos',
                'multiple' => true,
                'uploadRelation' => 'productPhotos',
                'pathAttribute' => 'path',
                'baseUrlAttribute' => 'base_url',
                'orderAttribute' => 'order',
                'typeAttribute' => 'type',
                'sizeAttribute' => 'size',
                'nameAttribute' => 'name',
                'color_idAttribute' => 'color_id',
            ],
            [
                'class' => \voskobovich\linker\LinkerBehavior::class,
                'relations' => [
                    'productColors_ids' => 'productColors',
                    'productCategoryIds' => 'productCategory',
                    'productSizes_ids' => 'productSizes'
                ],
            ],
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
    public function rules()
    {
        return [
            [['category_id', 'brand_id'], 'required'],
            [['category_id', 'brand_id', 'vendor_id', 'status', 'created_at', 'updated_at', 'created_by', 'updated_by', 'score', 'orders_count'], 'integer'],
            [['price_discount_active', 'under_order_status', 'sale_view'], 'boolean'],
            [['price', 'price_discount', 'price_retail_final', 'price_wholesale_final', 'fictitious_price'], 'number'],
            [['name', 'description', 'comment', 'under_order_description', 'categoryName', 'parentCategoryName', 'manufacturer_color'], 'string'],
            [['sku'], 'string', 'max' => 100],
            [['name', 'slug'], 'string', 'max' => 255],
            [['slug', 'manufacturer_color'] , 'trim'],
            [['vendor_id'], 'exist', 'skipOnError' => true, 'targetClass' => Vendor::className(), 'targetAttribute' => ['vendor_id' => 'id']],
            [['brand_id'], 'exist', 'skipOnError' => true, 'targetClass' => Brand::className(), 'targetAttribute' => ['brand_id' => 'id']],
            [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => Category::className(), 'targetAttribute' => ['category_id' => 'id']],
            [['photos', 'sizeArray', 'editSize', 'ctr', 'impressions', 'transitions'], 'safe'],
            [['conversion'], 'double'],
            [['productColors_ids', 'productSizes_ids'], 'each', 'rule' => ['integer']],
            [['productCategoryIds'], 'each', 'rule' => ['integer']],
            
            // surcharges
            [['retail_absolute_surcharge', 'wholesale_absolute_surcharge'], 'number'],
            [['retail_relative_surcharge', 'wholesale_relative_surcharge'], 'integer'],
            [['retail_surcharge_status', 'wholesale_surcharge_status'], 'integer'],
            
            [['renouncement_coefficient'], 'number'],
        ];
    }
    
    /**
     * @inheritdoc
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            // если цена со скидкой 0 или null -> снимаем галочку с "Показывать цену со скидкой"
            $this->price_discount ?: $this->price_discount_active = STATUS_INACTIVE;

            // записываем финальные цены для розницы и опта
            $price = $this->getStartPrice();
            $this->price_retail_final = $this->calculatePriceRetailFinal($price);
            $this->price_wholesale_final = $this->calculatePriceWholesaleFinal($price);
            
            return true;
        }

        return false;
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'Product ID'),
            'category_id' => Yii::t('common', 'Category ID'),
            'brand_id' => Yii::t('common', 'Brand ID'),
            'vendor_id' => Yii::t('common', 'Vendor ID'),
            'sku' => Yii::t('common', 'Sku'),
            'name' => Yii::t('common', 'Name'),
            'slug' => Yii::t('common', 'Slug'),
            'price' => Yii::t('common', 'Vendor price'),
            'fictitious_price' => 'Фиктивная цена',
            'description' => Yii::t('common', 'Description'),
            'status' => Yii::t('common', 'Show in web site'),
            'sale_view' => 'Показывать в РАСПРОДАЖА',
            'created_at' => Yii::t('common', 'Created At'),
            'updated_at' => Yii::t('common', 'Updated At'),
            'created_by' => Yii::t('common', 'Created By'),
            'updated_by' => Yii::t('common', 'Updated By'),
            'price_discount' => Yii::t('common', 'Vendor price discount'),
            'price_discount_active' => Yii::t('common', 'Price Discount Active'),
            'price_retail_final' => Yii::t('common', 'Price Retail Final'),
            'price_wholesale_final' => Yii::t('common', 'Price Wholesale Final'),
            'productColors_ids' => Yii::t('common', 'Color'),
            'under_order_status' => Yii::t('common', 'Under order status'),
            'under_order_description' => Yii::t('common', 'Under order description'),
            'manufacturer_color' => Yii::t('common', 'Manufacturer Color'),

            // surcharges
            'retail_absolute_surcharge' => Yii::t('common', 'Retail Absolute Surcharge, $'),
            'wholesale_absolute_surcharge' => Yii::t('common', 'Wholesale Absolute Surcharge, $'),
            'retail_relative_surcharge' => Yii::t('common', 'Retail Relative Surcharge, %'),
            'wholesale_relative_surcharge' => Yii::t('common', 'Wholesale Relative Surcharge, %'),
            'retail_surcharge_status' => Yii::t('common', 'Retail Surcharge Status'),
            'wholesale_surcharge_status' => Yii::t('common', 'Wholesale Surcharge Status'),
            
            'score' => Yii::t('common', 'Score'),
            'conversion' => Yii::t('common', 'Conversion'),
        ];
    }

    public static function getStatuses()
    {
        return [
            STATUS_INACTIVE => Yii::t('backend', 'Inactive'),
            STATUS_ACTIVE   => Yii::t('backend', 'Active'),
            STATUS_DELETED  => Yii::t('backend', 'Deleted'),
        ];
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCategory()
    {
        return $this->hasOne(Category::className(), ['id' => 'category_id']);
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
    public function getBrand()
    {
        return $this->hasOne(Brand::className(), ['id' => 'brand_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProductColors()
    {
        return $this->hasMany(Color::class, ['id' => 'color_id'])
            ->viaTable('{{%product_color}}', ['product_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProductSizes()
    {
        return $this->hasMany(Size::class, ['id' => 'size_id'])
            ->viaTable('{{%product_size}}', ['product_id' => 'id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProductCategory()
    {
        return $this
            ->hasMany(\common\models\Category::class, ['id' => 'category_id'])
            ->viaTable('{{%product_category}}', ['product_id' => 'id'])
        ;
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProductPhotos()
    {
        return $this
            ->hasMany(ProductPhoto::class, ['product_id' => 'id'])
            ->orderBy(['product_photo.order' => SORT_ASC])
        ;
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getReviews()
    {
        return $this->hasMany(Review::className(), ['product_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSizes()
    {
        return $this->hasMany(ProductSize::className(), ['product_id' => 'id']);
    }

    public $_sizeArray;

    public function getSizeArray()
    {
        if ($this->_sizeArray === null) {
            $this->_sizeArray = $this->getSizes()->select(['id'])->column();
        }

        return $this->_sizeArray;
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFavorites()
    {
        return $this->hasMany(Favorite::className(), ['product_id' => 'id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAttributeValues()
    {
        return $this->hasMany(AttributeValue::className(), ['product_id' => 'id']);
    }

    /**
     * @param null $category
     * @param array $items
     * @return array Массив, который нужно передавать в виджет хлебных крошек: links => ***
     */
    public function breadcrumbs($category = null, $items = [])
    {
        // Основную категорию берём тут
        if ($category == null) {
            $category = $this->category;
        }
        $items[] = $category;

        if ($category->parentCategory) {
            $newParentCategory = $category->parentCategory;
            return $this->breadcrumbs($newParentCategory, $items);
        } else {
            $output = [];
            $items = array_reverse($items);
            $path = '';

            foreach ($items as $key => $item) {
                $path .= '/' . $item->slug;
                $output[] = ['label' => $item->name, 'url' => ['category/view', 'slug' => $path]];
            }
        }
        return $output;
    }

    /**
     * Возвращает полный путь к категории товара
     * @return string
     */
    public function getCategoryPath()
    {
        $path = $this->category->path;
        return $path;
    }
    
    public function isAddFav($userId, $productId)
    {
        return (new \yii\db\Query)
            ->from('favorites')
            ->where([
                'user_id' => $userId,
                'product_id' => $productId
            ])
            ->exists();
    }

    public function getPrice()
    {
        return $this->price;
    }

    public function getId()
    {
        return $this->id;
    }

    /**
     * @inheritdoc
     * @return \common\models\query\ProductQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\ProductQuery(get_called_class());
    }
    
    public function getNameValue()
    {
        return empty($this->name) ? sprintf('%s %s', $this->brand->name, $this->sku) : $this->name;
    }

    public function  getImpressionsTwoWeeks ()
    {
       return ProductMetric::impressionsTwoWeeks($this->id);
    }

    /**
     * Выводит список всех добавленных атрибутов к товару
     *
     * @return array
     */
    public function getAttributeList()
    {
        $attributeList = [];

        foreach ($this->attributeValues as $attributeValue) {
            $attributeName = $attributeValue->attributeRelation->name;
            $attributeTypeName = $attributeValue->attributeRelation->attributeType->name;

            // CHECKBOX
            if ($attributeTypeName === AttributeType::CHECKBOX) {
                $attributeList[$attributeName] = $attributeValue->value ? 'Да' : 'Нет';

            // SELECT, RADIO
            } elseif (
                $attributeTypeName === AttributeType::SELECT
                    || $attributeTypeName === AttributeType::RADIO
            ) {
                $attributeOption = AttributeOptions::findOne([
                    'id' => $attributeValue->value,
                    'attribute_id' => $attributeValue->attribute_id,
                ]);

                $attributeUnit = $attributeValue->attributeRelation->unit;
                $attributeOptionValue = $attributeUnit
                    ? sprintf('%s %s', $attributeOption->value, $attributeUnit)
                    : $attributeOption->value;

                $attributeList[$attributeName] = $attributeOptionValue;

            // CHECKBOXLIST
            } elseif ($attributeTypeName === AttributeType::CHECKBOXLIST) {
                $attributeOptions = AttributeOptions::find()
                    ->select(['value', 'id'])
                    ->where(['id' => json_decode($attributeValue->value)])
                    ->andWhere(['attribute_id' => $attributeValue->attribute_id])
                    ->indexBy('id')
                    ->column()
                ;

                $attributeList[$attributeName] = implode(', ', $attributeOptions);

            // INPUT, TEXTAREA
            } else {
                $attributeList[$attributeName] = $attributeValue->value;
            }
        }

        return $attributeList;
    }

    /*public static function saveAllFromCsv(ProductCsvParser $productCsvParser, $vendorId)
    {
        set_time_limit(0);

        foreach ($productCsvParser->getData() as $data) {

            // отменяем добавление товаров с одинаковым brand_id и sku
            if (self::productExistsByBrandAndSku($data['brand_id'], $data['sku'])) {
                continue;
            }

            $product = new Product;
            $product->brand_id = $data['brand_id'];
            $product->category_id = $data['category_id'];
            $product->sku = $data['sku'];
            $product->name = $product->getNameValue();
            $product->price = $data['price'];
            $product->description = $data['description'] ?? null;
            $product->status = STATUS_INACTIVE;
            $product->photos = self::getUploadedCoverPhoto($data['image']);
            $product->vendor_id = $vendorId;

            $product->save();
        }
    }*/

    public static function productExistsByBrandAndSku($brandId, $sku)
    {
        return self::find()
            ->where(['brand_id' => $brandId, 'sku' => $sku])
            ->exists()
        ;
    }

    /*public static function getUploadedCoverPhoto($imageUrl)
    {
        if (!$imageUrl) {
            return null;
        }

        // use Denisyuk\UploadedUrl стал возвращать 404 и был удалён, если надо использование, то - переделать!
        $file = new UploadedUrl($imageUrl, ['cert' => self::getCacertPath()]);

        if (!$file->isValid()) {
            return null;
        }

        $path = Yii::$app->fileStorage->save($file->getRealPath());

        return [
            0 => [
                'path' => $path,
                'name' => StringHelper::basename($imageUrl),
                'size' => $file->getSize(),
                'type' => $file->getMimeType(),
                'order' => '',
                'base_url' => Yii::$app->fileStorage->baseUrl,
            ],
        ];
    }

    public static function getCacertPath()
    {
        return Yii::getAlias('@base') . DIRECTORY_SEPARATOR . 'cacert.pem';
    }*/

    /**
     * @see getFilledSizes()
     */
    public function productSizesList()
    {
        $productSizeModels = ProductSize::find()->where(['product_id' => $this->id])->all();
        $productSizeArray = [];
        foreach ($productSizeModels as $productSizeModel) {
            foreach ($productSizeModel->getSize()->all() as $productSizeModelOne) {
                $productSizeArray[$productSizeModelOne->id] = $productSizeModelOne->value;
            }
        }
        return $productSizeArray;
    }
    
    public function getActivatedSizes()
    {
        return self::find()
            ->joinWith('sizes.size')
            ->select(['{{%size}}.value', '{{%size}}.id'])
            ->distinct('{{%size}}.value')
            ->orderBy('{{%size}}.value')
            ->andWhere(new \yii\db\Expression('{{%size}}.value IS NOT NULL'))
            ->indexBy('id')
            ->column()
        ;
    }
    
    public function getFilledSizes()
    {
        return self::find()
            ->joinWith('sizes.size')
            ->select(['{{%size}}.value', '{{%size}}.id'])
            ->where(['{{%product_size}}.product_id' => $this->id])
            ->indexBy('id')
            ->column()
        ;
    }
    
    /**
     * Получает "Цену" или "Цену со скидкой"
     *  
     * @return int|float
     */
    public function getStartPrice()
    {
        return $this->price_discount_active && $this->price_discount ? $this->price_discount : $this->price;
    }

    /**
     * Получает "Цену со скидкой"
     *
     * @return int|float
     */
    public function getStartPriceWithDiscount()
    {
        return $this->price_discount_active && $this->price_discount ? $this->price_discount : NULL;
    }

    /**
     * Получает "Цену без скидки"
     *
     * @return int|float
     */
    public function getStartPriceWithoutDiscount()
    {
        return $this->getPrice();
    }

    /**
     * Считает финальную цену для розницы
     * 
     * "Розничная цена" = "Цена" или "Цена со скидкой" +
     *                    + "Абсолютная надбавка для опта" (бренда) +
     *                    + "Абсолютная надбавка для розницы" (бренда) или "Относительная надбавка для розницы" (бренда)
     * 
     * @param int|float $price
     * 
     * @return int|float
     */
    public function calculatePriceRetailFinal($price)
    {
        if (empty($price)) {
            return null;
        }
        $commonSurcharge = Yii::$app->commonSurcharge;

        $price += $this->brand->wholesale_absolute_surcharge;

        if ($this->brand->retail_surcharge_status === SurchargeStatus::ABSOLUTE) {
            $price += $this->brand->retail_absolute_surcharge;
        }

        if ($this->brand->retail_relative_surcharge != null) {
            if ($this->brand->retail_surcharge_status === SurchargeStatus::RELATIVE ) {
                $price *= $this->brand->retail_relative_surcharge / 100 + 1;
            }
        } else { // если Относительная надбавка для розницы в бренде = null , то используем общую надбавку
            if ($commonSurcharge->retail_surcharge_status === SurchargeStatus::RELATIVE) {
                $price *= $commonSurcharge->retail_relative_surcharge / 100 + 1;
            }
        }
        
        return $price;
    }
    
    /**
     * Считает финальную цену для опта
     * 
     * "Оптовая цена" = "Цена" или "Цена со скидкой" +
     *                  + "Абсолютная надбавка для опта" (бренда) или "Относительная надбавка для опта" (бренда)
     * 
     * @param int|float $price
     * 
     * @return int|float
     */
    public function calculatePriceWholesaleFinal($price)
    {
        if (empty($price)) {
            return null;
        }
        
        if ($this->brand->wholesale_surcharge_status === SurchargeStatus::ABSOLUTE) {
            $price += $this->brand->wholesale_absolute_surcharge;
        }

        if ($this->brand->wholesale_surcharge_status === SurchargeStatus::RELATIVE) {
            $price *= $this->brand->wholesale_relative_surcharge / 100 + 1;
        }

        /*$commonSurcharge = CommonSurcharge::findOne(1);

        if ($commonSurcharge->wholesale_surcharge_status === SurchargeStatus::ABSOLUTE) {
            $price += $commonSurcharge->wholesale_absolute_surcharge;
        }

        if ($commonSurcharge->wholesale_surcharge_status === SurchargeStatus::RELATIVE) {
            $price *= $commonSurcharge->wholesale_relative_surcharge / 100 + 1;
        }*/
        
        return $price;
    }
    
    /**
     * Получает финальную цену товара
     * 
     * @param int|float $currencyRate
     * @param int $priceType
     * 
     * @return int|float
     */
    public function getFinalPrice($currencyRate = null, $priceType = PriceType::RETAIL)
    {
        $finalPrice = ($priceType === PriceType::RETAIL)
            ? $this->price_retail_final
            : (($priceType === PriceType::WHOLESALE)
                ? $this->price_wholesale_final
                : false);
        
        if (false === $finalPrice) {
            throw new \LogicException('Финальная цена товара должна быть розничной или оптовой.');
        }
        
        if (null === $currencyRate) {
            return $finalPrice;
        }
        
        return $finalPrice * $currencyRate;
    }

    public function getFinalPriceWithoutDiscount($currencyRate = null, $priceType = PriceType::RETAIL)
    {
        $this->priceWithoutDiscountRetailFinal    = $this->calculatePriceRetailFinal($this->getStartPriceWithoutDiscount());
        $this->priceWithoutDiscountWholesaleFinal = $this->calculatePriceWholesaleFinal($this->getStartPriceWithoutDiscount());

        $finalPrice = ($priceType === PriceType::RETAIL)
            ? $this->priceWithoutDiscountRetailFinal
            : (($priceType === PriceType::WHOLESALE)
                ? $this->priceWithoutDiscountWholesaleFinal
                : false);

        if (false === $finalPrice) {
            throw new \LogicException('Финальная цена товара должна быть розничной или оптовой.');
        }

        if (null === $currencyRate) {
            return $finalPrice;
        }

        return $finalPrice * $currencyRate;
    }

    public function getFinalPriceWithDiscount($currencyRate = null, $priceType = PriceType::RETAIL)
    {
        if ($this->getStartPriceWithDiscount() != NULL) {
            $this->priceWithDiscountRetailFinal    = $this->calculatePriceRetailFinal($this->getStartPriceWithDiscount());
            $this->priceWithDiscountWholesaleFinal = $this->calculatePriceWholesaleFinal($this->getStartPriceWithDiscount());
        }

        $finalPrice = ($priceType === PriceType::RETAIL)
            ? $this->priceWithDiscountRetailFinal
            : (($priceType === PriceType::WHOLESALE)
                ? $this->priceWithDiscountWholesaleFinal
                : false);

        if (false === $finalPrice) {
            throw new \LogicException('Финальная цена товара должна быть розничной или оптовой.');
        }

        if (null === $currencyRate) {
            return $finalPrice;
        }

        return $finalPrice * $currencyRate;
    }
    
    /**
     * Конвертирует цену в доллары
     * @param int|float|null $price
     * @return int|float|null
     */
    public static function convertToUsd($price = null)
    {
        if (!$price) {
            return null;
        }
        
        if (Yii::$app->currencyCode !== 'USD') {
            return $price / Yii::$app->currencyRate;
        }
        
        return $price;
    }
    
    public function getCost($withDiscount = true)
    {

        $cost = $this->getQuantity() * $this->getFinalPrice(Yii::$app->currencyRate, Yii::$app->priceType);
        $costEvent = new CostCalculationEvent([
            'baseCost' => $cost,
        ]);
        if ($this instanceof Component)
            $this->trigger(CartPositionInterface::EVENT_COST_CALCULATION, $costEvent);
        if ($withDiscount)
            $cost = max(0, $cost - $costEvent->discountValue);
        return $cost;
    }

    public function getFictitiousCost()
    {
        $oldPrice = $this->price_discount_active && $this->price_discount ? $this->getFinalPriceWithoutDiscount(\Yii::$app->currencyRate, \Yii::$app->priceType) : null;
        $fictitiousPrice = \Yii::$app->currencyRate ? $this->fictitious_price * \Yii::$app->currencyRate : $this->fictitious_price;

        $cost = $this->getQuantity() * ($fictitiousPrice ? $fictitiousPrice :  $oldPrice);
        $costEvent = new CostCalculationEvent([
            'baseCost' => $cost,
        ]);
        if ($this instanceof Component)
            $this->trigger(CartPositionInterface::EVENT_COST_CALCULATION, $costEvent);

        return $cost;
    }

    public static function getActiveSizes()
    {
        return self::find()
            ->active()
            ->fetchSizes()
            ->column()
        ;
    }

    public static function getAllActiveSizes($brand_id = null, $category_id = null)
    {
        /*$productSizesQuery = Product::find()
            ->select(new Expression('DISTINCT size_id AS size,size.value AS sizeValue'))->andWhere(['IS NOT','size_id', null])
            ->active()
            ->joinWith('sizes.size')
            ->orderBy('sizeValue')
        ;*/

        // переделано, т.к. при получении моделей Product->all() подтягиваются связи с LinkerBehavior и получаются лишние дублирующиеся запросы
        $sizeQuery = Size::find()
            ->select(new Expression('DISTINCT size_id AS size,size.value AS sizeValue'))
            ->andWhere(['IS NOT','size_id', null])
            ->andWhere(['product.status' => STATUS_ACTIVE])
            ->joinWith('productSizes.product')
            ->orderBy('sizeValue')
        ;

        if ($brand_id) {
            $sizeQuery->andWhere(['brand_id' => $brand_id]);
        }

        if ($category_id) {
            $sizeQuery->andWhere(['category_id' => $category_id]);
        }

        $activeSizeList = ArrayHelper::map($sizeQuery->all(), 'size', 'sizeValue');

        return $activeSizeList;
    }

    public static function getActiveSizesInBrand($brandId)
    {
        return self::find()
            ->active()
            ->fromBrand($brandId)
            ->fetchSizes()
            ->column()
        ;
    }

    public static function getActiveSizesInCategory($categoryIds)
    {
        return self::find()
            ->active()
            ->fromCategory($categoryIds)
            ->fetchSizes()
            ->column()
        ;
    }
    
    public function getFirstPhoto()
    {
        return isset($this->productPhotos[0]) ? $this->productPhotos[0]['path'] : '';
    }
    
    public function getIndexHref()
    {
        return Url::toRoute(['product/index',
            'categoryPath' => $this->getCategoryPath(),
            'slug' => $this->slug,
        ]);
    }
    
    public function getFirstPhotoHref($width = null, $height = null, $fit = 'crop')
    {
        return Yii::$app->glide->createSignedUrl([
            'glide/index',
            'path' => $this->getFirstPhoto(),
            'w' => $width,
            'h' => $height,
            'fit' => $fit,
            'q' => 85
        ], true);
    }
    
    public function updateFinalPrices()
    {
        $price = $this->getStartPrice();
        $priceRetailFinal = $this->calculatePriceRetailFinal($price);
        $priceWholesaleFinal = $this->calculatePriceWholesaleFinal($price);

        // если цена со скидкой 0 или null -> снимаем галочку с "Показывать цену со скидкой"
        $this->price_discount ?: $this->updateAttributes(['price_discount_active' => STATUS_INACTIVE]);

        $this->updateAttributes([
            'price_retail_final' => $priceRetailFinal,
            'price_wholesale_final' => $priceWholesaleFinal,
        ]);
    }
    
    public static function getOrderStrategy($sortMode, $priceType)
    {
        $defaultOrder = [
            'orders_count' => SORT_DESC,
            'conversion' => SORT_DESC,
            'ctr' => SORT_DESC,
            'id' => SORT_DESC,
        ];
        
        // по возрастанию цены
        if (SortMode::PRICE_ASC == $sortMode) {
            $priceTypeField = (PriceType::RETAIL == $priceType)
                ? 'price_retail_final'
                : 'price_wholesale_final';
            
            return ['defaultOrder' => array_merge([$priceTypeField => SORT_ASC], $defaultOrder)];
        }
        
        // по убыванию цены
        if (SortMode::PRICE_DESC == $sortMode) {
            $priceTypeField = (PriceType::RETAIL == $priceType)
                ? 'price_retail_final'
                : 'price_wholesale_final';
            
            return ['defaultOrder' => array_merge([$priceTypeField => SORT_DESC], $defaultOrder)];
        }
        
        // по популярности
        // if (SortMode::VIEWED == $sortMode) {
        //     /* ... */
        // }
        
        // по новинкам
        if (SortMode::CREATED == $sortMode) {
            return ['defaultOrder' => array_merge(['id' => SORT_DESC], $defaultOrder)];
        }
        
        // по CTR
        if (SortMode::CTR == $sortMode) {
            return ['defaultOrder' => array_merge(['ctr' => SORT_DESC], $defaultOrder)];
        }
        
        // по возрастанию конверсии
        if (SortMode::CONVERSION_ASC == $sortMode) {
            return ['defaultOrder' => array_merge(['conversion' => SORT_ASC], $defaultOrder)];
        }
        
        // по убыванию конверсии
        if (SortMode::CONVERSION_DESC == $sortMode) {
            return ['defaultOrder' => array_merge(['conversion' => SORT_DESC], $defaultOrder)];
        }
        
        // по возрастанию кол-во показов
        if (SortMode::IMPRESSIONS_ASC == $sortMode) {
            return ['defaultOrder' => array_merge(['impressions' => SORT_ASC], $defaultOrder)];
        }
        
        // по убыванию кол-во показов
        if (SortMode::IMPRESSIONS_DESC == $sortMode) {
            return ['defaultOrder' => array_merge(['impressions' => SORT_DESC], $defaultOrder)];
        }
        
        // default
        return ['defaultOrder' => $defaultOrder];
    }
    
    /**
     * @see https://trello.com/c/dMzBGiXY
     */
    public function getCreatedOrUpdatedUserInfo($id)
    {
        $user = User::findOne($id);
                            
        if (null === $user) {
            return null;
        }
        
        return sprintf('%s (%s)', $user->username, $user->email);
    }
    
    public function getBrandAndSkuString()
    {
        return sprintf('%s %s', $this->brand->name, $this->sku);
    }

    public function getOrderProductsForCourierCount()
    {
        return $this->hasMany(OrderProduct::className(), [
            'product_id' => 'id',
            //'courier_status' => 5 // OrderStatus::EQUIPMENT
        ])->where(['courier_status' => 5])->count();
    }

    public function getItems()
    {
        return $this->hasMany(OrderProduct::className(), [
            'product_id' => 'id',
            //'courier_status' => 5 // OrderStatus::EQUIPMENT
        ]);
    }

    public function getVideos()
    {
        return $this->hasMany(Video::class, ['product_id' => 'id']);
    }
}
