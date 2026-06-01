<?php
$this->title = 'Новый отзыв';
$this->params['breadcrumbs'][] = ['label' => 'Отзывы сайта', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="website-review-create">
    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
</div>