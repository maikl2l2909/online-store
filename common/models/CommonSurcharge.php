<?php

namespace common\models;

use Yii;
use yii\db\Expression;

/**
 * This is the model class for table "common_surcharge".
 *
 * @property int $id
 * @property int $retail_absolute_surcharge Абсолютная надбавка для розницы, $
 * @property int $retail_relative_surcharge Относительная надбавка для розницы, %
 * @property int $retail_surcharge_status Статус розничной надбавки
 * @property int $wholesale_absolute_surcharge Абсолютная надбавка для опта, $
 * @property int $wholesale_relative_surcharge Относительная надбавка для опта, %
 * @property int $wholesale_surcharge_status Статус оптовой надбавки
 */
class CommonSurcharge extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'common_surcharge';
    }

    /**
     * @inheritdoc
     */
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        if (!$this->getIsNewRecord() && $this->isChangedSurchargeAttributes($changedAttributes)) {
            /*$products = Product::find()->joinWith('brand')->where(['brand.retail_relative_surcharge' => null])->each();

            foreach ($products as $product) {
                $product->updateFinalPrices();
            }*/

            // проход циклом по всем товарам для изменения стал превышать лимит времени выполнения скрипта
            Yii::$app->db
                ->createCommand("
                    UPDATE `product`
                    LEFT JOIN `brand` ON `product`.`brand_id` = `brand`.`id`
                    LEFT JOIN (
                        SELECT 
                            `product`.id as product_id,
                            @startPrice := IF(`product`.`price_discount_active` && `product`.`price_discount`, `product`.`price_discount`, `product`.`price`),
                            @priceRetailFinal := @startPrice,
                            @priceRetailFinal := @priceRetailFinal + `brand`.`wholesale_absolute_surcharge`, 
                            @priceRetailFinal := IF(`brand`.retail_surcharge_status = 1, @priceRetailFinal + `brand`.retail_absolute_surcharge, @priceRetailFinal),
                            @priceRetailFinal := IF(
                                `brand`.retail_relative_surcharge is not null,
                                IF(`brand`.retail_surcharge_status = 2, @priceRetailFinal * (`brand`.retail_relative_surcharge / 100 + 1), @priceRetailFinal),
                                IF(`common_surcharge`.retail_surcharge_status = 2, @priceRetailFinal * (`common_surcharge`.retail_relative_surcharge / 100 + 1), @priceRetailFinal)
                            ), 
                            @priceWholesaleFinal := `product`.`price`,
                            @priceWholesaleFinal := IF(`brand`.wholesale_surcharge_status = 1, @priceWholesaleFinal + `brand`.wholesale_absolute_surcharge, @priceWholesaleFinal),
                            @priceWholesaleFinal := IF(`brand`.wholesale_surcharge_status = 2, @priceWholesaleFinal * (`brand`.wholesale_relative_surcharge / 100 + 1), @priceWholesaleFinal),
                            @priceRetailFinal as priceRetailFinal,
                            @priceWholesaleFinal as priceWholesaleFinal
                        FROM `product`
                        LEFT JOIN `brand` ON `product`.`brand_id` = `brand`.`id`
                        LEFT JOIN `common_surcharge` ON 1
                    ) as newPriceTable ON `product`.`id` = newPriceTable.product_id
                    SET `product`.`price_retail_final` = newPriceTable.priceRetailFinal, `product`.`price_wholesale_final` = newPriceTable.priceWholesaleFinal
                    WHERE `brand`.`retail_relative_surcharge` IS null
                ")
                ->execute()
            ;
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
            // surcharges
            [['retail_relative_surcharge', 'wholesale_absolute_surcharge'], 'required'],
            [['retail_absolute_surcharge', 'wholesale_absolute_surcharge'], 'number'],
            [['retail_relative_surcharge', 'wholesale_relative_surcharge'], 'integer'],
            [['retail_surcharge_status',   'wholesale_surcharge_status'],   'integer'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID'),
            // surcharges
            'retail_absolute_surcharge' => Yii::t('common', 'Retail Absolute Surcharge, $'),
            'wholesale_absolute_surcharge' => Yii::t('common', 'Wholesale Absolute Surcharge, $'),
            'retail_relative_surcharge' => Yii::t('common', 'Retail Relative Surcharge, %'),
            'wholesale_relative_surcharge' => Yii::t('common', 'Wholesale Relative Surcharge, %'),
            'retail_surcharge_status' => Yii::t('common', 'Retail Surcharge Status'),
            'wholesale_surcharge_status' => Yii::t('common', 'Wholesale Surcharge Status'),
        ];
    }
}
