<?php

namespace backend\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\ContentNegotiator;
use yii\filters\VerbFilter;
use yii\web\BadRequestHttpException;
use backend\models\AdvertStatistic;
use backend\models\AdvertStatisticRows;
use backend\models\search\AdvertStatisticSearch;
use common\components\direct\YandexDirectReport;
use common\components\direct\YandexDirectUpdateHistory;
use common\components\adwords\GoogleAdWordsReport;
use common\components\adwords\GoogleAdwordsUpdateHistory;
use common\components\instagram\InstagramUpdateHistory;
use common\components\metrika\YandexMetrikaReport;
use common\components\analytics\GoogleAnalyticsReport;
use backend\exceptions\BackwardsPeriodException;
use backend\exceptions\InvalidGroupException;
use Carbon\Carbon;

class AdvertStatisticController extends Controller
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
     * @var YandexDirectReport
     */
    public $yandexDirectReport;
    
    /**
     * @var GoogleAdWordsReport
     */
    public $googleAdWordsReport;
    
    /**
     * @var YandexMetrikaReport
     */
    public $yandexMetrikaReport;
    
    /**
     * @var GoogleAnalyticsReport 
     */
    public $googleAnalyticsReport;
    
    /**
     * Внедряем зависимости через конструктор
     * 
     * @param string $id
     * @param \yii\base\Module $module
     * @param YandexDirectReport $yandexDirectReport
     * @param GoogleAdWordsReport $googleAdWordsReport
     * @param array $config
     * 
     * @return void
     */
    public function __construct(
        $id,
        $module,
        YandexDirectReport $yandexDirectReport,
        GoogleAdWordsReport $googleAdWordsReport,
        YandexMetrikaReport $yandexMetrikaReport,
        GoogleAnalyticsReport $googleAnalyticsReport,
        $config = []
    ) {
        parent::__construct($id, $module, $config);
        
        $this->startDate = new Carbon(Yii::$app->request->get('startDate', '-29 days'));
        $this->endDate = new Carbon(Yii::$app->request->get('endDate', 'now'));
        $this->groupBy = Yii::$app->request->get('groupBy', 'day');
        
        if ($this->startDate > $this->endDate) {
            throw new BackwardsPeriodException;
        }
        
        if (!preg_match('~(day|week|month)~', $this->groupBy)) {
            throw new InvalidGroupException;
        }
        
        $this->yandexDirectReport = $yandexDirectReport;
        $this->googleAdWordsReport = $googleAdWordsReport;
        $this->yandexMetrikaReport = $yandexMetrikaReport;
        $this->googleAnalyticsReport = $googleAnalyticsReport;
    }
    
    public function behaviors()
    {
        return [
            [
                'class' => ContentNegotiator::className(),
                'only' => ['update'],
                'formats' => [
                    'application/json' => Response::FORMAT_JSON,
                ],
            ],
            [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
        ];
    }
    
    /**
     * Получит статистику из API Директа, API Analytics, API Метрики и обновит
     * колонки yandex_direct_* в таблице {{%advert_statistic}}. Елси все операции
     * выполняться успешно, то сработает перенаправление в advert_statistic/index.
     * Операция может занимать > 60 сек из-за готовности оффлайн отчёта API Директа.
     * Можно вынести в консоль и поставить на Cron
     * 
     * @return \yii\web\Response
     */
    public function actionYdRefresh()
    {
        set_time_limit(0);
        
        $yandexDirectRates = AdvertStatisticRows::getYandexDirectRates();
        $yandexDirectDailyReport = $this->yandexDirectReport->getDailyReport($yandexDirectRates);
        $googleAnalyticsDailyReport = $this->googleAnalyticsReport->getDailyReport(Yii::$app->params['googleAnalytics']['deliveryButtonGoalId'], GoogleAnalyticsReport::YANDEX_DIRECT_SOURCE);
        $yandexMetrikaDailyReport = $this->yandexMetrikaReport->getDailyReport(Yii::$app->params['yandexMetrika']['deliveryButtonGoalId'], YandexMetrikaReport::YANDEX_DIRECT_ENGINE_NAME);
        
        if (count($yandexMetrikaDailyReport) < 10) {
            return $this->redirect(['yd-refresh']);
        }
        
        AdvertStatisticRows::updateYandexDirectColumns($yandexDirectDailyReport, $googleAnalyticsDailyReport, $yandexMetrikaDailyReport);
        YandexDirectUpdateHistory::addLastUpdateTime();
        
        return $this->redirect(Yii::$app->request->referrer ?? ['index']);
    }
    
    /**
     * Получит статистику из API AdWords, API Analytics, API Метрики и обновит
     * колонки google_adwords_* в таблице {{%advert_statistic}}. Елси все операции
     * выполняться успешно, то сработает перенаправление в advert_statistic/index
     * 
     * @return \yii\web\Response
     */
    public function actionGaRefresh()
    {
        set_time_limit(0);
        
        $googleAdWordsDailyReport = $this->googleAdWordsReport->getDailyReport();
        $googleAnalyticsDailyReport = $this->googleAnalyticsReport->getDailyReport(Yii::$app->params['googleAnalytics']['deliveryButtonGoalId'], GoogleAnalyticsReport::GOOGLE_ADWORDS_SOURCE);
        $yandexMetrikaDailyReport = $this->yandexMetrikaReport->getDailyReport(Yii::$app->params['yandexMetrika']['deliveryButtonGoalId'], YandexMetrikaReport::GOOGLE_ADWORDS_ENGINE_NAME);
        
        if (count($yandexMetrikaDailyReport) < 10) {
            return $this->redirect(['ga-refresh']);
        }
        
        AdvertStatisticRows::updateGoogleAdWordsColumns($googleAdWordsDailyReport, $googleAnalyticsDailyReport, $yandexMetrikaDailyReport);
        GoogleAdwordsUpdateHistory::addLastUpdateTime();
        
        return $this->redirect(Yii::$app->request->referrer ?? ['index']);
    }
    
    /**
     * Получит статистику из API Analytics и API Метрики и обновит
     * колонки instagram_* в таблице {{%advert_statistic}}. Елси все операции
     * выполняться успешно, то сработает перенаправление в advert_statistic/index
     * 
     * @return \yii\web\Response
     */
    public function actionInstagramRefresh()
    {
        set_time_limit(0);
        
        $googleAnalyticsDailyReport = $this->googleAnalyticsReport->getDailyReport(Yii::$app->params['googleAnalytics']['deliveryButtonGoalId'], GoogleAnalyticsReport::INSTAGRAM_SOURCE);
        $yandexMetrikaDailyReport = $this->yandexMetrikaReport->getDailyReport(Yii::$app->params['yandexMetrika']['deliveryButtonGoalId'], YandexMetrikaReport::INSTAGRAM_ENGINE_NAME);
        
        if (count($yandexMetrikaDailyReport) < 10) {
            return $this->redirect(['instagram-refresh']);
        }
        
        AdvertStatisticRows::updateInstagramColumns($googleAnalyticsDailyReport, $yandexMetrikaDailyReport);
        InstagramUpdateHistory::addLastUpdateTime();
        
        return $this->redirect(Yii::$app->request->referrer ?? ['index']);
    }
    
    public function actionIndex()
    {
        $filterModel = new AdvertStatisticSearch();
        $dataProvider = $filterModel->search($this->startDate, $this->endDate, $this->groupBy);
        
        /** @var int Последнее время обновления Директа в UNIX timestamp */
        $yandexDirectLastUpdateTime = YandexDirectUpdateHistory::getLastUpdateTime();
        
        /** @var int Последнее время обновления AdWords в UNIX timestamp */
        $googleAdwordsLastUpdateTime = GoogleAdwordsUpdateHistory::getLastUpdateTime();
        
        /** @var int Последнее время обновления Instagram в UNIX timestamp */
        $instagramLastUpdateTime = InstagramUpdateHistory::getLastUpdateTime();

        $totals = [
            'googleAdwordsClicks' => $dataProvider->query->sum('google_adwords_clicks') ?? 0,
            'googleAdwordsCost' => $dataProvider->query->sum('google_adwords_cost') ?? 0,
            'googleAdwordsGoalsGa' => $dataProvider->query->sum('google_adwords_goals_ga') ?? 0,
            'googleAdwordsGoalsYm' => $dataProvider->query->sum('google_adwords_goals_ym') ?? 0,
            'googleAdwordsCostGoal' => $dataProvider->query->sum('google_adwords_cost') / (($dataProvider->query->sum('google_adwords_goals_ga') + $dataProvider->query->sum('google_adwords_goals_ym')) / 2) ?? 0,
            'yandexDirectClicks' => $dataProvider->query->sum('yandex_direct_clicks') ?? 0,
            'yandexDirectCost' => $dataProvider->query->sum('yandex_direct_cost') ?? 0,
            'yandexDirectGoalsGa' => $dataProvider->query->sum('yandex_direct_goals_ga') ?? 0,
            'yandexDirectGoalsYm' => $dataProvider->query->sum('yandex_direct_goals_ym') ?? 0,
            'yandexDirectCostGoal' => $dataProvider->query->sum('yandex_direct_cost') / (($dataProvider->query->sum('yandex_direct_goals_ga') + $dataProvider->query->sum('yandex_direct_goals_ym')) / 2) ?? 0,
            'instagramClicks' => $dataProvider->query->sum('instagram_clicks') ?? 0,
            'instagramCost' => $dataProvider->query->sum('instagram_cost') ?? 0,
            'instagramGoalsGa' => $dataProvider->query->sum('instagram_goals_ga') ?? 0,
            'instagramGoalsYm' => $dataProvider->query->sum('instagram_goals_ym') ?? 0,
            'instagramCostGoal' => $dataProvider->query->sum('instagramCostGoal') ?? 0,
            'summaryCost' => $dataProvider->query->sum('summaryCost') ?? 0,
        ];
        
        return $this->render('index', [
            'dataProvider' => $dataProvider,
            // 'filterModel' => $filterModel,
            'yandexDirectLastUpdateTime' => $yandexDirectLastUpdateTime,
            'googleAdwordsLastUpdateTime' => $googleAdwordsLastUpdateTime,
            'instagramLastUpdateTime' => $instagramLastUpdateTime,
            'startDate' => Yii::$app->request->get('startDate'),
            'endDate' => Yii::$app->request->get('endDate'),
            'groupBy' => $this->groupBy,
            'totals' => $totals,
        ]);
    }
    
    public function actionUpdate()
    {
        $attributeId = Yii::$app->request->post('attributeId');
        $attributeName = Yii::$app->request->post('attributeName');
        $attributeValue = Yii::$app->request->post('attributeValue');
        
        $advertStatistic = AdvertStatistic::findOne($attributeId);
        $advertStatistic->{$attributeName} = $attributeValue;
        
        if ($advertStatistic->validate() && $advertStatistic->save()) {
            return [
                'status_code' => 200,
                'reason_phrase' => 'OK',
            ];
        }
        
        throw new BadRequestHttpException;
    }
}
