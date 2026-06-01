var courierStatus = $('select[name="courier_status"]');
var courierComment = $('textarea[name="courier_comment"]');
var paymentMethod = $('select[name="payment_method"]');

function updateCourierAttribute(selector)
{
    let xhr = $.ajax({
        url: '/user/courier/update',
        type: 'post',
        dataType: 'json',
        data: {
            orderProductId: selector.data('id'),
            attributeName: selector.attr('name'),
            attributeValue: selector.val()
        },
        success: function (data) {
            let status = data[0];
            let message = data[1];
            
            if (status !== 200) {
                alert(message);
            }
        },
        error: function () {
            alert('При обновлении произошла неизвестная ошибка (изменения не сохранены).');
        }
    });
    
    return xhr;
}

courierStatus.on('change', function () {
    updateCourierAttribute($(this));
});

courierComment.on('change', function () {
    updateCourierAttribute($(this));
});

paymentMethod.on('change', function () {
    updateCourierAttribute($(this));
});

$(document).ready(function() {
    var $lightbox = $('#lightbox');

    $('[data-target="#lightbox"]').on('click', function(event) {
        var $img = $(this).find('img'),
            src = $img.attr('src'),
            alt = $img.attr('alt'),
            css = {
                'maxWidth': $(window).width() - 100,
                'maxHeight': $(window).height() - 100
            };

        $lightbox.find('.close').addClass('hidden');
        $lightbox.find('img').attr('src', src);
        $lightbox.find('img').attr('alt', alt);
        $lightbox.find('img').css(css);
    });

    $lightbox.on('shown.bs.modal', function (e) {
        var $img = $lightbox.find('img');

        $lightbox.find('.modal-dialog').css({'width': $img.width() + 35});
        $lightbox.find('.close').removeClass('hidden');
    });
});