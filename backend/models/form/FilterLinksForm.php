<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 13.03.2020
 * Time: 16:45
 */

namespace backend\models\form;


class FilterLinksForm extends \yii\base\Model
{
    /** @var integer Категория */
    public $category_id;

    /** @var integer Бренд */
    public $brand_id;

    /** @var integer Размер */
    public $productSizes_ids;

    /** @var integer Цвет */
    public $productColors_ids;

    /** @var string Рост */
    public $height;

    /** @var string Дипазон цен */
    public  $price_range;

    /** @var string Скидка */
    public  $discount_range;

    public function rules()
    {
        return [
            [['productSizes_ids', 'productColors_ids', 'brand_id'], 'each', 'rule' => ['integer']],
            [['height', 'category_id', 'brand_id', 'productSizes_ids', 'productColors_ids', 'price_range', 'discount_range'],
                'default', 'value' => null, 'isEmpty' => function ($value) {
                return empty($value) || ($value[0] == '' && count($value) == 1);
            }],
            [['price_range'], 'match', 'pattern' => '~^\d+;\d+$|^\d+;max$~'],
        ];
    }

    public function attributeLabels()
    {
        return [];
    }
}