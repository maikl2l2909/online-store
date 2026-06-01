<?php

namespace backend\models;

use Yii;
use DateTime;
use DateInterval;
use DatePeriod;
use yii\db\Query;
use yii\db\Connection;
use yii\helpers\ArrayHelper;
use common\components\UpdateCaseBuilder;
use common\components\direct\NbrbExchangeRates;

class AdvertStatisticRows
{
    /**
     * Проверит последнюю дату в таблице {{%advert_statistic}} и добавит
     * новые даты на неделю вперёд (заполняя от последней даты), если
     * сегодняшняя дата больше последней даты из таблицы
     * 
     * @return void
     */
    public static function checkLastDate()
    {
        /** @var DateTime */
        $lastDate = self::getLastDate();
        
        /** @var DateTime */
        $todayDate = self::getTodayDate();
        
        if ($todayDate > $lastDate) {
            self::insertNextRows($lastDate, $todayDate);
        }
    }
    
    /**
     * Получит последнюю дату из таблицы {{%advert_statistic}} в чистом формате Y-m-d
     * 
     * @return DateTime
     */
    public static function getLastDate()
    {
        $result = (new Query)
            ->from('{{%advert_statistic}}')
            ->select('date')
            ->orderBy(['id' => SORT_DESC])
            ->limit(1)
            ->column()
        ;
        
        return new DateTime($result[0]);
    }
    
    /**
     * Получит сегодняшную дату в чистом формате Y-m-d
     * 
     * @return DateTime
     */
    public static function getTodayDate()
    {
        return new DateTime(date('Y-m-d'));
    }
    
    /**
     * Вставляет следующие даты в таблицу {{%advert_statistic}}
     * 
     * @param DateTime $startDate
     * @param DateTime $endDate
     * 
     * @return void
     */
    private static function insertNextRows(DateTime $startDate, DateTime $endDate)
    {
        // rewind to next day for start date
        $startDate->modify('+1 day');
        
        // add 7 days and rewind last day to 23:59:59 for end date
        $endDate->modify('+8 day -1 second');
        
        $dateInterval = new DateInterval('P1D');
        $datePeriod = new DatePeriod($startDate, $dateInterval, $endDate);
        
        $rows = [];
        
        foreach ($datePeriod as $date) {
            $rows[][] = $date->format('Y-m-d');
        }
        
        Yii::$app->db
            ->createCommand()
            ->batchInsert('{{%advert_statistic}}', ['date'], $rows)
            ->execute()
        ;
    }
    
    /**
     * Проверит {{advert_statistic}}.yandex_direct_rates на текущую дату и если
     * курс на эту дату не задан, то обновит его за последние 365 дней
     * 
     * @return void
     */
    public static function checkLastRate()
    {
        $lastRate = self::getLastRate();
        
        if ($lastRate == 0) {
            self::updateYandexDirectRates();
        }
    }
    
    /**
     * Получит курс за текущую дату
     * 
     * @return float
     */
    public static function getLastRate()
    {
        $todayDate = date('Y-m-d');
        
        $result = (new Query)
            ->from('{{%advert_statistic}}')
            ->select('yandex_direct_rates')
            ->where(['date' => $todayDate])
            ->column()
        ;
        
        return (float) $result[0];
    }
    
    /**
     * Получит список всех курсов BYN/USD из {{advert_statistic}}.yandex_direct_rates
     * 
     * @return array
     */
    public static function getYandexDirectRates()
    {
        return (new \yii\db\Query)
            ->from('{{%advert_statistic}}')
            ->select(['date', 'yandex_direct_rates'])
            ->where(['<=', 'date', date('Y-m-d')])
            ->indexBy('date')
            ->orderBy(['date' => SORT_DESC])
            ->all()
        ;
    }
    
