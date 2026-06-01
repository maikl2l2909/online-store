<?php

use yii\helpers\Html;
use yii\web\View;
use backend\assets\HighchartsAsset;
use backend\assets\DateRangePickerAsset;
use backend\assets\UriJsAsset;
use common\helpers\Highcharts;

HighchartsAsset::register($this);
DateRangePickerAsset::register($this);
UriJsAsset::register($this);

$attendanceOptions = Highcharts::createAttendanceChart('Посещаемость', null, $categories, $series['attendance']);
$this->registerJs("Highcharts.chart('attendance', {$attendanceOptions})", View::POS_END);

$percentNewVisitorsOptions = Highcharts::createUserStatisticChart('Статистика посетителей', null, $categories, $series['user_statistic']);
$this->registerJs("Highcharts.chart('user-statistic', {$percentNewVisitorsOptions})", View::POS_END);

$this->title = Yii::t('backend', 'Yandex.Metrika');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="yandex-metrika-index">
    
    <p>
        <div class="btn-group">
            <?php foreach (['day' => 'По дням', 'week' => 'По неделям', 'month' => 'По месяцам'] as $groupName => $groupText) {
                $buttonClass = 'btn btn-default btn-xs';
                
                if ($groupBy === $groupName) {
                    $buttonClass .= ' active';
                }
                
                echo Html::a(
                    $groupText,
                    [
                        'yandex-metrika/index',
                        'groupBy' => $groupName,
                        'startDate' => Yii::$app->request->get('startDate'),
                        'endDate' => Yii::$app->request->get('endDate'),
                    ],
                    [
                        'class' => $buttonClass,
                    ]
                );
            } ?>
        </div>
        
        <div id="report-range" class="btn btn-default btn-xs">
            <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>&nbsp;
            <span><!-- ex.: 5 декабря 2017 г. — 3 января 2018 г. --></span>
        </div>
    </p>
    
    <div id="attendance" style="width: 99%;">Загрузка...</div>
    
    <div id="user-statistic" style="width: 99%; margin-top: 20px;">Загрузка...</div>
</div>
