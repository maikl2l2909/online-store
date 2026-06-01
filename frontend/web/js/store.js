function showNotify(element, result, message) {
    $('#notifications').html('<div>' + message + '</div>').fadeToggle("slow").delay(9000).fadeToggle("slow");
}
// отключёно потому, что подключаемый sendpulse выдаёт ajaxError и нотификация показывается неуместно
/*$(document).ajaxError(function () {
    $('#notifications').html('<div>Произошла ошибка =(</div>').fadeIn().delay(3000).fadeOut();
});*/

$(document).ready(function () {
    var cartWidgetSelector = '.shopping-cart-widget';

    $('.product-size-list').on('change', function (e) {
        $('.btn-add-to-cart').addClass('btn-active');
        $('.btn-go-to-cart').removeClass('btn-active');
    });

    $('.product-size-list label').on('click', function () {
        $('.product-size-list label').removeClass('sizeContainer__item--active');
        $(this).addClass('sizeContainer__item--active');
    });

    $('body').on('click', '#add-product-to-cart', function (e) {
        e.preventDefault($(this).parents('form'));

        var button = $(this);
        var form = $(this).parents('form');

        // form.find('.sizes-container').length == 0 - означает, что блока с размерами нет, и это другой тип товара (прим. "Сумки")
        if (form.find('.product-size-list input:checked').val() || form.find('.sizes-container').length == 0) {
            $.ajax({
                type: 'post',
                data: form.serialize(),
                url: form.attr('action'),
                success: function (data) {
                    updateCartWidget();
                    showNotify(button, data.result ? 'success' : 'danger', 'Товар добавлен в корзину!');

                    // меняем кнопку на перейти в корзину
                    $('.btn-add-to-cart').removeClass('btn-active');
                    $('.btn-go-to-cart').addClass('btn-active');
                }
            });
        } else {
            showNotify(button,'success', 'Выберите размер!');
        }
    });

    function updateCartWidget() {
        $(cartWidgetSelector).load($('.cart-widget').data('cart-widget-url'), function () {
            var cartWidgetCost = $('.cart-widget-cost:first').text();
            var cartWidgetOldCost = $('.cart-widget-old-cost:first').text();
            var cartWidgetSale = $('.cart-widget-sale:first').text();
            $('#cart_total_price').text(cartWidgetCost);

            if (parseInt(cartWidgetOldCost) == parseInt(cartWidgetCost)) {
                $('#cart_old_price').parent().remove();
                $('#cart_sale').parent().remove();
            }

            $('#cart_old_price').text(cartWidgetOldCost);
            $('#cart_sale').text(cartWidgetSale);
        });
    }

    $('.cart-quantity-increase').on('click', function () {
        var target = $($(this).data('target'));
        target.val(parseInt(target.val()) + 1).trigger('change');
    });

    $('.cart-quantity-decrease').on('click', function () {
        var target = $($(this).data('target'));
        if (parseInt(target.val()) > 1) {
            target.val(parseInt(target.val()) - 1).trigger('change');
        }
    });

    $('.cart-delete-product').click(function (e) {
        e.preventDefault();
        var el = $(this);
        var data = {'id': el.data('position-id'), 'size': el.data('position-id-size')};
        $.ajax({
            url: '/cart/delete',
            type: 'post',
            data: data,
            success: function (data) {
                el.closest('.cart-list__item').remove();
                if ($('.cart-list__item').length == 0) {
                    $('#order-form').remove();
                    $('.client-info').remove();
                    $('.cart h1').text('Корзина пуста');
                }
                
                updateCartWidget();
            }
        });
    });

    $('.position-count').change(function () {
        var el = $(this).parents('.cart-list__item');
        var quantity = parseInt(el.find('.position-count').val());
        var productId = el.find('.position-id').val();
        var size = el.find('.size').val();

        if (quantity <= 0 || isNaN(quantity)) {
            quantity = 1;
            el.find('.position-count').val(quantity);
        }
        
        updatePositionSumPrice(el);
        changePositionQuantity(productId, size, quantity);
    });

    function changePositionQuantity(productId, size, quantity) {
        $.ajax({
            url: '/cart/update',
            type: 'post',
            data: {
                id: productId,
                size: size,
                quantity: quantity
            },
            success: function () {
                updateCartWidget();

                /*var cart_position_totals = 0;
                $('.position-sum-price').each(function(){
                    cart_position_totals += parseFloat($(this).text().replace(',', '.'));
                });

                cart_position_totals = Math.round(cart_position_totals * 100)/100;
                cart_position_totals = cart_position_totals.toString().replace('.', ',');
                $('#cart_total_price').html(cart_position_totals + ' BYN');*/
            }
        });
    }
    
    function updatePositionSumPrice(tr) {
        var xhr = $.ajax({
            url: '/cart/format',
            type: 'post',
            dataType: 'text',
            data: {
                count: tr.find('.position-count').val().trim(),
                price: tr.find('.position-price').text().trim()
            },
            success: function (total) {
                tr.find('.position-sum-price').text(total);
            }
        });
        
        /*var count = parseInt(tr.find('.position-count').val());
        var price = parseFloat(tr.find('.position-price').text().replace(',', '.'));
        var total = Math.round((price * count)*100)/100;
        total = total.toString().replace('.', ',');
        tr.find('.position-sum-price').html(total + ' ' + getCurrencyCharCode());*/
    }

    var location = $('.client-info .location'),
        delivery = $('.client-info .delivery-method'),
        payment  = $('.client-info .payment-method');

    function methodHide(el) {
        el.css('display','none');
    }
    function methodShow(el) {
        el.css('display','block');
    }

    function resetDelivery() {
        methodHide(delivery.find(' .delivery-radio-label'));
        methodHide(delivery.find('h2'));
    }

    function resetPayment() {
        methodHide(payment.find(' .payment-radio-label'));
        methodHide(payment.find('h2'));
    }

    function deliveryActive(el) {
        var inputVal = el.find('input:checked').val(),
            active   = delivery.find('div[data-delivery-country-id='+inputVal+']');

            resetDelivery();
            methodShow(delivery.find('h2'));
            methodShow(active);
    }

    function paymentActive(el) {
        var inputVal = el.find('input:checked').val(),
            active   = payment.find('div[data-payment-country-id='+inputVal+']');

            resetPayment();
            methodShow(payment.find('h2'));
            methodShow(active);
    }

    resetDelivery();
    resetPayment();

    location.on('change', function () {
        var el = $(this);
        deliveryActive(el);
        paymentActive(el);
    });

    deliveryActive(location);
    paymentActive(location);
});

