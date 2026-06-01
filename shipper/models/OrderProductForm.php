<?php

namespace shipper\models;

use yii\base\Model;
use common\enums\OrderProductVendorStatus;

class OrderProductForm extends Model
{
    /** @var int */
    public $vendor_status;
    
    /** @var string */
    public $vendor_comment;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['vendor_status'], 'required', 'message' => false],
            [['vendor_status'], 'in', 'range' => OrderProductVendorStatus::getConstantsByName()],
            [['vendor_comment'], 'string'],
        ];
    }
}
