var OrderBarcodeTrackingAttributes = [
    $('input[data-name="track_code"]'),
    $('input[data-name="delivery_cost_ru"]'),
    $('input[data-name="delivery_cost_by"]'),
    $('input[data-name="delivery_cost_us"]'),
    $('input[data-name="send_track_code_by_sms"]')
];

function UpdateOrderBarcodeTrackingAttribute(selector) {
    $.ajax({
        url: '/order-barcode-tracking/update',
        type: 'post',
        dataType: 'json',
        data: {
            attributeId: selector.data('id'),
            attributeName: selector.data('name'),
            attributeValue: selector.attr('type') === 'checkbox' ? selector.is(':checked') : selector.val()
        },
        success: function (data) {
            if (data.status_code !== 200) {
                noty({
                    text: data.reason_phrase,
                    type: 'warning'
                });
                
                return true;
            }
            
            noty({
                text: 'Данные сохранены',
                type: 'success',
                timeout: 10000
            });
        },
        error: function () {
            noty({
                text: 'При обновлении произошла неизвестная ошибка. Изменения не сохранены.',
                type: 'error'
            });
        }
    });
}

for (let i in OrderBarcodeTrackingAttributes) {
    OrderBarcodeTrackingAttributes[i].on('change', function () {
        UpdateOrderBarcodeTrackingAttribute($(this));
    });
}
