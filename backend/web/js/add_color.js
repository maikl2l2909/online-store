$(document).ready(function () {

    $("body").on("dblclick", ".ui-sortable li", function () {

        // Кнопка для добавления цвета
        var color_button = document.createElement('span');
        color_button.innerHTML = 'Цвет';
        color_button.setAttribute('style',"" +
            "background-color: rgba(0, 0, 0, 0.8);" +
            "border-radius: 5px;" +
            "color: #fff;" +
            "cursor: pointer;" +
            "display:hidden;" +
            "margin-left: -25px;" +
            "font-size: 1em;" +
            "height: 50px;" +
            "padding: 4px;" +
            "width: 50px;" +
            "position:absolute;" +
            "top:1px;" +
            "left:50%;" +
            "text-align:center;" +
            "padding-top:15px;"
        );
        color_button.setAttribute('data-toggle', "modal");
        color_button.setAttribute('data-target', "#myModal");
        color_button.setAttribute('class', 'color_picker');
        $(this).append(color_button);

        // Берём name инпута из формы картинки, парсим его , чтобы получить номер добавленной фотки
        var input_name = $(this)[0].getElementsByTagName("input")[0].getAttribute("name");
        var number_photo = input_name.replace(/\D+/g,"");

        // Проверяем на наличие инпута color_id (если продукт редактируется, то он уже будет создан)
        if ($(this).find('input[name="Product[photos][' + number_photo + '][color_id]"]').length == 0) {
            // Создаём свой инпут в форме добавленной картинки (куда поместим выбранный цвет)
            var input_select_color = document.createElement('input');
            input_select_color.setAttribute('name', 'Product[photos][' + number_photo + '][color_id]');
            input_select_color.setAttribute('value', '');
            input_select_color.setAttribute('type', 'hidden');
            $(this).append(input_select_color);
        }

        // По клику на кнопку добавления цвета
        $(this).on("click", ".color_picker", function () {
            // Берём name инпута из формы картинки, парсим его , чтобы получить номер добавленной фотки
            var parent_input_name = $(this).parent().find("input")[0].getAttribute("name");
            var number_parent_photo = parent_input_name.replace(/\D+/g,"");
            var add_color_button = document.getElementById("add");

            // Обработчик кнопки в модальном окне добавления цвета
            add_color_button.onclick = function() {
                var radio = $('input[name=productColor]:checked').val();
                document.getElementsByName('Product[photos][' + number_parent_photo + '][color_id]')[0].value = radio;
            };
        });
    });

    $("body").on("mouseover", ".ui-sortable li", function () {
        $(this).find('.color_picker').show();
    });

    $("body").on("mouseout", ".ui-sortable", function () {
        $(this).find('.color_picker').hide();
    });

});
