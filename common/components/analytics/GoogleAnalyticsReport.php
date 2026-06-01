<?php

namespace common\components\analytics;

use Google_Service_AnalyticsReporting;
use Google_Service_AnalyticsReporting_ReportRequest;
use Google_Service_AnalyticsReporting_Dimension;
use Google_Service_AnalyticsReporting_Metric;
use Google_Service_AnalyticsReporting_DateRange;
use Google_Service_AnalyticsReporting_SegmentDimensionFilter;
use Google_Service_AnalyticsReporting_DimensionFilterClause;
use Google_Service_AnalyticsReporting_OrderBy;
use Google_Service_AnalyticsReporting_GetReportsRequest;
use Google_Service_AnalyticsReporting_GetReportsResponse;

class GoogleAnalyticsReport
{
    const GOOGLE_ADWORDS_SOURCE = 'google';
    const YANDEX_DIRECT_SOURCE = 'yandex';
    const INSTAGRAM_SOURCE = 'instagram';
    
    /**
     * @var Google_Service_AnalyticsReporting
     */
    public $analytics;
    
    /**
     * @var Google_Service_AnalyticsReporting_ReportRequest
     */
    public $request;
    
    /**
     * Внедряем зависимости через конструктор
     * 
     * @param $analytics Google_Service_AnalyticsReporting
     * @param $request Google_Service_AnalyticsReporting_ReportRequest
     * 
     * @return void
     */
    public function __construct(Google_Service_AnalyticsReporting $analytics, Google_Service_AnalyticsReporting_ReportRequest $request)
    {
        $this->analytics = $analytics;
        $this->request = $request;
    }
    
    /**
     * Получает отчёт по достигнутым целям для CPC-каналов
     *  
     * @param int $goalId
     * @param string $sourceFilterName
     *
     * @return array
     */
    public function getDailyReport($goalId, $sourceFilterName)
    {
        # dimensions/
        $dateDimension = new Google_Service_AnalyticsReporting_Dimension;
        $dateDimension->setName('ga:date');
        
        /*$sourceDimension = new Google_Service_AnalyticsReporting_Dimension;
        $sourceDimension->setName('ga:source');*/
        
        /*$mediumDimension = new Google_Service_AnalyticsReporting_Dimension;
        $mediumDimension->setName('ga:medium');*/
        # /dimensions
        
        # metrics/
        $goalsMetric = new Google_Service_AnalyticsReporting_Metric;
        $goalsMetric->setExpression("ga:goal{$goalId}Completions");
        $goalsMetric->setAlias('goalCompletions');
        # /metrics
        
        # periods/
        $dateRange = new Google_Service_AnalyticsReporting_DateRange;
        $dateRange->setStartDate('364daysAgo');
        $dateRange->setEndDate('today');
        # /periods
        
            # filter cpc/
            $cpcFilter = new Google_Service_AnalyticsReporting_SegmentDimensionFilter;
            $cpcFilter->setDimensionName('ga:medium');
            $cpcFilter->setOperator('EXACT');
            $cpcFilter->setExpressions('cpc');
            # /filter cpc
            
            # filter referral/
            $referralFilter = new Google_Service_AnalyticsReporting_SegmentDimensionFilter;
            $referralFilter->setDimensionName('ga:medium');
            $referralFilter->setOperator('EXACT');
            $referralFilter->setExpressions('referral');
            # /filter referral
            
            # filter smm/
            $smmFilter = new Google_Service_AnalyticsReporting_SegmentDimensionFilter;
            $smmFilter->setDimensionName('ga:medium');
            $smmFilter->setOperator('EXACT');
            $smmFilter->setExpressions('smm');
            # /filter smm
            
            # filter google/
            $googleFilter = new Google_Service_AnalyticsReporting_SegmentDimensionFilter;
            $googleFilter->setDimensionName('ga:source');
            $googleFilter->setOperator('EXACT');
            $googleFilter->setExpressions('google');
            # /filter google
            
            # filter yandex/
            $yandexFilter = new Google_Service_AnalyticsReporting_SegmentDimensionFilter;
            $yandexFilter->setDimensionName('ga:source');
            $yandexFilter->setOperator('EXACT');
            $yandexFilter->setExpressions('yandex');
            # /filter yandex
            
            # filter yabs.yandex.ru/
            $yabsYandexRuFilter = new Google_Service_AnalyticsReporting_SegmentDimensionFilter;
            $yabsYandexRuFilter->setDimensionName('ga:source');
            $yabsYandexRuFilter->setOperator('EXACT');
            $yabsYandexRuFilter->setExpressions('yabs.yandex.ru');
            # /filter yabs.yandex.ru
            
            # filter yandex.ru/
            $yandexRuFilter = new Google_Service_AnalyticsReporting_SegmentDimensionFilter;
            $yandexRuFilter->setDimensionName('ga:source');
            $yandexRuFilter->setOperator('EXACT');
            $yandexRuFilter->setExpressions('yandex.ru');
            # /filter yandex.ru
            
            # filter yandex.by/
            $yandexByFilter = new Google_Service_AnalyticsReporting_SegmentDimensionFilter;
            $yandexByFilter->setDimensionName('ga:source');
            $yandexByFilter->setOperator('EXACT');
            $yandexByFilter->setExpressions('yandex.by');
            # /filter yandex.by
            
            # filter instagram/
            $instagramFilter = new Google_Service_AnalyticsReporting_SegmentDimensionFilter;
            $instagramFilter->setDimensionName('ga:source');
            $instagramFilter->setOperator('EXACT');
            $instagramFilter->setExpressions('instagram');
            # /filter instagram
            
        # orders/
        $dateOrderByDesc = new Google_Service_AnalyticsReporting_OrderBy;
        $dateOrderByDesc->setFieldName('ga:date');
        $dateOrderByDesc->setSortOrder('DESCENDING');
        # /orders
        
        if (self::GOOGLE_ADWORDS_SOURCE === $sourceFilterName) {
            $mediumFilterClause = new Google_Service_AnalyticsReporting_DimensionFilterClause;
            $mediumFilterClause->setFilters([$cpcFilter]);
            
            $sourceFilterClause = new Google_Service_AnalyticsReporting_DimensionFilterClause;
            $sourceFilterClause->setFilters([$googleFilter]);
            
            $this->request->setDimensionFilterClauses([$mediumFilterClause, $sourceFilterClause]);
        }
        
        if (self::YANDEX_DIRECT_SOURCE === $sourceFilterName) {
            $mediumFilterClause = new Google_Service_AnalyticsReporting_DimensionFilterClause;
            $mediumFilterClause->setFilters([$cpcFilter, $referralFilter]);
            
            $sourceFilterClause = new Google_Service_AnalyticsReporting_DimensionFilterClause;
            $sourceFilterClause->setFilters([$yandexFilter, $yabsYandexRuFilter, $yandexRuFilter, $yandexByFilter]);
            
            $this->request->setDimensionFilterClauses([$mediumFilterClause, $sourceFilterClause]);
        }
        
        if (self::INSTAGRAM_SOURCE === $sourceFilterName) {
            $mediumFilterClause = new Google_Service_AnalyticsReporting_DimensionFilterClause;
            $mediumFilterClause->setFilters([$smmFilter]);
            
            $sourceFilterClause = new Google_Service_AnalyticsReporting_DimensionFilterClause;
            $sourceFilterClause->setFilters([$instagramFilter]);
            
            $this->request->setDimensionFilterClauses([$mediumFilterClause, $sourceFilterClause]);
        }
        
        $this->request->setDimensions([$dateDimension/*, $sourceDimension, $mediumDimension*/]);
        $this->request->setMetrics($goalsMetric);
        $this->request->setDateRanges($dateRange);
        $this->request->setOrderBys($dateOrderByDesc);
        
        $body = new Google_Service_AnalyticsReporting_GetReportsRequest;
        $body->setReportRequests($this->request);
        
        $response = $this->analytics->reports->batchGet($body);
        
        return $this->asDataTable($response);
    }
    
