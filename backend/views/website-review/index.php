<?php
$this->title = 'Отзывы сайта';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="website-review-index">
    <p>
        <?= \yii\helpers\Html::a(Yii::t('backend', 'Create'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    
    <?= \yii\grid\GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\ActionColumn'],
            
            'id',
            'name',
            'active:boolean',
            'content:ntext',
            'created_at:date',
        ],
    ]); ?>
</div>
