<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use opt\assets\OptAsset;
use yii\widgets\MaskedInput;

OptAsset::register($this);

?>

<header style="display: flex; justify-content: center; margin-top: 15px;">
    <div style="width: 90%; display: flex; flex-direction: column; align-items: center; justify-content:space-between; ">
        <div style="">Модная мода</div>
        <div>Отправляем одежду по всей России и Беларуси</div>
        <div>info@modnayamoda.by</div>
        <div>+7 495 369-28-85</div>
    </div>
</header>

<div class="container">
    <div style="display: flex; flex-direction: column; align-items: center;">
        <h1 style="text-align: center; font-weight: 300; font-size: 18px;">Белорусская женская одежда оптом от производителя с бесплатной доставкой в любой город РФ</h1>
        <h2 style="font-size: 16px; font-weight: 400; text-align: center">Платья, юбки, блузки, костюмы и др. Без привязки к размерным рядам.<br> Опт от 7 единиц. Больше 20 000 моделей в ассортименте. Размеры от 38 до 74.</h2>
    </div>

    <br>

    <div style="display: flex; justify-content: center;">
        <div><?= \lesha724\youtubewidget\Youtube::widget([
                'video'=> 'https://youtu.be/5Fq1ZUiP_Oc',
                'iframeOptions'=>[ /*for container iframe*/
                    'class'=>'youtube-video'
                ],
                'divOptions'=>[ /*for container div*/
                    'class'=>'youtube-video-div'
                ],
                'height' => 197,
                'width' => 350,
                'playerVars'=>[
                    /*https://developers.google.com/youtube/player_parameters?playerVersion=HTML5&hl=ru#playerapiid*/
                    /*	Значения: 0, 1 или 2. Значение по умолчанию: 1. Этот параметр определяет, будут ли отображаться элементы управления проигрывателем. При встраивании IFrame с загрузкой проигрывателя Flash он также определяет, когда элементы управления отображаются в проигрывателе и когда загружается проигрыватель:*/
                    'controls' => 1,
                    /*Значения: 0 или 1. Значение по умолчанию: 0. Определяет, начинается ли воспроизведение исходного видео сразу после загрузки проигрывателя.*/
                    'autoplay' => 0,
                    /*Значения: 0 или 1. Значение по умолчанию: 1. При значении 0 проигрыватель перед началом воспроизведения не выводит информацию о видео, такую как название и автор видео.*/
                    'showinfo' => 0,
                    /*Значение: положительное целое число. Если этот параметр определен, то проигрыватель начинает воспроизведение видео с указанной секунды. Обратите внимание, что, как и для функции seekTo, проигрыватель начинает воспроизведение с ключевого кадра, ближайшего к указанному значению. Это означает, что в некоторых случаях воспроизведение начнется в момент, предшествующий заданному времени (обычно не более чем на 2 секунды).*/
                    'start'   => 0,
                    /*Значение: положительное целое число. Этот параметр определяет время, измеряемое в секундах от начала видео, когда проигрыватель должен остановить воспроизведение видео. Обратите внимание на то, что время измеряется с начала видео, а не со значения параметра start или startSeconds, который используется в YouTube Player API для загрузки видео или его добавления в очередь воспроизведения.*/
                    'end' => 0,
                    /*Значения: 0 или 1. Значение по умолчанию: 0. Если значение равно 1, то одиночный проигрыватель будет воспроизводить видео по кругу, в бесконечном цикле. Проигрыватель плейлистов (или пользовательский проигрыватель) воспроизводит по кругу содержимое плейлиста.*/
                    'loop ' => 0,
                    /*тот параметр позволяет использовать проигрыватель YouTube, в котором не отображается логотип YouTube. Установите значение 1, чтобы логотип YouTube не отображался на панели управления. Небольшая текстовая метка YouTube будет отображаться в правом верхнем углу при наведении курсора на проигрыватель во время паузы*/
                    'modestbranding'=>  1,
                    /*Значения: 0 или 1. Значение по умолчанию 1 отображает кнопку полноэкранного режима. Значение 0 скрывает кнопку полноэкранного режима.*/
                    'fs'=>1,
                    /*Значения: 0 или 1. Значение по умолчанию: 1. Этот параметр определяет, будут ли воспроизводиться похожие видео после завершения показа исходного видео.*/
                    'rel'=>0,
                    'disablekb'=>0
                ],
            ]); ?></div>
    </div>

    <div style="display: flex; flex-direction: column; align-items: center;">
        <h3>Заполните форму и получите доступ к оптовому Прайсу и Каталогу</h3>

        <?php $form = ActiveForm::begin(['id' => 'form-signup', 'action' => ['/user/sign-in/wholesale-signup'], 'options' => ['style' => 'display:flex; flex-direction:column; align-items:center;']]); ?>
        <div style="display: flex; flex-direction: column; width: 100%;">
            <?= $form->field($model, 'username',['options' => ['class' => 'col-md-6 col-sm-12']])->textInput(['placeholder' => 'Иван Иванов'])->label('Введите Ваше имя') ?>
            <?= $form->field($model, 'email', ['options' => ['class' => 'col-md-6 col-sm-12']])->textInput(['placeholder' => 'mail@mail.ru'])->label('Введите Ваш E-mail') ?>
            <?= $form->field($model, 'userPhone',['options' => ['class' => 'col-md-6 col-sm-12']])->textInput(['placeholder' => '+7 ( _ _ _ ) _ _ _ - _ _ - _ _'])->label('Введите Ваш телефон') ?>
        </div>
        <div class="form-group" style="margin-top: 20px;">
            <?= Html::submitButton('Получить доступ к оптовому Прайсу и Каталогу', ['class' => 'btn btn-success']) ?>
        </div>
        <div style="font-size: 10px; color: rgba(0,0,0,0.54); display: flex;align-items: center; width: 88%"><input type="checkbox" checked style="margin-right: 5px;" onclick="return false;">&nbsp; Нажимая на кнопку, я даю согласие на обработку персональных данных и соглашаюсь c публичным договором и политикой конфиденциальности</div>

        <?php ActiveForm::end(); ?>
    </div>
</div>

<br>

<footer class="footer" style="display: flex; flex-direction: column; padding: 10px 15px;">
    <div >УНП: 291499058</div>
    <div>Адрес: 224020, Республика Беларусь, город Брест, Янки Купалы улица, дом 100/1, офис 9</div>
</footer>
