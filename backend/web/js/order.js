function updateOrderAttribute(selector, callback)
{
    var xhr = $.ajax({
        url: '/order-ajax/update-attribute',
        type: 'post',
        dataType: 'json',
        data: {
            id: selector.data('id'),
            name: selector.attr('name'),
            value: selector.val()
        },
        success: function (data) {
            if (data[0] != 200) {
                noty({text: data[1], type: 'warning'});
                return false;
            }

            if (data[2] != 'archived') {
                noty({text: 'Данные сохранены', type: 'success', timeout: 10000});
            }
            
            if (callback) {
                callback();
            }
            
            if (data[2] == 'reload') {
                location.href = location.href;
            }
        },
        error: function () {
            noty({text: 'При обновлении заказа произошла неизвестная ошибка. Изменения не сохранены.', type: 'error'});
        }
    });
}

function updateOrderProduct()
{
    $('#orderProductTarget').load(location.href + ' #orderProductContainer', function () {
        runQuantityChange();
        runStockedAtChange();
        runPaymentMethodChange();
        runCourierStatusChange();
        runCourierCommentChange();
    });
}

$('#orderViewNew .orderField').change(function () {
    updateOrderAttribute($(this));
});

$('#orderView .orderField').change(function () {
    updateOrderAttribute($(this));
});

$('#orderViewNew .orderMoneyField').change(function () {
    updateOrderAttribute($(this), function () {
        updateOrderProduct();
    });
});

$('#orderView .orderMoneyField').change(function () {
    updateOrderAttribute($(this), function () {
        updateOrderProduct();
    });
});

$('input[name="currency_rate"]').change(function () {
    updateOrderAttribute($(this), function () {
        updateOrderProduct();
    });
});

$('#orderProductView .orderProductField').change(function () {
    //updateOrderAttribute($(this), function () {
        //updateOrderProduct();
    runPaymentMethodChange();
    runCourierStatusChange();
    runCourierCommentChange();
    //});
});

$('select[name="currency_code"]').change(function () {
    updateOrderAttribute($(this), function () {
        var xhr = $.ajax({
            url: '/order-ajax/fetch-currency-rate',
            type: 'post',
            dataType: 'json',
            data: {
                currency_code: $('select[name="currency_code"]').val()
            },
            success: function (data) {
                if (data[0] != 200) {
                    noty({text: data[1], type: 'warning'});
                    return false;
                }
                
                var currencyRate = $('input[name="currency_rate"]');
                currencyRate.val(data[2]);
                updateOrderAttribute(currencyRate, function () {
                    updateOrderProduct();
                });
            },
            error: function () {
                noty({text: 'При получении валюты произошла неизвестная ошибка.', type: 'error'});
            }
        });
    });
});

function runQuantityChange()
{
    $('input[name="quantity"]').change(function () {
        var xhr = $.ajax({
            url: '/order-ajax/update-quantity',
            type: 'post',
            dataType: 'json',
            data: {
                id: $(this).data('id'),
                quantity: $(this).val()
            },
            success: function (data) {
                if (data[0] != 200) {
                    noty({text: data[1], type: 'warning'});
                    return false;
                }
                noty({text: 'Количество сохранено', type: 'success', timeout: 10000});
                updateOrderProduct();
            },
            error: function () {
                noty({text: 'При обновлении количества произошла неизвестная ошибка. Изменения не сохранены.', type: 'error'});
            }
        });
    });
}

function runStockedAtChange()
{
    $('input[name="stocked_at"]').change(function () {
        var xhr = $.ajax({
            url: '/order-ajax/update-stocked-at',
            type: 'post',
            dataType: 'json',
            data: {
                id: $(this).data('id'),
                value: $(this).val()
            },
            success: function (data) {
                if (data[0] != 200) {
                    noty({text: data[1], type: 'warning'});
                    return false;
                }
                noty({text: 'Даты поступления товара на склад сохранена', type: 'success', timeout: 10000});
                updateOrderProduct();
            },
            error: function () {
                noty({text: 'При обновлении даты поступления товара на склад произошла неизвестная ошибка. Изменения не сохранены.', type: 'error'});
            }
        });
    });
}

