<div class="StatisticReportSearch">
    <?php $form = \yii\widgets\ActiveForm::begin([
        'action' => $formAction,
        'method' => 'get',
    ]); ?>
    
    <div class="container-fluid" style="margin: 0 -15px;">
        <div class="row">
            <div class="col-md-4">
                <?= $form
                    ->field($searchForm, 'groupBy')
                    ->label('Режим группировки <i data-toggle="tooltip" data-placement="top" title="По дате создания заказа" class="fa fa-question-circle"></i>')
                    ->dropDownList([
                        'day' => 'По дням',
                        'week' => 'По неделям',
                        'month' => 'По месяцам',
                    ])
                ; ?>
            </div>
            <div class="col-md-4">
                <?= $form
                    ->field($searchForm, 'startDate')
                    ->label('Начало периода')
                    ->widget(\kartik\date\DatePicker::class, [
                        'type' => \kartik\date\DatePicker::TYPE_INPUT,
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'yyyy-mm-dd',
                            'todayHighlight' => true,
                        ],
                    ])
                ; ?>
            </div>
            <div class="col-md-4">
                <?= $form
                    ->field($searchForm, 'endDate')
                    ->label('Конец периода')
                    ->widget(\kartik\date\DatePicker::class, [
                        'type' => \kartik\date\DatePicker::TYPE_INPUT,
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'yyyy-mm-dd',
                            'todayHighlight' => true,
                        ],
                    ])
                ; ?>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <?= \yii\helpers\Html::submitButton('Показать', ['class' => 'btn btn-primary']) ?>
                </div>
            </div>
        </div>
    </div>
    
    <?php \yii\widgets\ActiveForm::end(); ?>
</div>
