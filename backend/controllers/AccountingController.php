<?php

namespace backend\controllers;

use Yii;
use common\models\Accounting;
use backend\models\search\AccountingSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\filters\ContentNegotiator;
use yii\filters\VerbFilter;
use yii\web\BadRequestHttpException;

class AccountingController extends Controller
{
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
                    'update' => ['post'],
                ],
            ],
        ];
    }
    
    public function actionGeneral()
    {
        $query = Accounting::find()
            ->joinWith([
                'product' => function (\yii\db\ActiveQuery $query) {
                    $query->select(['id', 'brand_id', 'vendor_id']);
                },
                'product.brand' => function (\yii\db\ActiveQuery $query) {
                    $query->select(['id', 'name']);
                },
                'product.vendor' => function (\yii\db\ActiveQuery $query) {
                    $query->select(['id', 'name']);
                },
            ])
            ->select([
                '{{%accounting}}.id',
                '{{%accounting}}.product_id',
                'vendorName' => new \yii\db\Expression('{{%vendor}}.name'),
                'brandName' => new \yii\db\Expression('{{%brand}}.name'),
                'priceProductTotal' => new \yii\db\Expression('SUM({{%accounting}}.price_product)'),
                'priceInvoiceBynTotal' => new \yii\db\Expression('SUM({{%accounting}}.price_invoice_byn)'),
                '{{%accounting}}.created_at',
            ])
            ->where(['not', ['{{%brand}}.id' => 89]]) // исключаем распродажу
            ->andWhere([
                'payment_method' => \common\enums\PaymentMethod::CASHLESS_PAYMENT, // Тип расчёта: безнал
                'status_record' => \common\enums\RecordStatus::NOT_PAID, // Оплата: не оплачен
            ])
            ->andWhere(['not', ['{{%product}}.vendor_id' => null]])     
            ->groupBy('{{%vendor}}.id')
        ;
        
        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => false,
            ],
            'sort' => [
                'attributes' => [
                    'vendorName',
                    'brandName',
                    'priceProductTotal',
                    'priceInvoiceBynTotal',
                    'created_at',
                ],
            ],
        ]);
        
        $priceProductTotal = $dataProvider->query->sum('priceProductTotal');
        $priceInvoiceBynTotal = $dataProvider->query->sum('priceInvoiceBynTotal');
        
        return $this->render('general', [
            'dataProvider' => $dataProvider,
            'priceProductTotal' => Yii::$app->formatter->asCurrency($priceProductTotal, 'USD'),
            'priceInvoiceBynTotal' => Yii::$app->formatter->asCurrency($priceInvoiceBynTotal, 'BYN'),
        ]);
    }
    
    public function actionMonthly()
    {
        $searchModel = new \backend\models\search\AccountingReportSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        
        if ($dataProvider) {
            $priceProductTotal = $dataProvider->query->sum('priceProductTotal') ?? 0;
            $priceInvoiceBynTotal = $dataProvider->query->sum('priceInvoiceBynTotal') ?? 0;
        }
        
        return $this->render('monthly', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel,
            'priceProductTotal' => $priceProductTotal ?? null,
            'priceInvoiceBynTotal' => $priceInvoiceBynTotal ?? null,
        ]);
    }
    
    public function actionIndex()
    {
        $searchModel = new AccountingSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'totalCount' => $dataProvider->getTotalCount(),
            'totalPriceProduct' => $dataProvider->query->sum('price_product') ?? 0,
            'totalPriceInvoiceByn' => $dataProvider->query->sum('price_invoice_byn') ?? 0,
            'avgTurnoverDays_1' => ceil($dataProvider->query->average('turnoverDays_1') ?? 0),
            'avgTurnoverDays_2' => ceil($dataProvider->query->average('turnoverDays_2') ?? 0),
        ]);
    }
    
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }
    
    public function actionUpdate()
    {
        $accountingId = Yii::$app->request->post('accountingId');
        $attributeName = Yii::$app->request->post('attributeName');
        $attributeValue = Yii::$app->request->post('attributeValue');

        /* переобразуем данные из виджета DatePicker для сохранения */
        if ($attributeName == 'payedAtDatePickerField') {
            $attributeValue = strtotime($attributeValue) ?: null;
            $attributeName = 'payed_at';
        }

        $accounting = Accounting::findOne($accountingId);
        $accounting->{$attributeName} = $attributeValue;
        
        if ($accounting->validate() && $accounting->save()) {
            return [200, 'OK'];
        }
        
        throw new BadRequestHttpException;
    }
    
    protected function findModel($id)
    {
        $model = Accounting::findOne($id);
        
        if (null === $model) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
        
        return $model;
    }
}
