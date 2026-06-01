<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model common\models\BannerBrand */

$this->title = Yii::t('backend', 'Create Banner Brand');
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Banner Brands'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="banner-brand-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
