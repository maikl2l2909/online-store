$(function() {
    "use strict";

    //Make the dashboard widgets sortable Using jquery UI
    $(".connectedSortable").sortable({
        placeholder: "sort-highlight",
        connectWith: ".connectedSortable",
        handle: ".box-header, .nav-tabs",
        forcePlaceholderSize: true,
        zIndex: 999999
    }).disableSelection();
    $(".connectedSortable .box-header, .connectedSortable .nav-tabs-custom").css("cursor", "move");
});

$(document).ready(function () {
    $('#vendorCreateForm .session-storage').each(function(){
        $(this).val($.sessionStorage.get(this.id));
    });
    
    $('#vendorCreateForm .session-storage').change(function () {
        $.sessionStorage.set(this.id, $(this).val());
    });
    
    $('#vendorCreateForm button[type="submit"]').click(function () {
        $('#vendorCreateForm .session-storage').each(function() {
            $.sessionStorage.remove(this.id);
        });
    });

    // активность кнопки "Все" для фильтров в заказах
    var statusBtn = '';
    $('.statusCheckboxContainer input').each(function () {
        if ($(this).prop('checked') == true) {
            statusBtn = 'active';
        } else {
            statusBtn = 'inactive';
            return false;
        }
    });
    if (statusBtn == 'active') {
        $('#allStatusBtn').addClass(statusBtn);
    }
});

$(".sidebar-toggle").on('click', function () {
    if(Cookies.get('sidebar') == 'sidebar-collapse') {
       Cookies.remove('sidebar');
    } else {
        Cookies.set('sidebar', 'sidebar-collapse');
    }
});

// активность кнопки "Все" для фильтров в заказах
$('#allStatusBtn').on('click', function () {
    if ($(this).hasClass('active') == false) {
        $(this).addClass('active');
        $('.statusCheckboxContainer input').prop('checked', true);
    } else {
        $(this).removeClass('active');
        $('.statusCheckboxContainer input').prop('checked', false);
    }
});
