<?php

namespace common\components\direct;

use Biplane\YandexDirect\Api\V5\Reports;
use Biplane\YandexDirect\Api\V5\Report\ReportDefinitionBuilder;
use Biplane\YandexDirect\Api\V5\Report\FormatEnum;
use Biplane\YandexDirect\Api\V5\Report\ReportTypeEnum;
use Biplane\YandexDirect\Api\V5\Report\DateRangeTypeEnum;
use Biplane\YandexDirect\Api\V5\Report\FieldEnum;
use Biplane\YandexDirect\Api\V5\Report\ReportRequest;
use common\components\TsvParser;
use yii\helpers\ArrayHelper;

class YandexDirectReport
{
    /**
     * @var ReportsCollection
     */
    public $reportsCollection;
    
    /**
     * Внедряем зависимости через конструктор
     * 
     * @param ReportsCollection $reportsCollection
     * 
     * @return void
     */
    public function __construct(ReportsCollection $reportsCollection)
    {
        $this->reportsCollection = $reportsCollection;
    }
    
    /**
     * Получит дневную статистику по дням
     * 
     * @param array $yandexDirectRates
     * 
     * @return array
     */
    public function getDailyReport(array $yandexDirectRates)
    {
        $definition = (new ReportDefinitionBuilder)
            ->setFormat(FormatEnum::TSV)
            ->setReportName(uniqid())
            ->setReportType(ReportTypeEnum::ACCOUNT_PERFORMANCE_REPORT)
            ->setDateRangeType(DateRangeTypeEnum::ALL_TIME)
            ->setFieldNames([
                FieldEnum::DATE,
                FieldEnum::CLICKS,
                FieldEnum::COST,
            ])
            ->addOrderBy(FieldEnum::DATE, false)
        ;
        
        $request = (new ReportRequest)
            ->returnMoneyAsFloat()
            ->skipReportHeader()
            ->skipReportSummary()
        ;
        
        $data = [];
        
        foreach ($this->reportsCollection as $report) {
            if ($report->includeVat) {
                $definition->includeVat();
            }
            
            if ($report->includeDiscount) {
                $definition->includeDiscount();
            }
            
            $request->setDefinition($definition);
            
            $response = $report->getReady($request);
            
            $raw = $response->getData();
            
            $array = TsvParser::rawToArray($raw);
            
            // Конвертируем $ в Br, т. к. в базе все денежные значения хранятся
            // в Br, а на вывод конвертируются в $. Нужно приводить к единому знаменателю
            // в силу того, что у разных аккаунтов Директа разная валюта счёта.
            if ($report->accountCurrency === 'USD') {
                array_walk($array, function (&$row) use ($yandexDirectRates) {
                    $row['Cost'] *= $yandexDirectRates[$row['Date']]['yandex_direct_rates'];
                });
            }
            
            // Своя ставка НДС. Прибаляется поверх $report->includeVat,
            // если оное установлено как true.
            if ($report->customVat) {
                array_walk($array, function (&$row) use ($report) {
                    $row['Cost'] *= $report->customVat;
                });
            }
            
            // Округляем до 2-х знаков после запятой. Если будет нужна точность
            // после распаковки, то нужно расщирить поле [[yandex_direct_cost]]
            // до decimal(12,6) и не использовать round() и хранить неокруглённые
            // значения.
            array_walk($array, function (&$row) {
                $row['Cost'] = round($row['Cost'], 2);
            });
            
            # combine/
            $tmpData = ArrayHelper::index($array, function ($row) {
                return strtotime($row['Date']);
            });
            
            if (!$data) {
                $data += $tmpData;
                continue;
            }
            
            foreach ($tmpData as $key => $value) {
                if (!isset($data[$key])) {
                    $data[$key] = $value;
                    continue;
                }
                
                $data[$key]['Clicks'] += $value['Clicks'];
                $data[$key]['Cost'] += $value['Cost'];
            }
            # ./combine
        }
        
        return $data;
    }
}
