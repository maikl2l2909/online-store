<?php

namespace common\components\direct;

use Ramsey\Collection\AbstractCollection;
use common\components\direct\Report;

class ReportsCollection extends AbstractCollection
{
    public function getType()
    {
        return Report::class;
    }
}