    /**
     * Делает запрос к API НБРБ и получает курс BYN/USD за последние 365 дней, а далее
     * формирует SQL-запрос на вставку и обновляет {{advert_statistic}}.yandex_direct_rates
     * 
     * @throws \Exception|\Throwable
     * 
     * @return void
     */
    public static function updateYandexDirectRates()
    {
        $dynamicsRates = (new NbrbExchangeRates)->getDynamicsRates(
            NbrbExchangeRates::USD,
            (new DateTime)->modify('-364 days'),
            new DateTime
        );
        
        $ratesRules = ArrayHelper::getColumn($dynamicsRates, function ($element) {
            return [
                (new \DateTime($element['Date']))->format('Y-m-d'),
                $element['Cur_OfficialRate'],
            ];
        });
        
        $sql = new UpdateCaseBuilder([
            'advert_statistic' => [
                [
                    'updateColumn' => 'yandex_direct_rates',
                    'caseColumn' => 'date',
                    'rules' => $ratesRules,
                    'default' => '0.0000',
                ],
            ],
        ]);
        
        Yii::$app->db->transaction(function (Connection $db) use ($sql) {
            $db->createCommand($sql)->execute();
        });
    }
    
    /**
     * Обновить колонки yandex_direct_* в таблице {{%advert_statistic}} из данных
     * по ежедневному отчёту из API Директа, API Analytics, API Метрики
     * 
     * @param array $googleAdWordsDailyReport
     * @param array $googleAnalyticsDailyReport
     * @param array $yandexMetrikaDailyReport
     * 
     * @throws \Exception|\Throwable
     * 
     * @return void
     */
    public static function updateYandexDirectColumns(array $googleAdWordsDailyReport, array $googleAnalyticsDailyReport, array $yandexMetrikaDailyReport)
    {
        $clicksRules = ArrayHelper::getColumn($googleAdWordsDailyReport, function ($row) {
            return [
                $row['Date'],
                $row['Clicks'],
            ];
        });
        
        $costRules = ArrayHelper::getColumn($googleAdWordsDailyReport, function ($row) {
            return [
                $row['Date'],
                $row['Cost'],
            ];
        });
        
        $gaGoalsRules = ArrayHelper::getColumn($googleAnalyticsDailyReport, function ($row) {
            return [
                $row['date'],
                $row['goalCompletions'],
            ];
        });
        
        $ymGoalsRules = ArrayHelper::getColumn($yandexMetrikaDailyReport, function ($row) {
            return [
                $row['date'],
                $row['goalVisits'],
            ];
        });
        
        #@+
        $advertStatisticColumns = [
            'advert_statistic' => [],
        ];
        
        if ($clicksRules) {
            $advertStatisticColumns['advert_statistic'][] = [
                'updateColumn' => 'yandex_direct_clicks',
                'caseColumn' => 'date',
                'rules' => $clicksRules,
                'default' => 0,
            ];
        }
        
        if ($costRules) {
            $advertStatisticColumns['advert_statistic'][] = [
                'updateColumn' => 'yandex_direct_cost',
                'caseColumn' => 'date',
                'rules' => $costRules,
                'default' => '0.00',
            ];
        }
        
        if ($gaGoalsRules) {
            $advertStatisticColumns['advert_statistic'][] = [
                'updateColumn' => 'yandex_direct_goals_ga',
                'caseColumn' => 'date',
                'rules' => $gaGoalsRules,
                'default' => 0,
            ];
        }
        
        if ($ymGoalsRules) {
            $advertStatisticColumns['advert_statistic'][] = [
                'updateColumn' => 'yandex_direct_goals_ym',
                'caseColumn' => 'date',
                'rules' => $ymGoalsRules,
                'default' => 0,
            ];
        }
        
        if (!$clicksRules || !$costRules || !$gaGoalsRules || !$ymGoalsRules) {
            return \Yii::$app->response->redirect(['yd-refresh']);
        }
        #@-
        
        $sql = new UpdateCaseBuilder($advertStatisticColumns);
        
        Yii::$app->db->transaction(function (Connection $db) use ($sql) {
            $db->createCommand($sql)->execute();
        });
    }
        
