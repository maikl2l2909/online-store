<?php

namespace backend\controllers;

use yii\helpers\ArrayHelper;

class VendorsReportController extends \yii\web\Controller
{
    public function actionIndex()
    {
        $searchModel = new \backend\models\search\VendorsReportSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        $totals = [
            'sumOrderedProductsCount' => array_sum(ArrayHelper::map($dataProvider->getModels(), 'vendorId', 'orderedProductsCount')),
            'sumNotAvailableProductsCount' => array_sum(ArrayHelper::map($dataProvider->getModels(), 'vendorId', 'notAvailableProductsCount')),
            'sumSentOrderProductsCount' => array_sum(ArrayHelper::map($dataProvider->getModels(), 'vendorId', 'sentOrderProductsCount')),
            'sumCostOrderedProducts' => array_sum(ArrayHelper::map($dataProvider->getModels(), 'vendorId', 'costOrderedProducts')),
            'sumPurchasePrice' => array_sum(ArrayHelper::map($dataProvider->getModels(), 'vendorId', 'purchasePrice')),
            'sumMargin' => array_sum(ArrayHelper::map($dataProvider->getModels(), 'vendorId', 'margin')),
            'sumAdvertisingCosts' => array_sum(ArrayHelper::map($dataProvider->getModels(), 'vendorId', 'advertisingCosts')),
        ];

        $totals['aroundNotAvailableSupplierCoefficient'] = $totals['sumOrderedProductsCount'] ? $totals['sumNotAvailableProductsCount'] / $totals['sumOrderedProductsCount'] : 0;
        $totals['sumMarginality'] = $totals['sumCostOrderedProducts'] ? $totals['sumMargin'] / $totals['sumCostOrderedProducts'] : 0;
        $totals['sumMarginWithoutAdvertingCost'] = $totals['sumMargin'] - $totals['sumAdvertisingCosts'];

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'totals' => $totals,
        ]);
    }
}
