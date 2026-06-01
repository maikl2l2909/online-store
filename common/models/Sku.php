<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "sku".
 *
 * @property string $barcode
 * @property int $product_id
 * @property string $vendor_code
 * @property string $manufacturer_color
 * @property int $size_id
 * @property int $quantity_in_stock
 * @property int $quantity_manufacturer
 * @property int $quantity_reserved_stock
 * @property int $brand_id
 * @property string $manufacturer_price
 *
 * @property Product $product
 */
class Sku extends \yii\db\ActiveRecord
{
    public $vendorCodeManufacturerColorIndex;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'sku';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            //[['barcode'], 'required'],
            [['product_id', 'size_id', 'quantity_in_stock', 'quantity_manufacturer', 'quantity_reserved_stock', 'brand_id'], 'integer'],
            [['barcode', 'vendor_code'], 'string', 'max' => 255],
            [['manufacturer_price'], 'number'],
            [['manufacturer_color', 'vendorCodeManufacturerColorIndex'], 'safe'],
            [['barcode'], 'unique'],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::className(), 'targetAttribute' => ['product_id' => 'id']],
            [['size_id'], 'exist', 'skipOnError' => true, 'targetClass' => Size::className(), 'targetAttribute' => ['size_id' => 'id']],
            [['brand_id'], 'exist', 'skipOnError' => true, 'targetClass' => Brand::className(), 'targetAttribute' => ['brand_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'barcode' => 'Штрихкод',
            'product_id' => 'ID товара',
            'vendor_code' => 'Артикул',
            'manufacturer_color' => 'Цвет производителя',
            'size_id' => 'Размер',
            'quantity_in_stock' => 'Кол-во на складе',
            'quantity_manufacturer' => 'Кол-во у производителя',
            'quantity_reserved_stock' => 'Зарезервированные единицы',
            'brand_id' => 'Brand ID',
            'manufacturer_price' => 'Цена производителя',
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
     * @return \yii\db\ActiveQuery
     */
    public function getBrand()
    {
        return $this->hasOne(Brand::class, ['id' => 'brand_id']);
    }
}
