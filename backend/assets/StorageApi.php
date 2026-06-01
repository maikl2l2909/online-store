<?php

namespace backend\assets;

use yii\web\AssetBundle;

class StorageApi extends AssetBundle
{
    public $sourcePath = '@bower/jquery-storage-api';
    public $js         = ['jquery.storageapi.min.js'];
    public $depends    = [BackendAsset::class];
}
