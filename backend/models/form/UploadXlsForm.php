<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 18.06.2019
 * Time: 10:41
 */

namespace backend\models\form;

use yii\base\Model;
use yii\web\UploadedFile;

class UploadXlsForm extends Model
{
    /**
     * @var UploadedFile
     */
    public $xlsFile;

    public function rules()
    {
        return [
            [['xlsFile'], 'file', 'skipOnEmpty' => false, 'extensions' => 'xls', 'checkExtensionByMimeType' => false],
        ];
    }

    public function upload()
    {
        if ($this->validate()) {
            $this->xlsFile->saveAs(\Yii::getAlias('@storage') . '/xls/manufacturer_xls_catalog' . '.' . $this->xlsFile->extension);
            return true;
        } else {
            return false;
        }
    }
}