    /**
     * Преобразует данные отчёта в табличную структуру
     * 
     * @param Google_Service_AnalyticsReporting_GetReportsResponse $response
     * 
     * @return array
     */
    private function asDataTable(Google_Service_AnalyticsReporting_GetReportsResponse $response)
    {
        $dataTable = [];
        
        foreach ($response->getReports() as $report) {
            $simpleObject = $report->toSimpleObject();
            
            $dimensionHeader = $simpleObject->columnHeader->dimensions;
            $metricHeader = $simpleObject->columnHeader->metricHeader->metricHeaderEntries;
            
            foreach ($simpleObject->data->rows as $i => $row) {
                foreach ($row->dimensions as $key => $value) {
                    // получит название колонки группироки без ga:
                    $columnName = preg_replace('/ga:/', null, $dimensionHeader[$key]);

                    if ('date' === $columnName) {
                        // Конвертирует дату в формат Y-m-d. Пример: 20180205 -> 2018-02-05
                        $value = preg_replace('/^(\d{4})(\d{2})(\d{2})$/', '$1-$2-$3', $value);
                    }
                    
                    $dataTable[$i][$columnName] = $value;
                }
                
                foreach ($row->metrics as $metric) {
                    foreach ($metric->values as $key => $value) {
                        // получит название колонки метрики без ga:
                        $columnName = preg_replace('/ga:/', null, $metricHeader[$key]->name);
                        
                        $dataTable[$i][$columnName] = $value;
                    }
                }
            }
            
            // работаем только с первым отчётом, если нужно обработать
            // все отчёты, то пишем логику вместо break и индексируем
            // массив $dataTable[] по названию отчёта или его ключу
            break;
        }
        
        return $dataTable;
    }
}
