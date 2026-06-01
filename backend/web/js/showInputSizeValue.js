$(document).ready(function () {
    $('.kv-editable button').on('click', function(){
        var sizeValue = $(this).html();
        var target = $(this).data('target');
        $(target + ' .kv-editable-input').val(sizeValue);
    })
});