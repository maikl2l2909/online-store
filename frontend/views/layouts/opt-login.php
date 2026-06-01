<?php
use backend\assets\BackendAsset;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use frontend\assets\CookieAsset;
use common\assets\SkypeAsset;
use yii\bootstrap\Alert;


/* @var $this \yii\web\View */
/* @var $content string */

//$bundle = BackendAsset::register($this);
CookieAsset::register($this);
\backend\assets\FontAsset::register($this);

$this->params['body-class'] = array_key_exists('body-class', $this->params) ?
    $this->params['body-class']
    : null;
?>

<?php $this->beginPage() ?>
    <!DOCTYPE html>
    <html lang="<?php echo Yii::$app->language ?>">
    <head>
        <meta charset="<?php echo Yii::$app->charset ?>">
        <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
        <style>
            .btn {
                text-transform: uppercase;
                font-size: 13px;
                font-weight: 500;
                letter-spacing: 0.01em;
                padding: 10px 20px;
                min-width: 5.14em;
                border-radius: 2px;
                border: none;
                height: 36px;
                transition: box-shadow 0.2s ease;
                vertical-align: super;
                cursor: pointer;
                outline: none;
            }
            .btn.btn-primary,
            .btn.btn-primary:hover,
            .btn.btn-primary:focus {
                background: #2874f0;
                color: #fff;
                box-shadow: 0 2px 4px 0 rgba(0, 0, 0, .2);
                border: none;
            }
            .skype-button-wrapper {
                padding: 0;
            }
            .skype-button-wrapper img {
                margin: 10px 20px !important;
                vertical-align: unset !important;
            }
            label {
                font-size: 14px;
                font-weight: inherit;
                color: rgba(0, 0, 0, 0.54);
            }
        </style>
        <?php echo Html::csrfMetaTags() ?>
        <title><?php echo Html::encode($this->title) ?></title>
        <?php $this->head() ?>

    </head>

    <?php
    /* класс для показа/скрытия sidebar */
    $sidebar = filter_input(INPUT_COOKIE, 'sidebar');
    ?>

    <?php echo Html::beginTag('body', [
        'class' => implode(' ', [
            $sidebar,
            ArrayHelper::getValue($this->params, 'body-class'),
            Yii::$app->keyStorage->get('backend.theme-skin', 'skin-blue'),
            Yii::$app->keyStorage->get('backend.layout-fixed') ? 'fixed' : null,
            Yii::$app->keyStorage->get('backend.layout-boxed') ? 'layout-boxed' : null,
            Yii::$app->keyStorage->get('backend.layout-collapsed-sidebar') ? 'sidebar-collapse' : null,
        ])
    ])?>
    <?php $this->beginBody() ?>

    <?php if (Yii::$app->session->hasFlash('opt')) {
        echo Alert::widget([
            'body' => ArrayHelper::getValue(Yii::$app->session->getFlash('opt'), 'body'),
            'options' => [
                'class' => 'alert-error',
                'style' => 'text-align:center; padding:40px 10px; font-size:2em;'
            ],
        ]);
    } ?>

    <?php echo $content ?>
    <?php $this->endBody() ?>
    <?php echo Html::endTag('body') ?>
    </html>
<?php $this->endPage() ?>