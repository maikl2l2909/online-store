<?php

namespace backend\controllers;

class SentOrdersController extends \yii\web\Controller
{
    /**
     * @var $startDate Carbon Дата начала периода
     * @var $endDate Carbon Дата окончания периода
     * @var $groupBy string Режим группировки отчёта (day, week, month)
     */
    public $startDate,
           $endDate,
           $groupBy;
    
    /** @var \backend\services\SentOrdersService */
    public $sentOrdersService;
    
    /**
     * Внедряем зависимости через конструктор
     * 
     * @param string $id
     * @param \yii\base\Module $module
     * @param array $config
     * 
     * @throws \backend\exceptions\BackwardsPeriodException
     * @throws \backend\exceptions\InvalidGroupException
     */
    public function __construct($id, $module, $config = [])
    {
        $startDate = \Yii::$app->request->get('startDate');
        $endDate = \Yii::$app->request->get('endDate');
        
        $this->startDate = new \Carbon\Carbon($startDate ?? '-29 days');
        $this->endDate = new \Carbon\Carbon($endDate ?? 'now');
        $this->groupBy = \Yii::$app->request->get('groupBy', 'day');
        
        if ($this->startDate > $this->endDate) {
            throw new \backend\exceptions\BackwardsPeriodException;
        }
        
        if (!preg_match('~(day|week|month)~', $this->groupBy)) {
            throw new \backend\exceptions\InvalidGroupException;
        }
        
        $this->sentOrdersService = new \backend\services\SentOrdersService($this->startDate, $this->endDate, $this->groupBy);
        
        parent::__construct($id, $module, $config);
    }
    
    /**
     * Страница статистики по отправленным заказам
     * 
     * @return string
     */
    public function actionIndex()
    {
        $data = $this->sentOrdersService->getData();
        
        $dataProvider = new \yii\data\ArrayDataProvider([
            'allModels' => $data,
            'pagination' => [
                'pageSize' => false,
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                ],
                'attributes' => [
                    'id',
                    'ordersCount',
                    'ordersCost',
                    'avgTimeDiff',
                ],
            ],
        ]);
        
        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'startDate' => \Yii::$app->request->get('startDate'),
            'endDate' => \Yii::$app->request->get('endDate'),
            'groupBy' => $this->groupBy,
        ]);
    }
}
