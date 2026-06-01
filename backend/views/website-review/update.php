<?php
$this->title = "Отзыв №{$model->id}";
$this->params['breadcrumbs'][] = ['label' => 'Отзывы сайта', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => "Отзыв №{$model->id}", 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = \Yii::t('backend', 'Update');
?>
<div class="website-review-update">
    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
</div>
