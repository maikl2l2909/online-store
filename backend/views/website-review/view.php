<?php
$this->title = "Отзыв №{$model->id}";
$this->params['breadcrumbs'][] = ['label' => 'Отзывы сайта', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="website-review-view">
    <p>
        <?= \yii\helpers\Html::a('Новый', ['create'], ['class' => 'btn btn-success']) ?>
        <?= \yii\helpers\Html::a(Yii::t('backend', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= \yii\helpers\Html::a(Yii::t('backend', 'Delete'), ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('backend', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>
    
    <?= \yii\widgets\DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'name',
            'phone',
            'ip',
            'active:boolean',
            'created_at:datetime',
            'updated_at:datetime',
            'content:ntext',
        ],
    ]) ?>
</div>
