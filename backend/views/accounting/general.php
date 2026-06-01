<?php

use kartik\grid\GridView;

$this->title = 'Общий отчёт по таблице «Учёт»';

/** @var string */
$summaryRow = <<<HTML
<tr>
    <th></th>
    <th></th>
    <th class="text-right">{$priceProductTotal}</th>
    <th class="text-right">{$priceInvoiceBynTotal}</th>
    <th class="text-right"></th>
</tr>
HTML;
?>
<div class="accounting-general">
    <?php echo GridView::widget([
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
                'hAlign' => GridView::ALIGN_RIGHT,
            ],
            [
                'label' => 'Сумма цен товаров по накладной',
                'attribute' => 'priceInvoiceBynTotal',
                'format' => ['currency', 'BYN'],
                'pageSummary' => true,
                'hAlign' => GridView::ALIGN_RIGHT,
            ],
            [
                'label' => 'Самая ранняя дата прихода',
                'format' => 'date',
                'attribute' => 'created_at',
                'hAlign' => GridView::ALIGN_RIGHT,
            ],
        ],
    ]); ?>
</div>
