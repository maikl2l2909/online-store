<?php

namespace backend\helpers;

class StatisticReportHelper
{
    public function formatDateOrPeriod(\backend\models\form\StatisticReportForm $searchForm, $row)
    {
        return ('day' === $searchForm->groupBy)
            ? \Yii::$app->formatter->asDate($row['startDate'], 'dd.MM.y')
            : sprintf(
                '%s — %s',
                \Yii::$app->formatter->asDate($row['startDate'], 'dd.MM.y'),
                \Yii::$app->formatter->asDate($row['endDate'], 'dd.MM.y')
            )
        ;
    }
}
