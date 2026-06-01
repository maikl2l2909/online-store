<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */
/* @var $token string */

$resetLink = Yii::$app->urlManager->createAbsoluteUrl(['/user/sign-in/reset-password', 'token' => $token]);
?>

<?php echo Yii::t('frontend', 'Hello') . ' ' . Html::encode($user->username), PHP_EOL; ?>

<?php echo Yii::t('frontend', 'Follow the link below to reset your password'), ':', PHP_EOL; ?>

<?php echo Html::a(Html::encode($resetLink), $resetLink) ?>
