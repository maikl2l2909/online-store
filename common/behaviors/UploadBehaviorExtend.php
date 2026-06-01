<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 04.09.2017
 * Time: 10:38
 */

namespace common\behaviors;

use trntv\filekit\behaviors\UploadBehavior;

class UploadBehaviorExtend extends UploadBehavior
{
    /**
     * @var string
     */
    public $color_idAttribute;
    /**
     * @var integer
     */
    public $imageWidthAttribute;
    /**
     * @var integer
     */
    public $imageHeightAttribute;

    /**
     * @return array
     */
    public function fields()
    {
        $fields = [
            $this->attributePathName ? : 'path' => $this->pathAttribute,
            $this->attributeBaseUrlName ? : 'base_url' => $this->baseUrlAttribute,
            'type' => $this->typeAttribute,
            'size' => $this->sizeAttribute,
            'name' => $this->nameAttribute,
            'color_id' => $this->color_idAttribute,
            'order' => $this->orderAttribute,
            'image_width' => $this->imageWidthAttribute,
            'image_height' => $this->imageHeightAttribute,
        ];

        if ($this->attributePrefix !== null) {
            $fields = array_map(function ($fieldName) {
                return $this->attributePrefix . $fieldName;
            }, $fields);
        }

        return $fields;
    }
}