<?php

namespace common\models;

class AppConfigException implements \yii\base\Exception
{
    public function getName()
    {
        return 'AppConfigException';
    }
}