// lightBox галерея в товаре
$(document).on('click', '.xzoom-lens img', function(event) {
    event.preventDefault();
    $('img.xactive').parents('[data-toggle="lightboxGallery"]').ekkoLightbox();
});

function anichange (objName) {
    if ( $(objName).css('display') == 'none' ) {
        $(objName).animate({height: 'show'}, 400);
    } else {
        $(objName).animate({height: 'hide'}, 200);
    }
}

/* для плавающего блока с социальными сетями */
function offset(a) {
    for (var b = 0; a;) b += parseInt(a.offsetTop), a = a.offsetParent;
    return b
}
var s = !0;
window.onload = function () {
    var a = document.querySelector("#social-icons"),
        b = offset(a),
        f = window.getComputedStyle ? getComputedStyle(a, "") : a.currentStyle,
        d = a.offsetHeight + parseInt(f.marginTop) || 0,
        e = offset(document.querySelector(".footer"));
    window.onscroll = function () {
        var c = window.pageYOffset || document.documentElement.scrollTop,
            c = e - (c + d + b);
        s != 0 < c && ((s = 0 < c) ? (a.style.top = b + "px", a.style.position = "fixed") : (a.style.top = e - d - 30 + "px", a.style.bottom = "", a.style.position = "absolute"))
    }
};