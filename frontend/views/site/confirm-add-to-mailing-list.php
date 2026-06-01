<?php
use yii\helpers\Html;

/* @var $this yii\web\View */

$this->title = 'Подтверждение подписки';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-contact">
    <h1><?php echo Html::encode($this->title) ?></h1>

    <div class="row">
        <div class="col-lg-5">
            <p>Спасибо за подписку!
                Мы отправили подтверждающее письмо на адрес: <span style="color: #007fff;"><?= $email ?></span>.
                Нажмите на кнопку в письме, чтобы подтвердить подписку на рассылку.</p>
        </div>
    </div>

</div>