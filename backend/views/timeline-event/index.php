<?php

use backend\assets\BackendAsset;
use backend\models\NotReceivedOrdersStatistic;
use miloschuman\highcharts\Highcharts;
use yii\widgets\Pjax;

/**
 * Eugine Terentev <eugine@terentev.net>
 * @var $this \yii\web\View
 * @var $model \common\models\TimelineEvent
 * @var $dataProvider \yii\data\ActiveDataProvider
 *
 * @var $leads int|string
 * @var $sentOrdersToday int
 * @var $sentOrdersWeek int
 * @var $sentOrders30Days int
/* @var $searchModel \backend\models\search\TimelineEventSearch */
$this->title = Yii::t('backend', 'Application timeline');
$icons = [
    'user'=>'<i class="fa fa-user bg-blue"></i>'
];

$this->registerCssFile(appendTimestamp('/css/timeline-event.css'), [
    'depends' => BackendAsset::class
]);

?>

<?php Pjax::begin() ?>
<div class="row">
    <?php /* ?>
    <div class="col-md-3 col-sm-6 col-xs-12">
        <!-- Apply any bg-* class to to the info-box to color it -->
        <div class="info-box bg-yellow">
            <span class="info-box-icon"><i class="fa fa-shopping-cart"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Заказы</span>
                <span class="info-box-number"><?= $leads ?></span>
                <!-- The progress section is optional -->
                <div class="progress">
                    <div class="progress-bar" style="width: <?= $leads/((date('j')-1)*50)*100 ?>%"></div>
                </div>
                <span class="progress-description"><?= Yii::$app->formatter->asPercent($leads/((date('j')-1)*50), 2) ?> от плана</span>
            </div><!-- /.info-box-content -->
        </div><!-- /.info-box -->
    </div>
 <?php */ ?>
    <div class="col-md-6">
    <?/*= \dosamigos\chartjs\ChartJs::widget([
        'type' => 'line',
        'options' => [
            'height' => 400,
            'width' => 400
        ],
        'data' => [
            'labels' => ["January", "February", "March", "April", "May", "June", "July"],
            'datasets' => [
                [
                    'label' => "My First dataset",
                    'backgroundColor' => "rgba(179,181,198,0.2)",
                    'borderColor' => "rgba(179,181,198,1)",
                    'pointBackgroundColor' => "rgba(179,181,198,1)",
                    'pointBorderColor' => "#fff",
                    'pointHoverBackgroundColor' => "#fff",
                    'pointHoverBorderColor' => "rgba(179,181,198,1)",
                    'data' => [65, 59, 90, 81, 56, 55, 40]
                ],
                [
                    'label' => "My Second dataset",
                    'backgroundColor' => "rgba(255,99,132,0.2)",
                    'borderColor' => "rgba(255,99,132,1)",
                    'pointBackgroundColor' => "rgba(255,99,132,1)",
                    'pointBorderColor' => "#fff",
                    'pointHoverBackgroundColor' => "#fff",
                    'pointHoverBorderColor' => "rgba(255,99,132,1)",
                    'data' => [28, 48, 40, 19, 96, 27, 100]
                ]
            ]
        ]
    ]);
    */?>
    </div>
    <div class="col-md-12">
        <?php
        $coefficientOf14DaysAgo = NotReceivedOrdersStatistic::getCoefficientOf14DaysAgo();
        if ($coefficientOf14DaysAgo) { ?>
        <p>Коэффициент незабора в пункте выдачи 14 дней назад (<?= \Yii::$app->formatter->asDate($coefficientOf14DaysAgo['date']) ?>)
            составлял <?= \Yii::$app->formatter->asPercent($coefficientOf14DaysAgo['coefficient'], 2) ?></p>
        <?php } ?>
    </div>

    <?php // Виджет "Главные показатели" ?>
    <div class="col-xs-12 col-sm-12 col-md-8 col-lg-4">
        <div class="mdc-card">
            <div class="card-header card-header-rose card-header-icon">
                <div class="card-icon"></div>
                <h4 class="card-title ">Главные показатели</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr class="text-center">
                                <th></th>
                                <th>30 дней</th>
                                <th>7 дней</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="text-right">
                                <td>Целевые&nbsp;посетители по&nbsp;Корзине</td>
                                <td>-</td>
                                <td>-</td>
                            </tr>
                            <tr class="text-right">
                                <td>CV<sub>0</sub> <span class="mdc-typography--caption">(в&nbsp;оформленные&nbsp;заказы)</span></td>
                                <td>-</td>
                                <td>-</td>
                            </tr>
                            <tr class="text-right">
                                <td>Оформленные заказы</td>
                                <td>
                                    <div class="table-data">
                                        <?php echo $totals['madeOrders'] ?>

                                        <?php if ($totalsDifference30days['madeOrders'] > 0) { ?>
                                            <div class="mdc-typography--caption changes_diff_positive">↑+<?php echo $totalsDifference30days['madeOrders'] ?></div>
                                        <?php } else { ?>
                                            <div class="mdc-typography--caption changes_diff_negative">↓-<?php echo abs($totalsDifference30days['madeOrders']) ?></div>
                                        <?php } ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="table-data">
                                        <?php echo $totals7days['madeOrders'] ?>

                                        <?php if ($totalsDifference7days['madeOrders'] > 0) { ?>
                                            <div class="mdc-typography--caption changes_diff_positive">↑+<?php echo $totalsDifference7days['madeOrders'] ?></div>
                                        <?php } else { ?>
                                            <div class="mdc-typography--caption changes_diff_negative">↓-<?php echo abs($totalsDifference7days['madeOrders']) ?></div>
                                        <?php } ?>
                                    </div>
                                </td>
                            </tr>
                            <tr class="text-right">
                                <td>CV<sub>1</sub> <span class="mdc-typography--caption">(в&nbsp;отправленные)</span></td>
                                <td>
                                    <div class="table-data">
                                        <?php echo Yii::$app->formatter->asPercent($totals['CV1']) ?>

                                        <?php if ($totalsDifference30days['CV1'] > 0) { ?>
                                            <div class="mdc-typography--caption changes_diff_positive">↑+<?php echo Yii::$app->formatter->asPercent($totalsDifference30days['CV1']) ?></div>
                                        <?php } else { ?>
                                            <div class="mdc-typography--caption changes_diff_negative">↓-<?php echo Yii::$app->formatter->asPercent(abs($totalsDifference30days['CV1'])) ?></div>
                                        <?php } ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="table-data">
                                        <?php echo Yii::$app->formatter->asPercent($totals7days['CV1']) ?>

                                        <?php if ($totalsDifference7days['CV1'] > 0) { ?>
                                            <div class="mdc-typography--caption changes_diff_positive">↑+<?php echo Yii::$app->formatter->asPercent($totalsDifference7days['CV1']) ?></div>
                                        <?php } else { ?>
                                            <div class="mdc-typography--caption changes_diff_negative">↓-<?php echo Yii::$app->formatter->asPercent(abs($totalsDifference7days['CV1'])) ?></div>
                                        <?php } ?>
                                    </div>
                                </td>
                            </tr>
                            <tr class="text-right">
                                <td>Отправленные заказы</td>
                                <td>
                                    <div class="table-data">
                                        <?php echo $totals['sentOrders'] ?>

                                        <?php if ($totalsDifference30days['sentOrders'] > 0) { ?>
                                            <div class="mdc-typography--caption changes_diff_positive">↑<?php echo $totalsDifference30days['sentOrders'] ?></div>
                                        <?php } else { ?>
                                            <div class="mdc-typography--caption changes_diff_negative">↓<?php echo abs($totalsDifference30days['sentOrders']) ?></div>
                                        <?php } ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="table-data">
                                        <?php echo $totals7days['sentOrders'] ?>

                                        <?php if ($totalsDifference7days['sentOrders'] > 0) { ?>
                                            <div class="mdc-typography--caption changes_diff_positive">↑<?php echo $totalsDifference7days['sentOrders'] ?></div>
                                        <?php } else { ?>
                                            <div class="mdc-typography--caption changes_diff_negative">↓<?php echo abs($totalsDifference7days['sentOrders']) ?></div>
                                        <?php } ?>
                                    </div>
                                </td>
                            </tr>
                            <tr class="text-right">
                                <td>CV<sub>2</sub> <span class="mdc-typography--caption">(в&nbsp;оплаты)</span></td>
                                <td>-</td>
                                <td>-</td>
                            </tr>
                            <tr class="text-right">
                                <td>Оплаченные заказы</td>
                                <td>-</td>
                                <td>-</td>
                            </tr>
                            <tr class="text-right">
                                <td>Средний чек</td>
                                <td>-</td>
                                <td>-</td>
                            </tr>
                            <tr class="text-right">
                                <td>Выручка</td>
                                <td>-</td>
                                <td>-</td>
                            </tr>
                            <tr class="text-right">
                                <td>Маржинальность</td>
                                <td>-</td>
                                <td>-</td>
                            </tr>
                            <tr class="text-right">
                                <td>Маржинальный доход</td>
                                <td>-</td>
                                <td>-</td>
                            </tr>



                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php // конец виджета "Главные показатели" ?>

    <?php // Виджет Лиды  ?>
    <?php if (Yii::$app->user->can('administrator')) { ?>
        <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">

            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Лиды</h4>
                </div>
                <div class="card-body">
                    <div class="card-data">
                        <div><span><?= Yii::$app->formatter->asDecimal($ordersToday) ?></span><br>
                            <span class="caption">сегодня</span>
                        </div>
                        <div><span><?= Yii::$app->formatter->asDecimal($ordersAverage, 1) ?></span><br>
                            <span class="caption">среднее<br>за день</span>
                        </div>
                        <div><span><?= Yii::$app->formatter->asDecimal($ordersMonth) ?></span><br>
                            <span class="caption" title="С 1 числа по сегодня включительно">с начала<br>месяца</span>
                        </div>
                    </div>
                    <div class="card-chart">
                        <?php echo Highcharts::widget([
                            'scripts' => [
                                'modules/exporting',
                                'themes/grid-light',
                            ],
                            'options' => [
                                'title' => false,
                                'chart' => [
                                    'height' => 100,
                                    'spacingLeft' => 0,
                                    //'marginLeft' => 30,
                                    'spacingRight' => 0,
                                ],
                                'xAxis' => [
                                    'categories' => array_keys(\yii\helpers\ArrayHelper::map($ordersPerDay, 'day', 'ordersDay')),
                                    'type' => 'datetime',
                                    'visible' => false,
                                    'title' => false,
                                ],
                                'yAxis' => [
                                    'title' => false,
                                    'visible' => true,
                                    'gridLineColor' => 'transparent',
                                    'minorGridLineColor' => 'transparent',
                                    'labels' => [
                                        'align' => 'right',
                                        'x' => 0,
                                        'y' => 0,
                                    ]
                                ],
                                'legend' => false,
                                'series' => [
                                    [
                                        'type' => 'area',
                                        'name' => 'Кол-во',
                                        'data' => array_values(array_map('intval', \yii\helpers\ArrayHelper::map($ordersPerDay, 'day', 'ordersDay'))),
                                        'marker' => [
                                            'radius' => 2,
                                        ],
                                    ],
                                ],
                            ]
                        ]); ?>
                    </div>
                </div>
            </div>

        </div>
    <?php } // конец виджета Лиды ?>

    <?php // виджет "Средний заказ в чеке"?>
    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Средний заказ в чеке (USD)</h4>
            </div>
            <div class="card-body">
        <div class="card-data">
            <div><span><?= Yii::$app->formatter->asDecimal($averageOrder['day'], 2); ?></span><br>
                <span class="caption">сегодня</span>
            </div>
            <div><span><?= Yii::$app->formatter->asDecimal($averageOrder['week'], 2); ?></span><br>
                <span class="caption" title="Последние 7 дней по вчера включительно">за 7 дней</span>
            </div>
            <div><span><?= Yii::$app->formatter->asDecimal($averageOrder['month'], 2); ?></span><br>
                <span class="caption" title="Последние 30 дней по вчера включительно">за 30 дней</span>
            </div>
        </div>
        <div class="card-chart">
        <?php echo \miloschuman\highcharts\Highcharts::widget([
            'scripts' => [
                'modules/exporting',
                'themes/grid-light',
            ],
            'options' => [
                  'title' => false,
                  'chart' => [
                      'height' => 115,
                      'spacingLeft' => 0,
                      'spacingRight' => 0,
                  ],
                  'xAxis' => [
                      'categories' => array_values(\yii\helpers\ArrayHelper::map($dataMapMonth, 'from', 'to')),
                      'type' => 'datetime',
                      'visible' => false,
                      'title' => false,
                  ],
                  'yAxis' => [
                      'title' => false,
                      'visible' => true,
                      'gridLinerColor' => 'transparent',
                      'minorGridLineColor' => 'transparent',
                      'labels' => [
                          'align' => 'left',
                          'x' => 0,
                          'y' => 0,

                      ]
                  ],
                  'legend' => false,
                  'tooltip' => [
                      'shared' => true,
                  ],
                  'series' => [
                      [
                          'type' => 'area',
                          'name' => 'Ср. за день',
                          'data' =>  array_values($averageOrder['everyday']),
                          'marker' => [
                              'radius' => 2,
                          ],
                      ]
                  ],
              ]
        ]);?>
    </div>
    </div>
        </div>
    </div>
    <?php // конец виджета "Средний заказ в чеке"?>

    <?php // виджет "Средняя маржа"?>
    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Средняя маржа (USD)</h4>
            </div>
            <div class="card-body">
                <div class="card-data">
                    <div><span><?= Yii::$app->formatter->asDecimal($averageMargin['day'], 2); ?></span><br>
                        <span class="caption">сегодня</span>
                    </div>
                    <div><span><?= Yii::$app->formatter->asDecimal($averageMargin['week'], 2); ?></span><br>
                        <span class="caption" title="Последние 7 дней по вчера включительно">за 7 дней</span>
                    </div>
                    <div><span><?= Yii::$app->formatter->asDecimal($averageMargin['month'], 2); ?></span><br>
                        <span class="caption" title="Последние 30 дней по вчера включительно">за 30 дней</span>
                    </div>
                </div>
                <div class="card-chart">
                    <?php echo \miloschuman\highcharts\Highcharts::widget([
                        'scripts' => [
                            'modules/exporting',
                            'themes/grid-light',
                        ],
                        'options' => [
                            'title' => false,
                            'chart' => [
                                'height' => 115,
                                'spacingLeft' => 0,
                                'spacingRight' => 0,
                            ],
                            'xAxis' => [
                                'categories' => array_values(\yii\helpers\ArrayHelper::map($dataMapMonth, 'from', 'to')),
                                'type' => 'datetime',
                                'visible' => false,
                                'title' => false,
                            ],
                            'yAxis' => [
                                'title' => false,
                                'visible' => true,
                                'gridLinerColor' => 'transparent',
                                'minorGridLineColor' => 'transparent',
                                'labels' => [
                                    'align' => 'left',
                                    'x' => 0,
                                    'y' => 0,

                                ]
                            ],
                            'legend' => false,
                            'tooltip' => [
                                'shared' => true,
                            ],
                            'series' => [
                                [
                                    'type' => 'area',
                                    'name' => 'Ср. маржа за день',
                                    'data' =>  array_values($averageMargin['everyday']),
                                    'marker' => [
                                        'radius' => 2,
                                    ],
                                ]
                            ],
                        ]
                    ]);?>
                </div>
            </div>
        </div>
    </div>
    <?php // конец виджета "Средняя маржа"?>


    <?php // Виджет Конверсия  ?>
        <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">

            <div class="card">
                <div class="card-header">
                    <h4 class="card-title" title="Визиты в лиды">Конверсия</h4>
                </div>
                <div class="card-body">
                    <div class="card-data">
                        <div><span><?= $conversionToday ?></span><br>
                            <span class="caption">сегодня</span>
                        </div>
                        <div><span><?= $conversionWeek ?></span><br>
                            <span class="caption" title="Включая сегодняшний день">за 7 дней</span>
                        </div>
                        <div><span><?= $conversionMonth ?></span><br>
                            <span class="caption">за 30 дней</span>
                        </div>
                    </div>
                    <div class="card-chart">
                        <?php echo Highcharts::widget([
                            'scripts' => [
                                'modules/exporting',
                                'themes/grid-light',
                            ],
                            'options' => [
                                'title' => false,
                                'chart' => [
                                    'height' => 114,
                                    'spacingLeft' => 0,
                                    //'marginLeft' => 30,
                                    'spacingRight' => 0,
                                ],
                                'xAxis' => [
                                    'categories' => array_keys(\yii\helpers\ArrayHelper::map($dataMap, 'from', 'visits_to_orders')),
                                    'type' => 'datetime',
                                    'visible' => false,
                                    'title' => false,
                                ],
                                'yAxis' => [
                                    'title' => false,
                                    'visible' => true,
                                    'gridLineColor' => 'transparent',
                                    'minorGridLineColor' => 'transparent',
                                    'labels' => [
                                        'align' => 'right',
                                        'x' => 0,
                                        'y' => 0,
                                    ]
                                ],
                                'legend' => false,
                                'tooltip' => [
                                    'pointFormat' => 'Конверсия: {point.y} %',
                                    'shared' => true
                                ],
                                'series' => [
                                    [
                                        'type' => 'area',
                                        'data' => array_values(array_map('floatval', \yii\helpers\ArrayHelper::map($dataMap, 'from', 'visits_to_orders'))),
                                        'marker' => [
                                            'radius' => 2,
                                        ],
                                    ],
                                ],
                            ]
                        ]); ?>
                    </div>
                </div>
            </div>

        </div>
    <?php // конец виджета Лиды ?>

    <?php /* ВИДЖЕТ ОТПРАВЛЕННЫЕ ТОВАРЫ */ ?>
    <?php if (Yii::$app->user->can('chief')) { ?>
        <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">

            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Отправленные заказы</h4>
                </div>
                <div class="card-body">
                    <div class="card-data">
                        <div><span><?= Yii::$app->formatter->asDecimal($sentOrdersToday) ?></span><br>
                            <span class="caption">сегодня</span>
                        </div>
                        <div><span><?= Yii::$app->formatter->asDecimal($sentOrdersWeek) ?></span><br>
                            <span class="caption" title="Последние 7 дней по вчера включительно">за 7 дней</span>
                        </div>
                        <div><span><?= Yii::$app->formatter->asDecimal($sentOrders30Days) ?></span><br>
                            <span class="caption" title="Последние 30 дней по вчера включительно">за 30 дней</span>
                        </div>
                    </div>
                    <div class="card-chart">
                        <?php echo Highcharts::widget([
                            'scripts' => [
                                'modules/exporting',
                                'themes/grid-light',
                            ],
                            'options' => [
                                'title' => false,
                                'chart' => [
                                    'height' => 115,
                                    'spacingLeft' => 0,
                                    //'marginLeft' => 30,
                                    'spacingRight' => 0,
                                ],
                                'xAxis' => [
                                    'categories' => array_keys(\yii\helpers\ArrayHelper::map($sentOrdersMonth, 'day', 'count_order')),
                                    'type' => 'datetime',
                                    'visible' => false,
                                    'title' => false,
                                ],
                                'yAxis' => [
                                    'title' => false,
                                    'visible' => true,
                                    'gridLineColor' => 'transparent',
                                    'minorGridLineColor' => 'transparent',
                                    'labels' => [
                                        'align' => 'right',
                                        'x' => 0,
                                        'y' => 0,
                                    ]
                                ],
                                'legend' => false,
                                'series' => [
                                    [
                                        'type' => 'area',
                                        'name' => 'Кол-во',
                                        'data' => array_values(array_map('intval', \yii\helpers\ArrayHelper::map($sentOrdersMonth, 'day', 'count_order'))),
                                        'marker' => [
                                            'radius' => 2,
                                        ],
                                    ],
                                ],
                            ]
                        ]); ?>
                    </div>
                </div>
            </div>

        </div>
    <?php } // конец виджета ОТПРАВЛЕННЫЕ ТОВАРЫ ?>

    <div class="clearfix"></div>

    <a href="<?= \yii\helpers\Url::to(['product/index', 'category_status' => 'newProducts']); ?>" style="color:#ffffff;">
        <div class="btn btn-success btn-sm" style="margin: 10px;">
            <span style="border-right: 1px solid #ffffff; padding-right: 5px;">Новые товары</span>
            <span style="padding-left: 5px;"><?= $newProducts ?></span>
        </div>
    </a>

    <div class="col-md-12">
        <?php if ($dataProvider->count > 0): ?>
            <ul class="timeline">
                <?php foreach ($dataProvider->getModels() as $model): ?>
                    <?php if (!isset($date) || $date != Yii::$app->formatter->asDate($model->created_at)): ?>
                        <!-- timeline time label -->
                        <li class="time-label">
                            <span class="bg-blue">
                                <?php echo Yii::$app->formatter->asDate($model->created_at) ?>
                            </span>
                        </li>
                        <?php $date = Yii::$app->formatter->asDate($model->created_at) ?>
                    <?php endif; ?>
                    <li>
                        <?php
                            try {
                                $viewFile = sprintf('%s/%s', $model->category, $model->event);
                                echo $this->render($viewFile, ['model' => $model]);
                            } catch (\yii\base\InvalidParamException $e) {
                                echo $this->render('_item', ['model' => $model]);
                            }
                        ?>
                    </li>
                <?php endforeach; ?>
                <li>
                    <i class="fa fa-clock-o">
                    </i>
                </li>
            </ul>
        <?php else: ?>
            <?php echo Yii::t('backend', 'No events found') ?>
        <?php endif; ?>
    </div>
    <div class="col-md-12 text-center">
        <?php echo \yii\widgets\LinkPager::widget([
            'pagination'=>$dataProvider->pagination,
            'options' => ['class' => 'pagination']
        ]) ?>
    </div>
</div>
<?php Pjax::end() ?>