    /**
     * Обновить колонки google_adwords_* в таблице {{%advert_statistic}} из данных
     * по ежедневному отчёту из API AdWords, API Analytics, API Метрики
     * 
     * @param array $googleAdWordsDailyReport
     * @param array $googleAnalyticsDailyReport
     * @param array $yandexMetrikaDailyReport
     * 
     * @throws \Exception|\Throwable
     * 
     * @return void
     */
    public static function updateGoogleAdWordsColumns(array $googleAdWordsDailyReport, array $googleAnalyticsDailyReport, array $yandexMetrikaDailyReport)
    {
        $clicksRules = ArrayHelper::getColumn($googleAdWordsDailyReport, function ($row) {
            return [
                $row['Day'],
                $row['Clicks'],
            ];
        });
        
        $costRules = ArrayHelper::getColumn($googleAdWordsDailyReport, function ($row) {
            return [
                $row['Day'],
                $row['Cost'] / 1000000,
            ];
        });
        
        $gaGoalsRules = ArrayHelper::getColumn($googleAnalyticsDailyReport, function ($row) {
            return [
                $row['date'],
                $row['goalCompletions'],
            ];
        });
        
        $ymGoalsRules = ArrayHelper::getColumn($yandexMetrikaDailyReport, function ($row) {
            return [
                $row['date'],
                $row['goalVisits'],
            ];
        });
        
        #@+
        $advertStatisticColumns = [
            'advert_statistic' => [],
        ];
        
        if ($clicksRules) {
            $advertStatisticColumns['advert_statistic'][] = [
                'updateColumn' => 'google_adwords_clicks',
                'caseColumn' => 'date',
                'rules' => $clicksRules,
                'default' => 0,
            ];
        }
        
        if ($costRules) {
            $advertStatisticColumns['advert_statistic'][] = [
                'updateColumn' => 'google_adwords_cost',
                'caseColumn' => 'date',
                'rules' => $costRules,
                'default' => '0.00',
            ];
        }
        
        if ($gaGoalsRules) {
            $advertStatisticColumns['advert_statistic'][] = [
                'updateColumn' => 'google_adwords_goals_ga',
                'caseColumn' => 'date',
                'rules' => $gaGoalsRules,
                'default' => 0,
            ];
        }
        
        if ($ymGoalsRules) {
            $advertStatisticColumns['advert_statistic'][] = [
                'updateColumn' => 'google_adwords_goals_ym',
                'caseColumn' => 'date',
                'rules' => $ymGoalsRules,
                'default' => 0,
            ];
        }
        
        if (!$clicksRules || !$costRules || !$gaGoalsRules || !$ymGoalsRules) {
            return \Yii::$app->response->redirect(['ga-refresh']);
        }
        #@-
        
        $sql = new UpdateCaseBuilder($advertStatisticColumns);
        
        Yii::$app->db->transaction(function (Connection $db) use ($sql) {
            $db->createCommand($sql)->execute();
        });
    }
    
    /**
     * Обновить колонки instagram_* в таблице {{%advert_statistic}} из данных
     * по ежедневному отчёту из API Analytics и API Метрики
     * 
     * @param array $googleAnalyticsDailyReport
     * @param array $yandexMetrikaDailyReport
     * 
     * @throws \Exception|\Throwable
     * 
     * @return void
     */
    public static function updateInstagramColumns(array $googleAnalyticsDailyReport, array $yandexMetrikaDailyReport)
    {
        $gaGoalsRules = ArrayHelper::getColumn($googleAnalyticsDailyReport, function ($row) {
            return [
                $row['date'],
                $row['goalCompletions'],
            ];
        });
        
        $ymGoalsRules = ArrayHelper::getColumn($yandexMetrikaDailyReport, function ($row) {
            return [
                $row['date'],
                $row['goalVisits'],
            ];
        });
        
        $sql = new UpdateCaseBuilder([
            'advert_statistic' => [
                [
                    'updateColumn' => 'instagram_goals_ga',
                    'caseColumn' => 'date',
                    'rules' => $gaGoalsRules,
                    'default' => 0,
                ],
                [
                    'updateColumn' => 'instagram_goals_ym',
                    'caseColumn' => 'date',
                    'rules' => $ymGoalsRules,
                    'default' => 0,
                ],
            ],
        ]);
        
        Yii::$app->db->transaction(function (Connection $db) use ($sql) {
            $db->createCommand($sql)->execute();
        });
    }
}
