<?php

namespace common\helpers;

class Highcharts
{
    public static function createAttendanceChart($chartName, $labelName, array $categories, array $series)
    {
        $chartOptions = [
            'chart' => [
                'type' => 'line',
            ],
            'title' => [
                'text' => $chartName,
            ],
            'xAxis' => [
                'categories' => $categories,
                'crosshair' => true,
            ],
            'yAxis' => [
                'title' => [
                    'text' => $labelName,
                ],
            ],
            'plotOptions' => [
                'line' => [
                    'dataLabels' => [
                        'enabled' => true,
                    ],
                    'enableMouseTracking' => true,
                ],
            ],
            'series' => $series,
        ];
        
        return json_encode($chartOptions);
    }
    
    public static function createUserStatisticChart($chartName, $labelName, array $categories, array $series)
    {
        $chartOptions = [
            'chart' => [
                'type' => 'column',
            ],
            'title' => [
                'text' => $chartName,
            ],
            'xAxis' => [
                'categories' => $categories,
                'crosshair' => true,
            ],
            'yAxis' => [
                'title' => [
                    'text' => $labelName,
                ],
            ],
            'plotOptions' => [
                'line' => [
                    'dataLabels' => [
                        'enabled' => true,
                    ],
                    'enableMouseTracking' => true,
                ],
            ],
            'series' => $series,
        ];
        
        return json_encode($chartOptions);
    }
}
