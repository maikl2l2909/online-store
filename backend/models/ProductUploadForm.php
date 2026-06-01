<?php

namespace backend\models;

use Yii;
use yii\base\Model;

class ProductUploadForm extends Model
{
    public $vendorId;
    public $csvDelimiter;
    public $csvFile;
    
    public function rules()
    {
        return [
            [['vendorId', 'csvDelimiter'], 'required'],
            [['vendorId', 'csvDelimiter'], 'safe'],
            [['csvFile'], 'file', 'skipOnEmpty' => false, 'extensions' => 'csv'],
        ];
    }
    
    public function attributeLabels()
    {
        return [
            'vendorId' => Yii::t('backend', 'Vendor'),
            'csvDelimiter' => Yii::t('backend', 'Csv Delimiter'),
            'csvFile' => Yii::t('backend', 'Csv File'),
        ];
    }
}
