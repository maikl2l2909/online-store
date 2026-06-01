<?php

use frontend\assets\FrontendAsset;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */

$this->title = 'Поздравляем';
$this->params['breadcrumbs'][] = $this->title;

$this->registerCssFile(appendTimestamp('/css/site-congratulations-subscribe.css'), [
    'depends' => FrontendAsset::class
]);
?>
<div class="site-contact">

    <div class="row">
        <div class="">
            <p>Поздравляем!
                Вы подтвердили подписку на рассылку.<br><br>
                <?= Html::a('Перейти на главную страницу', Url::base(true), ['style' => 'color: #007fff;']); ?>
            </p>
        </div>
    </div>

</div>