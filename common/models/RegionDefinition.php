<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "region_definition".
 *
 * @property string $postal_code
 * @property string $city_name
 * @property string $country_name
 */
class RegionDefinition extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'region_definition';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['postal_code'], 'required'],
            [['postal_code', 'city_name', 'country_name'], 'string', 'max' => 255],
            [['postal_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'postal_code' => 'Postal Code',
            'city_name' => 'City Name',
            'country_name' => 'Country Name',
        ];
    }
}