function runPaymentMethodChange()
{
    $('select[name="payment_method"]').change(function () {
        var xhr = $.ajax({
            url: '/order-ajax/update-payment-method',
            type: 'post',
            dataType: 'json',
            data: {
                id: $(this).data('id'),
                paymentMethod: $(this).val(),
            },
            success: function (data) {
                if (data[0] != 200) {
                    noty({text: data[1], type: 'warning'});
                    return false;
                }
                noty({text: 'Тип платежа сохранён', type: 'success', timeout: 10000});
                updateOrderProduct();
            },
            error: function () {
                noty({text: 'При обновлении типа платежа возникла неизвестная ошибка. Изменения не сохранены.', type: 'error'});
            }
        });
    });
}

function runCourierCommentChange()
{
    $('textarea[name="courier_comment"]').on('change', function () {
        var xhr = $.ajax({
            url: '/order-ajax/update-courier-comment',
            type: 'post',
            dataType: 'json',
            data: {
                id: $(this).data('id'),
                courierComment: $(this).val(),
            },
            success: function (data) {
                if (data[0] != 200) {
                    noty({text: data[1], type: 'warning'});
                    return false;
                }
                noty({text: 'Комментарий курьера сохранён', type: 'success', timeout: 10000});
                updateOrderProduct();
            },
            error: function () {
                noty({text: 'При обновлении комментария курьера возникла неизвестная ошибка. Изменения не сохранены.', type: 'error'});
            }
        });
    });
}

function runCourierStatusChange()
{
    $('select[name="courier_status"]').change(function () {
        var xhr = $.ajax({
            url: '/order-ajax/update-courier-status',
            type: 'post',
            dataType: 'json',
            data: {
                id: $(this).data('id'),
                courierStatus: $(this).val(),
            },
            success: function (data) {
                if (data[0] != 200) {
                    noty({text: data[1], type: 'warning'});
                    return false;
                }
                noty({text: 'Статус курьера сохранён', type: 'success', timeout: 10000});
                updateOrderProduct();
                
                if (data[2] == 'reload') {
                    location.href = location.href;
                }
            },
            error: function () {
                noty({text: 'При обновлении статуса курьера возникла неизвестная ошибка. Изменения не сохранены.', type: 'error'});
            }
        });
    });
    
    $('button[name="courier_status"]').on('click', function () {
        var xhr = $.ajax({
            url: '/order-ajax/update-courier-status',
            type: 'post',
            dataType: 'json',
            data: {
                id: $(this).data('id'),
                courierStatus: $(this).val(),
            },
            success: function (data) {
                if (data[0] != 200) {
                    noty({text: data[1], type: 'warning'});
                    return false;
                }
                noty({text: 'Данные сохранены', type: 'success', timeout: 10000});
                updateOrderProduct();

                if (data[2] == 'reload') {
                    location.href = location.href;
                }
            },
            error: function () {
                noty({text: 'При обновлении статуса курьера неизвестная ошибка. Изменения не сохранены.', type: 'error'});
            }
        });
    });
}

runQuantityChange();
runStockedAtChange();
runPaymentMethodChange();
runCourierStatusChange();
runCourierCommentChange();

$('select[name="pageSize"]').on('change' , function () {
    var pageSize = $('select[name="pageSize"] option:selected').val();
    Cookies.set('pageSize', pageSize);
    location.reload();
});

// удаление данных о ширине колонок в gridView
$('#resetWidthColumnBtn').on('click', function () {
    localStorage.removeItem('orderViewTable');
    location.reload();
});

//инициализация пакета с изменение ширины колонок в GridView
$(function() {
    if ($("#orderViewTable").length != 0) {
        $("#orderViewTable").colResizable({
            resizeMode: 'overflow',
            liveDrag: true,
            postbackSafe: true,
        });
    }
});

$("#manager_id").on('change', function () {
    let url = new URI(location.href);

    if (url.hasQuery("manager_id")) {
        url.removeSearch(["manager_id"]);
        url.addQuery("manager_id", $(this).find("option:selected").val());
        location.href = url.toString();
    } else {
        this.form.submit();
    }
});

$(function () {
    $('input[name="track_code"]').focus().select();
    $('#orderView-container').scrollLeft(0);
});
