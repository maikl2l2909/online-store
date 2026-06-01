<?php

namespace common\models;

use Yii;
use yii\base\Exception;

/**
 * This is the model class for table "barcode_belpost_config".
 *
 * @property int $id
 * @property string $barcode_current
 * @property string $barcode_last
 */
class BarcodeBelpostConfig extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'barcode_belpost_config';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['barcode_current', 'barcode_last'], 'string', 'max' => 8],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'barcode_current' => Yii::t('common', 'Barcode Current'),
            'barcode_last' => Yii::t('common', 'Barcode Last'),
        ];
    }

    public static function updateCurrentBarcode()
    {
        try {
            $barcode = self::findOne(1);
            $barcodeCurrent = (int)$barcode->barcode_current;
            $barcodeLast = (int)$barcode->barcode_last;

            if ($barcodeCurrent < $barcodeLast) {
                $barcodeCurrentUpdate = $barcodeCurrent + 1;
                $barcodeCurrentUpdate = str_pad($barcodeCurrentUpdate, 8, '0', STR_PAD_LEFT); // заполнение ведущими нулями
                $barcode->updateAttributes(['barcode_current' => $barcodeCurrentUpdate]);
                return true;
            }
        } catch (Exception $e) {
            return false;
        }
    }


    public static function getCurrentBarcode()
    {
        $barcode = self::findOne(1);
        return $barcode->barcode_current;
    }

    public static function getBarcode()
    {
        $barcode = self::findOne(1);
        return $barcode;
    }
}
