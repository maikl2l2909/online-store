<?php

namespace common\traits;

trait ListNameTrait
{
    /**
     * @return array
     */
    public static function getListName()
    {
        return self::find()
            ->select(['name', 'id'])
            ->indexBy('id')
            ->column()
        ;
    }
}
