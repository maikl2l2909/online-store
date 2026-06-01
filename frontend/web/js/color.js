/**
 * Created by hilbr on 05.09.2017.
 */
/* Реализация фотографий товара с разными цветами */
$(document).ready(function () {

    if ($("#color_images").length > 0) {
        // Назначаем выбранным образцом цвета - первый в списке
        $("#color_images ul li:first").addClass("swatchSelect");

        // Парсим атрибут title у тега li, откуда можно взять название цвета
        var title = $("#color_images ul li:first").attr("title");
        var title_data = title.split(' ');
        var color_name_data = title_data.splice(3,);
        var color_name = color_name_data.join(' ');

        // Подставляем название цвета в тег span, который располагается над блоком картинок с разными цветами
        $("#variation_color_name").find("span").text(color_name);
    }

    $("body").on("mouseover", "#color_images ul li", function () {

        // Парсим атрибут title у тега li, откуда можно взять название цвета
        var title = $(this).attr("title");
        var title_data = title.split(' ');
        var color_name_data = title_data.splice(3,);
        var color_name = color_name_data.join(' ');

        // Подставляем название цвета в тег span, который располагается над блоком картинок с разными цветами
        $("#variation_color_name").find("span").text(color_name);

        // При наведении на картинку цвета товара, из атрибута xpreview берём путь к главной фотке и подставляем в основной контейнер отображения фотографий
        var path_to_original = $(this).find("img").attr("xpreview");
        $(".xzoom-container div:first").find("img").attr("src", path_to_original);
    });

    $("body").on("mouseout", "#color_images ul li", function () {

        // Ищем выбранный цвет и из него парсим атрибут title у тега li, откуда можно взять название цвета
        var title = $(".swatchSelect").attr("title");
        var title_data = title.split(' ');
        var color_name_data = title_data.splice(3,);
        var color_name = color_name_data.join(' ');

        // Подставляем название цвета в тег span, который располагается над блоком картинок с разными цветами
        $("#variation_color_name").find("span").text(color_name);

        // Ищем активную(выбранную) фотографию и подставляем обратно в основной контейнер отображения фотографий
        var path_to_original = $(".xactive").attr("xpreview");
        $(".xzoom-container div:first").find("img").attr("src", path_to_original);
    });

    $("body").on("click", "#color_images ul li", function () {

        // Удаляем указатель с предыдущего выбарнного цвета и ставим на новый(текущий)
        $("#color_images li").removeClass("swatchSelect");
        $(this).addClass("swatchSelect");

        // Парсим атрибут title у тега li, откуда можно взять название цвета
        var title = $(this).attr("title");
        var title_data = title.split(' ');
        var color_name_data = title_data.splice(3,);
        var color_name = color_name_data.join(' ');

        // Подставляем название цвета в тег span, который располагается над блоком картинок с разными цветами
        $("#variation_color_name").find("span").text(color_name);

        // Берём выбранный цвет и парсим его, что бы получить его номер в таблице
        var color_class = $(this).attr("class");
        var color_id = color_class.match(/color_\d+/i);

        // Удаляем старый слайдер
        $(".xzoom-thumbs").remove();

        // Находим фотографии с выбранным цветом
        var color_photos = $("#color_photos").find('.' + color_id).clone();

        // Создаём новый контейнер для слайдера
        var slider_container = document.createElement('div');
        slider_container.setAttribute('class',"xzoom-thumbs");
        $('.xzoom-container .col-md-3').append(slider_container);

        // Помещаем фотки с выбранным цветом в контейнер для слайдера
        $('.xzoom-thumbs').append(color_photos);

        // Создаём новый слайдер по фотографиям выбранного цвета
        $('.xzoom-thumbs').slick({
            vertical: true,
            slidesToShow: 3,
            slidesToScroll: 3,
            verticalSwiping: true,
        });

        // Удаляем старый объект для зума
        var zoom = document.getElementsByClassName('xzoom5');
        var mainObj = $(zoom[0]);
        delete mainObj.data().xzoom;

        // Удаляем все старые события у  контейнера с главной фотографией
        $(zoom[0]).off();

        // Создаём новый зум и обработчики событий на слайдер
        $('.xzoom5, .xzoom-gallery5').xzoom({tint: '#006699', Xoffset: 15});

        // Это надо для того, что бы убрать статус Активной фотографии с скрытого контейнера, в котором у нас лежат фотки для слайдеров
        // т.к. фотография первая попадает в плагин zoom - она принимает значение активной
        $('#color_photos a:first').find('img').removeClass('xactive');

        // Назначаем активной фотографию первую в слайдере
        $('.xzoom-thumbs a[data-slick-index="0"]').click();
    });

});
