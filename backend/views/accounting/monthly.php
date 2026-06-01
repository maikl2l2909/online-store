<?php

$this->title = 'Отчёт по таблице «Учёт» по месяцам';

/** @var array */
$months = [];

/** @var array */
$years = [];

foreach (range(1, 12) as $key) {
    $months[$key] = \Yii::t('common', date('F', mktime(0, 0, 0, $key)));
}

foreach ([2017, 2018] as $key) {
    $years[$key] = $key;
}

if ($dataProvider) {
    $_priceProductTotal = \Yii::$app->formatter->asCurrency($priceProductTotal, 'USD');
    $_priceInvoiceBynTotal = \Yii::$app->formatter->asCurrency($priceInvoiceBynTotal, 'BYN');
    
    /** @var string */
    $summaryRow = <<<HTML
<tr>
    <th></th>
    <th></th>
    <th class="text-right">{$_priceProductTotal}</th>
    <th class="text-right">{$_priceInvoiceBynTotal}</th>
</tr>
HTML;
}
?>
<div class="accounting-monthly">
    <!-- /Search -->
    <div class="accounting-search">
        <div class="container-fluid" style="margin: 0 -15px;">
            <?php $form = \yii\bootstrap\ActiveForm::begin(['action' => ['monthly'], 'method' => 'get']); ?>
            <div class="row">
                <div class="col-xs-6 col-sm-4 col-md-2">
                    <?php echo $form->field($searchModel, 'month')->label('Месяц')->dropDownList($months, ['prompt' => '']); ?>
                </div>
                <div class="col-xs-6 col-sm-4 col-md-2">
                    <?php echo $form->field($searchModel, 'year')->label('Год')->dropDownList($years, ['prompt' => '']); ?>
                </div>
                <div class="col-xs-6 col-sm-4 col-md-2">
                    <label class="control-label">&nbsp;</label><br>
                    <?php echo \yii\helpers\Html::submitButton('Показать', ['class' => 'btn btn-primary']); ?>
                </div>
            </div>
            <?php \yii\bootstrap\ActiveForm::end(); ?>
        </div>
        <?php
//            $form = \yii\bootstrap\ActiveForm::begin(['action' => ['monthly'], 'method' => 'get']);
//                echo $form->field($searchModel, 'month')->label('Месяц')->dropDownList($months, ['prompt' => '']);
//                echo $form->field($searchModel, 'year')->label('Год')->dropDownList($years, ['prompt' => '']);
//                echo \yii\helpers\Html::submitButton('Показать', ['class' => 'btn btn-primary']);
//            \yii\bootstrap\ActiveForm::end();
        ?>
    </div>
    <!-- ./Search -->
    
    <?php if ($dataProvider) { ?>
    <p>
        <h1><?= $months[$searchModel->month] ?>, <?= $searchModel->year?></h1>
    </p>
    <?php } ?>
    
    <!-- /GridView -->
    <p class="accounting-table">
        <?php if ($dataProvider) {
            echo \kartik\grid\GridView::widget([
                'dataProvider' => $dataProvider,
                'summary' => false,
                'showPageSummary' => true,
                'afterHeader' => $summaryRow,
                'columns' => [
                    [
                        'label' => 'Поставщик',
                        'attribute' => 'vendorName',
                    ],
                    [
                        'label' => 'Бренд',
                        'attribute' => 'brandName',
                    ],
                    [
                        'label' => 'Сумма базовых цен товаров',
                        'attribute' => 'priceProductTotal',
                        'format' => ['currency', 'USD'],
                        'pageSummary' => true,
                        'hAlign' => \kartik\grid\GridView::ALIGN_RIGHT,
                    ],
                    [
                        'label' => 'Сумма цен товаров по накладной',
                        'attribute' => 'priceInvoiceBynTotal',
                        'format' => ['currency', 'BYN'],
                        'pageSummary' => true,
                        'hAlign' => \kartik\grid\GridView::ALIGN_RIGHT,
                    ],
                ],
            ]);
        } ?>
    </p>
    <!-- ./GridView -->
</div>
