<?php
/**
 * @author Eugene Terentev <eugene@terentev.net>
 * @var $model common\models\TimelineEvent
 */
?>
<div class="timeline-item">
    <span class="time">
        <i class="fa fa-clock-o"></i>
        <?php echo Yii::$app->formatter->asRelativeTime($model->created_at) ?>
    </span>

    <h3 class="timeline-header">
        <?php echo 'У вас новый заказ' ?>
    </h3>

    <div class="timeline-body">
        <?php echo Yii::t('backend', '{client_name} сделал(а) заказ {created_at}', [
            'client_name' => $model->data['client_name'],
            'created_at' => Yii::$app->formatter->asDatetime($model->data['created_at'])
        ]) ?>
    </div>

    <div class="timeline-footer">
        <?php echo \yii\helpers\Html::a(
            'Просмотреть заказ',
            ['/order/view', 'id' => $model->data['order_id']],
            ['class' => 'mdc-button button-shaped']
        ) ?>
    </div>
</div>