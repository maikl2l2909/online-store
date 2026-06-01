<?php

namespace common\events;

use yii2mod\enum\helpers\BaseEnum;

class EventType extends BaseEnum
{
    const ORDER_CREATED = 1;
    const ORDER_STATUS_CHANGED = 2;
    const ORDER_NOTE_ADD = 3;
}
