<?php
/**
 * Require core files
 */
require_once(__DIR__ . '/../helpers.php');

/**
 * Setting path aliases
 */
Yii::setAlias('@base', realpath(__DIR__.'/../../'));
Yii::setAlias('@common', realpath(__DIR__.'/../../common'));
Yii::setAlias('@frontend', realpath(__DIR__.'/../../frontend'));
Yii::setAlias('@backend', realpath(__DIR__.'/../../backend'));
Yii::setAlias('@console', realpath(__DIR__.'/../../console'));
Yii::setAlias('@storage', realpath(__DIR__.'/../../storage'));
Yii::setAlias('@courier', realpath(__DIR__.'/../../courier'));
Yii::setAlias('@vendor', realpath(__DIR__.'/../../vendor'));
Yii::setAlias('@tests', realpath(__DIR__.'/../../tests'));
Yii::setAlias('@storageWebSource', realpath(__DIR__.'/../../storage/web/source'));
Yii::setAlias('@shipper', realpath(__DIR__.'/../../shipper'));
Yii::setAlias('@opt', realpath(__DIR__.'/../../opt'));

/**
 * Status constants
 */
const STATUS_INACTIVE = 0;
const STATUS_ACTIVE = 1;
const STATUS_DELETED = 2;

/**
 * Setting url aliases
 */
Yii::setAlias('@frontendUrl', env('FRONTEND_HOST_INFO') . env('FRONTEND_BASE_URL'));
Yii::setAlias('@backendUrl', env('BACKEND_HOST_INFO') . env('BACKEND_BASE_URL') );
Yii::setAlias('@storageUrl', env('STORAGE_HOST_INFO') . env('STORAGE_BASE_URL'));
Yii::setAlias('@shipperUrl', env('SHIPPER_HOST_INFO') . env('SHIPPER_BASE_URL'));
Yii::setAlias('@courierUrl', env('COURIER_HOST_INFO') . env('COURIER_BASE_URL'));
Yii::setAlias('@optUrl', env('OPT_HOST_INFO') . env('OPT_BASE_URL'));
