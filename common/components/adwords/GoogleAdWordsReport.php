<?php

namespace common\components\adwords;

// Дата прекращения поддержки https://developers.google.com/adwords/api/docs/sunset-dates?hl=ru
use Google\AdsApi\AdWords\AdWordsSession;
//use Google\AdsApi\AdWords\v201806\cm\ReportDefinitionReportType;
use Google\AdsApi\AdWords\v201809\cm\ReportDefinitionReportType;
//use Google\AdsApi\AdWords\v201806\cm\Selector;
use Google\AdsApi\AdWords\v201809\cm\Selector;
//use Google\AdsApi\AdWords\Reporting\v201806\DownloadFormat;
use Google\AdsApi\AdWords\Reporting\v201809\DownloadFormat;
//use Google\AdsApi\AdWords\Reporting\v201806\ReportDefinition;
use Google\AdsApi\AdWords\Reporting\v201809\ReportDefinition;
//use Google\AdsApi\AdWords\Reporting\v201806\ReportDefinitionDateRangeType;
use Google\AdsApi\AdWords\Reporting\v201809\ReportDefinitionDateRangeType;
//use Google\AdsApi\AdWords\Reporting\v201806\ReportDownloader;
use Google\AdsApi\AdWords\Reporting\v201809\ReportDownloader;
use Google\AdsApi\AdWords\ReportSettingsBuilder;

class GoogleAdWordsReport
{
    /**
     * @var Reports
     */
    public $session;
    
    /**
     * Внедряем зависимости через конструктор
     * 
     * @param Reports $session
     * 
     * @return void
     */
    public function __construct(AdWordsSession $session)
    {
        $this->session = $session;
    }
    
    /**
     * Получит дневную статистику по дням
     * 
     * @return array
     */
    public function getDailyReport()
    {
        $selector = (new Selector)->setFields(['Date', 'Clicks', 'Cost']);
        
        $reportDefinition = new ReportDefinition;
        $reportDefinition->setSelector($selector);
        $reportDefinition->setReportName(uniqid());
        $reportDefinition->setDateRangeType(ReportDefinitionDateRangeType::ALL_TIME);
        $reportDefinition->setReportType(ReportDefinitionReportType::ACCOUNT_PERFORMANCE_REPORT);
        $reportDefinition->setDownloadFormat(DownloadFormat::TSV);
        
        $reportDownloader = new ReportDownloader($this->session);
        
        $reportSettingsOverride = (new ReportSettingsBuilder)
            ->skipReportHeader(true)
            ->skipReportSummary(true)
            ->includeZeroImpressions(true)
            ->build()
        ;
        
        $reportDownloadResult = $reportDownloader->downloadReport($reportDefinition, $reportSettingsOverride);
        
        $raw = $reportDownloadResult->getAsString();
        
        return \common\components\TsvParser::rawToArray($raw);
    }
}
