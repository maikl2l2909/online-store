/**
 * Created by hilbr on 05.09.2017.
 */
window.onload = function() {

var photo_list = $('.ui-sortable:first li');

photo_list.each(function (index) {
    var photo_name = $(this).find('input[name="Product[photos][' + index + '][name]"]').attr('value');

    var color_id = $('#color_container').find('input[name="' + photo_name + '"]').attr('value');;

    // Создаём свой инпут в форме добавленной картинки (куда поместим уже выбранный её цвет)
    var input_select_color = document.createElement('input');
    input_select_color.setAttribute('name','Product[photos][' + index + '][color_id]');
    input_select_color.setAttribute('value',color_id);
    input_select_color.setAttribute('type','hidden');
    $(this).append(input_select_color);
});
};