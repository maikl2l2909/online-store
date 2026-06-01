<div class="timeline-item">
    <span class="time">
        <i class="fa fa-clock-o"></i>
        <?php echo Yii::$app->formatter->asRelativeTime($model->created_at) ?>
    </span>

    <h3 class="timeline-header">
        <?= 'Добавлен новый отзыв' ?>
    </h3>

    <div class="timeline-body">
        <?= Yii::$app->formatter->asDatetime($model->data['created_at']) ?>
    </div>

    <div class="timeline-footer">
        <?php echo \yii\helpers\Html::a(
            'Просмотреть отзыв',
            ['/review/update', 'id' => $model->data['review_id']],
            ['class' => 'btn btn-warning btn-sm']
        ) ?>
    </div>
</div>