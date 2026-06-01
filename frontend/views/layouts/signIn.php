<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 19.09.2017
 * Time: 14:47
 */
use yii\helpers\Html;
/* @var $this \yii\web\View */
/* @var $content string */

\frontend\assets\FrontendAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?php echo Yii::$app->language ?>">
<head>
    <meta charset="<?php echo Yii::$app->charset ?>"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo Html::encode($this->title) ?></title>
    <?php $this->head() ?>
    <?php echo Html::csrfMetaTags() ?>
</head>
<body>
<?php $this->beginBody() ?>
<?php echo $content ?>
<?php $this->endBody() ?>
</body>
<footer class="footer-sign-in" style="margin-top: 20px">
    <div class="container">
        <div class="row">
            <div style="text-align: center;">
                <span style="font-size: 11px"><?php echo date('Y') ?> &copy; Modnajamoda.by. <br>Служба поддержки: пн-пт, 9:00-18:00.<br>
                    <a href="http://modnajamoda.by/page/dostavka-i-oplata">Способы доставки и оплаты</a>
                    <a href="http://modnajamoda.by/page/contacts">Контакты</a>
                    <a href="http://modnajamoda.by/page/about">О нас</a>
                </span>
            </div>
        </div>
</footer>
</html>
<?php $this->endPage() ?>
