<?php

namespace backend\controllers;

use backend\models\search\OrderReportConversionToSentSearch;
use backend\models\search\OrderSearch;
use common\models\Category;
use backend\models\search\ShipmentSearch;
use common\models\Order;
use common\models\Product;
use common\models\Shipment;
use function JmesPath\search;
use Yii;
use backend\models\search\TimelineEventSearch;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use common\models\User;
use Carbon\Carbon;
use backend\services\YandexMetrikaService;
use backend\services\OrderStatisticService;
use backend\exceptions\BackwardsPeriodException;
use backend\exceptions\InvalidGroupException;
use DateTime;

/**
 * Application timeline controller
 */
class TimelineEventController extends Controller
{
    public $layout = 'common';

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
     * Lists all TimelineEvent models.
     * @return mixed
     */
    public function actionIndex()
    {
        if (Yii::$app->user->can(User::ROLE_ACCOUNTANT)) {
            return $this->redirect(['accounting/index']);
        }
        
        if (Yii::$app->user->can(User::ROLE_SEO)) {
            return $this->redirect(['seotools/manage']);
        }
        
        if (Yii::$app->user->can(User::ROLE_PACKER)) {
            return $this->redirect(['order/index']);
        }
        
        $searchModel = new TimelineEventSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->sort = [
            'defaultOrder'=>['created_at'=>SORT_DESC]
        ];
        $leads = Order::find()
            ->where(['between', 'created_at', strtotime(date('01-m-Y')), strtotime('today')])
            ->count();

        /* данные для виджета Лиды */
        $ordersMonth = Order::find()->where(['>', 'created_at',  mktime(0, 0, 0, date('m'), 1)])->count();
        $ordersToday = Order::find()->where(['>', 'created_at',  mktime(0, 0, 0, date('m'), date('d'))])->count();
        $ordersPerDay = Order::find()
            ->where(['>', 'created_at',  mktime(0, 0, 0, date('m'), 1)])
            ->select(['COUNT(`id`) as ordersDay', 'FROM_UNIXTIME(`created_at`, \'%d-%m-%Y\') as day'])
            ->groupBy('day')
            ->all();
        $ordersAverage = round(Order::find()->where(['>', 'created_at',  mktime(0, 0, 0, date('m'), 1)])->andWhere(['<=', 'created_at', (new \DateTime)->modify('today')->getTimestamp()])->count() / ((int)date('d') - 1), 1); // среднее в день
        /* конец данных для виджета Лиды */

        /* ВИДЖЕТ ОТПРАВЛЕННЫЕ ТОВАРЫ */
        $sentOrdersToday = Shipment::find()
            ->where(['>', 'shipment.created_at',  mktime(0, 0, 0, date('m'), date('d'))])
            ->joinWith('orders')->count('order.id');
        $sentOrdersWeek = Shipment::find()
            ->where(['>', 'shipment.created_at',
                mktime(0, 0, 0,
                    date('m', strtotime('-7 days')),
                    date('d', strtotime('-7 days')),
                    date('y', strtotime('-7 days'))
                )
            ])
            ->andWhere(['<', 'shipment.created_at',
                mktime(23, 59, 59,
                    date('m', strtotime('-1 days')),
                    date('d', strtotime('-1 days')),
                    date('y', strtotime('-1 days'))
                )
            ])
            ->joinWith('orders')->count('order.id');
        $sentOrders30Days = Shipment::find()
            ->where(['>', 'shipment.created_at',
                mktime(0, 0, 0,
                    date('m', strtotime('-30 days')),
                    date('d', strtotime('-30 days')),
                    date('y', strtotime('-30 days'))
                )
            ])
            ->andWhere(['<', 'shipment.created_at',
                mktime(23, 59, 59,
                    date('m', strtotime('-1 days')),
                    date('d', strtotime('-1 days')),
                    date('y', strtotime('-1 days'))
                )
            ])
            ->joinWith('orders')->count('order.id');

        /* данные для виджета Конверсии */

        // за месяц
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

        $cacheKeyName = $this->getCacheKeyName();
        $cacheDuration = 3600;

        /** @var array */
        $dataMap = Yii::$app->cache->getOrSet(array_merge($cacheKeyName, ['timelineDataMap']), function () {
            $yandexMetrikaReport = $this->yandexMetrikaService->getReportForPeriod($this->startDate, $this->endDate, $this->groupBy);
            $orderStatisticReport = $this->orderStatisticService->getReport();
            $this->orderStatisticService->bindReports($yandexMetrikaReport, $orderStatisticReport);
            return $this->orderStatisticService->getDataMap();
        }, $cacheDuration);

        $conversionMonth = Yii::$app->formatter->asPercent(array_sum(ArrayHelper::map($dataMap, 'from','orders_count')) /  array_sum(ArrayHelper::map($dataMap, 'from','visits')), 2);

        $startDate = (new \DateTime)->modify('-30 day')->format('Y-m-d');

        $sentOrdersMonth = Shipment::find()
        ->select('*')
        ->from('(SELECT adddate("' . $startDate . '", @rownum := @rownum + 1) day FROM `shipment` JOIN (SELECT @rownum := -1) r LIMIT 30) AS month')
        ->leftJoin(
        '(SELECT shipment.created_at, FROM_UNIXTIME(shipment.created_at, "%Y-%m-%d") AS date, COUNT(order.id) AS count_order
             FROM shipment
             JOIN `order` ON `order`.`shipment_id` = shipment.id
             GROUP BY date
         ) as ship','month.day = ship.date')
         ->asArray()
         ->all();

        // за сегодня
        $orders = ArrayHelper::map($dataMap, 'from','orders_count');
        $visits = ArrayHelper::map($dataMap, 'from','visits');
        $conversionToday = Yii::$app->formatter->asPercent(array_pop($orders) / array_pop($visits), 2);


        // за неделю
        $orders = array_sum(array_slice(array_reverse(ArrayHelper::map($dataMap, 'from','orders_count')), 0, 7));
        $visits = array_sum(array_slice(array_reverse(ArrayHelper::map($dataMap, 'from','visits')), 0, 7));
        $conversionWeek = Yii::$app->formatter->asPercent($orders / $visits, 2);

        /* конец данных для виджета Конверсии */

        /* данные для виджета Главные показатели */

        // статистика за 30 прошедших дней
        $startDate = (new \DateTime())->modify('-30 days')->format('Y-m-d');
        $endDate =  (new \DateTime('yesterday'))->format('Y-m-d');

        $searchModelOrderReportConversionToSent = new OrderReportConversionToSentSearch();
        $dataProviderOrderReportConversionToSent = $searchModelOrderReportConversionToSent->search(null, $startDate, $endDate);

        $totals = [
            'madeOrders' => $dataProviderOrderReportConversionToSent->query->sum('madeOrders') ?? 0,
            'notSentOrders' => $dataProviderOrderReportConversionToSent->query->sum('notSentOrders') ?? 0,
            'archiveOrders' => $dataProviderOrderReportConversionToSent->query->sum('archiveOrders') ?? 0,
            'sentOrders' => $dataProviderOrderReportConversionToSent->query->sum('sentOrders') ?? 0,
        ];

        $totals['CV1'] = ($totals['sentOrders'] + $totals['archiveOrders']) ? $totals['sentOrders'] / ($totals['sentOrders'] + $totals['archiveOrders']) : 0;

        // статистика за 30 дней на день, который был 30 дней назад
        $startDate = (new \DateTime('-60 days'))->format('Y-m-d');
        $endDate =  (new \DateTime('-31 days'))->format('Y-m-d');

        $dataProviderOrderReportConversionToSent = $searchModelOrderReportConversionToSent->search(null, $startDate, $endDate);
        $totalsMonthAgo = [
            'madeOrders' => $dataProviderOrderReportConversionToSent->query->sum('madeOrders') ?? 0,
            'notSentOrders' => $dataProviderOrderReportConversionToSent->query->sum('notSentOrders') ?? 0,
            'archiveOrders' => $dataProviderOrderReportConversionToSent->query->sum('archiveOrders') ?? 0,
            'sentOrders' => $dataProviderOrderReportConversionToSent->query->sum('sentOrders') ?? 0,
        ];

        $totalsMonthAgo['CV1'] = ($totalsMonthAgo['sentOrders'] + $totalsMonthAgo['archiveOrders']) ? $totalsMonthAgo['sentOrders'] / ($totalsMonthAgo['sentOrders'] + $totalsMonthAgo['archiveOrders']) : 0;

        $totalsDifference30days = [
            'madeOrders' => $totals['madeOrders'] - $totalsMonthAgo['madeOrders'],
            'notSentOrders' => $totals['notSentOrders'] - $totalsMonthAgo['notSentOrders'],
            'archiveOrders' => $totals['archiveOrders'] - $totalsMonthAgo['archiveOrders'],
            'CV1' => $totals['CV1'] - $totalsMonthAgo['CV1'],
            'sentOrders' => $totals['sentOrders'] - $totalsMonthAgo['sentOrders'],
        ];

        /**************************************************************************************************************************************/

        // статистика за 7 прошедших дней
        $startDate = (new \DateTime())->modify('-7 days')->format('Y-m-d');
        $endDate =  (new \DateTime('yesterday'))->format('Y-m-d');

        $dataProviderOrderReportConversionToSent = $searchModelOrderReportConversionToSent->search(null, $startDate, $endDate);

        $totals7days = [
            'madeOrders' => $dataProviderOrderReportConversionToSent->query->sum('madeOrders') ?? 0,
            'notSentOrders' => $dataProviderOrderReportConversionToSent->query->sum('notSentOrders') ?? 0,
            'archiveOrders' => $dataProviderOrderReportConversionToSent->query->sum('archiveOrders') ?? 0,
            'sentOrders' => $dataProviderOrderReportConversionToSent->query->sum('sentOrders') ?? 0,
        ];

        $totals7days['CV1'] = ($totals7days['sentOrders'] + $totals7days['archiveOrders']) ? $totals7days['sentOrders'] / ($totals7days['sentOrders'] + $totals7days['archiveOrders']) : 0;

        // статистика за 7 дней на день, который был 7 дней назад
        $startDate = (new \DateTime('-14 days'))->format('Y-m-d');
        $endDate =  (new \DateTime('-8 days'))->format('Y-m-d');

        $dataProviderOrderReportConversionToSent = $searchModelOrderReportConversionToSent->search(null, $startDate, $endDate);
        $totals7daysAgo = [
            'madeOrders' => $dataProviderOrderReportConversionToSent->query->sum('madeOrders') ?? 0,
            'notSentOrders' => $dataProviderOrderReportConversionToSent->query->sum('notSentOrders') ?? 0,
            'archiveOrders' => $dataProviderOrderReportConversionToSent->query->sum('archiveOrders') ?? 0,
            'sentOrders' => $dataProviderOrderReportConversionToSent->query->sum('sentOrders') ?? 0,
        ];

        $totals7daysAgo['CV1'] = ($totals7daysAgo['sentOrders'] + $totals7daysAgo['archiveOrders']) ? $totals7daysAgo['sentOrders'] / ($totals7daysAgo['sentOrders'] + $totals7daysAgo['archiveOrders']) : 0;

        $totalsDifference7days = [
            'madeOrders' => $totals7days['madeOrders'] - $totals7daysAgo['madeOrders'],
            'notSentOrders' => $totals7days['notSentOrders'] - $totals7daysAgo['notSentOrders'],
            'archiveOrders' => $totals7days['archiveOrders'] - $totals7daysAgo['archiveOrders'],
            'CV1' => $totals7days['CV1'] - $totals7daysAgo['CV1'],
            'sentOrders' => $totals7days['sentOrders'] - $totals7daysAgo['sentOrders'],
        ];

        /* конец данных для виджета Главные показатели */

        $newProducts = Product::find()
            ->joinWith(['productPhotos', 'productSizes'])
            ->where(['OR', ['category_id' => Category::WITHOUT_CATEGORY], ['product_photo.id' => null]])
            ->andWhere(['not', ['product_size.id' => null]])
            ->activeOrInactive()
            ->groupBy('product.id')
            ->count();

        /* Данные для виджета "Средний заказ в чеке" */
        $dataMapMonth = new OrderStatisticService(new Carbon('-30 days'), new Carbon('-1 days'), $this->groupBy);
        $dataMapWeek = new OrderStatisticService(new Carbon('-7 days'), new Carbon('-1 days'), $this->groupBy);
        $dataMapDay = new OrderStatisticService(new Carbon('now'), new Carbon('now'), $this->groupBy);

        $dataMapMonth = $dataMapMonth->getReport();
        $dataMapWeek = $dataMapWeek->getReport();
        $dataMapDay = $dataMapDay->getReport();

        $sumOrdersCountMonth = array_sum(array_column($dataMapMonth, 'orders_count'));
        $sumOrdersCountWeek = array_sum(array_column($dataMapWeek, 'orders_count'));
        $sumOrdersCountDay = array_sum(array_column($dataMapDay, 'orders_count'));

        $averageOrder['month'] = array_sum(array_column($dataMapMonth, 'price_created_orders')) / ($sumOrdersCountMonth ? $sumOrdersCountMonth : 1); // средний чек за месяц
        $averageOrder['week'] = array_sum(array_column($dataMapWeek, 'price_created_orders')) / ($sumOrdersCountWeek ? $sumOrdersCountWeek : 1); // средний чек в неделю
        $averageOrder['day'] = array_sum(array_column($dataMapDay, 'price_created_orders')) / ($sumOrdersCountDay ? $sumOrdersCountDay : 1); // средний чек в день

        $averageMargin['month'] = array_sum(array_column($dataMapMonth, 'price_created_orders_difference')) / ($sumOrdersCountMonth ? $sumOrdersCountMonth : 1); // средняя маржа в месяц
        $averageMargin['week'] = array_sum(array_column($dataMapWeek, 'price_created_orders_difference')) / ($sumOrdersCountWeek ? $sumOrdersCountWeek : 1); // средняя маржа в неделю
        $averageMargin['day'] = array_sum(array_column($dataMapDay, 'price_created_orders_difference')) / ($sumOrdersCountDay ? $sumOrdersCountDay : 1); // средняя маржа в день

        // массив средних значений в чеке по дням
        $averageOrder['everyday'] = array_map( function ($dataMap) {
           return round($dataMap['price_created_orders'] / ($dataMap['orders_count'] ? $dataMap['orders_count'] : 1), 2);
       }, $dataMapMonth);

        $averageMargin['everyday'] = array_map( function ($dataMap) {
            return round($dataMap['price_created_orders_difference'] / ($dataMap['orders_count'] ? $dataMap['orders_count'] : 1), 2);
        }, $dataMapMonth);
        /* end Данные для виджета "Средний заказ в чеке" */

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'leads' => $leads,
            'ordersToday' => $ordersToday,
            'ordersAverage' => $ordersAverage,
            'ordersMonth' => $ordersMonth,
            'sentOrdersToday' => $sentOrdersToday,
            'sentOrdersWeek' => $sentOrdersWeek,
            'sentOrders30Days' => $sentOrders30Days,
            'ordersPerDay' => $ordersPerDay,
            'conversionMonth' => $conversionMonth,
            'conversionToday' => $conversionToday,
            'conversionWeek' => $conversionWeek,
            'totals' => $totals,
            'totals7days' => $totals7days,
            'totalsDifference30days' => $totalsDifference30days,
            'totalsDifference7days' => $totalsDifference7days,
            'newProducts' => $newProducts,
            'date' => null,
            'dataMap' => $dataMap,
            'sentOrdersMonth' => $sentOrdersMonth,
            'averageOrder' => $averageOrder,
            'averageMargin' => $averageMargin,
            'dataMapMonth' => $dataMapMonth,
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
