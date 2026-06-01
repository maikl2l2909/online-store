<?php

namespace backend\controllers;

use Yii;

use Carbon\Carbon;
use yii\web\Controller;
use yii\data\ArrayDataProvider;
use backend\services\YandexMetrikaService;
use backend\services\OrderStatisticService;
use backend\exceptions\BackwardsPeriodException;
use backend\exceptions\InvalidGroupException;

class OrderStatisticController extends Controller
{
    /**
     * @var $startDate Carbon Дата начала периода
     * @var $endDate Carbon Дата окончания периода
     * @var $groupBy string Режим группировки отчёта (day, week, month)
     */
    public $startDate,
           $endDate,
           $groupBy;
    
    /**
     * @var YandexMetrikaService
     */
    public $yandexMetrikaService;
    
    /**
     * @var OrderStatisticService
     */
    public $orderStatisticService;
    
    /**
     * Внедряем зависимости через конструктор
     * 
     * @param string $id
     * @param \yii\base\Module $module
     * @param array $config
     * 
     * @throws BackwardsPeriodException
     * @throws InvalidGroupException
     * 
     * @return void
     */
    public function __construct($id, $module, $config = [])
    {
        $start = Yii::$app->request->get('startDate', '-29 days');
        $end = Yii::$app->request->get('endDate', 'now');
        
        $this->startDate = new Carbon($start);
        $this->endDate = new Carbon($end);
        $this->groupBy = Yii::$app->request->get('groupBy', 'day');
        
        if ($this->startDate > $this->endDate) {
            throw new BackwardsPeriodException;
        }
        
        if (!preg_match('~(day|week|month)~', $this->groupBy)) {
            throw new InvalidGroupException;
        }
        
        $this->yandexMetrikaService = new YandexMetrikaService(Yii::$app->yaMetrika);
        $this->orderStatisticService = new OrderStatisticService($this->startDate, $this->endDate, $this->groupBy);
        
        parent::__construct($id, $module, $config);
    }
    
    /**
     * Страница статистики заказов с кешируемыми данными на 60 минут
     * 
     * @return string
     */
    public function actionIndex()
    {
        $cacheKeyName = $this->getCacheKeyName();
        $cacheDuration = 3600;
        
        /** @var array */
        $dataMap = Yii::$app->cache->getOrSet(array_merge($cacheKeyName, ['dataMap']), function () {
            $yandexMetrikaReport = $this->yandexMetrikaService->getReportForPeriod($this->startDate, $this->endDate, $this->groupBy);
            $orderStatisticReport = $this->orderStatisticService->getReport();
            $this->orderStatisticService->bindReports($yandexMetrikaReport, $orderStatisticReport);
            return $this->orderStatisticService->getDataMap();
        }, $cacheDuration);
        
        /** @var array */
        $totalMap = Yii::$app->cache->getOrSet(array_merge($cacheKeyName, ['totalMap']), function () {
            return $this->orderStatisticService->getTotalMap();
        }, $cacheDuration);
        
        $dataProvider = new ArrayDataProvider([
            'allModels' => $dataMap,
            'pagination' => [
                'pageSize' => 50,
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                ],
                'attributes' => [
                    'id',
                    'visits',
                    'orders_count',
                    'orders_sent_count',
                    'cost_price_products',
                    'cost_orders',
                    'cost_difference',
                    'margin_from_order',
                    'margin_from_sent_order',
                    'visits_to_orders',
                    'orders_to_sent_orders',
                    'visits_to_sent_orders',
                ],
            ],
        ]);
        
        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'startDate' => Yii::$app->request->get('startDate'),
            'endDate' => Yii::$app->request->get('endDate'),
            'groupBy' => $this->groupBy,
            'totalMap' => $totalMap,
        ]);
    }
    
    /**
     * Вернёт набор полей для имени отчёта
     * 
     * @return array
     */
    private function getCacheKeyName()
    {
        return [
            $this->startDate->format('Y-m-d'),
            $this->endDate->format('Y-m-d'),
            $this->groupBy,
        ];
    }
}
