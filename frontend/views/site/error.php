<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $name string */
/* @var $message string */
/* @var $exception Exception */

$this->title = $name;
?>
<div class="site-error">

    <div class="alert alert-danger">
        <?php echo nl2br(Html::encode($message)) ?>
    </div>

    <p>
        Если вы хотите продолжить покупку товаров, нажмите <?= Html::a('сюда', \yii\helpers\Url::home(), ['style' => 'color: blue;']) ?>
    </p>
    <p>
        Если у вас возник вопрос, вы его можете задать <?= Html::a('здесь', \yii\helpers\Url::to(['site/contact']), ['style' => 'color: blue']) ?>
    </p>

</div>
