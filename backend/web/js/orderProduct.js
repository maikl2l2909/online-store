function updateOrderProduct()
{
    $('#orderProductTarget').load(location.href + ' #orderProductContainer', function () {
        runCourierStatusChange();
    });
}

$('#orderProductView .orderProductField').change(function () {
    runCourierStatusChange();
});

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
                    return alert(data[1]);
                }

                updateOrderProduct();

            },
            error: function (data) {
                alert('При обновлении статуса курьера неизвестная ошибка.');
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
                    return alert(data[1]);
                }

                updateOrderProduct();

            },
            error: function (data) {
                alert('При обновлении статуса курьера неизвестная ошибка.');
            }
        });
    });
}

runCourierStatusChange();
