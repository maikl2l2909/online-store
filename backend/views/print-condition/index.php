<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\PrintConditionSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

?>
<div class="print-condition-index">

    <?php \yii\widgets\Pjax::begin([]); ?>

    <?php $this->registerJs("
        $('select[name=\"print_status\"]').change(function () {
            var xhr = $.ajax({
                url: '/print-condition/update-print-status',
                type: 'post',
                dataType: 'json',
                data: {
                    id: $(this).data('id'),
                    printStatus : $(this).val(),
                },
                success: function (data) {
                    if (data[0] != 200) {
                        return alert(data[1]);
                    }
                    console.log('suc');
                },
                error: function () {
                    alert('При обновлении статуса печати произошла обищка.');
                }
            });
        });
    "); ?>

    <?php echo GridView::widget([
        'id' => 'print-conditions',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            'shipment_id',
            'order_id',
            [
                'attribute' => 'print_status',
                'format' => 'raw',
                'value' => function ($model) {
                    return Html::dropDownList('print_status', $model->print_status,[0 => 'не распечатано', 1 => 'распечатано'], [
                        'data-id' => $model->id,
                        'class' => 'form-control',
                    ]);
                }
            ],
        ],
    ]); ?>


    <?php \yii\widgets\Pjax::end(); ?>

</div>
