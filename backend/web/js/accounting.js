var accountingAttributes = [
    $('select[data-name="payment_method"]'),
    $('select[data-name="delivery_method"]'),
    $('select[data-name="status_record"]'),
    $('select[data-name="status_invoice"]'),
    $('input[data-name="price_invoice_byn"]'),
    $('input[data-name="payedAtDatePickerField"]')
];

function updateAccountingAttribute(selector)
{
    let xhr = $.ajax({
        url: '/accounting/update',
        type: 'post',
        dataType: 'json',
        data: {
            accountingId: selector.data('id'),
            attributeName: selector.data('name'),
            attributeValue: selector.val()
        },
        success: function (data) {
            let status = data[0];
            let message = data[1];
            
            if (status !== 200) {
                selector.parent().css('background-color', '#c30');
                
                alert(message);
                
                return false;
            }
            
            let rowBackgroundColor = selector.parent().parent().css('background-color');
            
            selector.parent()
                .css({backgroundColor: '#fff3b6'})
                .animate({backgroundColor: rowBackgroundColor}, 2000)
            ;
            location.reload();
            return true;
        },
        error: function () {
            selector.parent().css('background-color', '#c30');
            
            alert('При обновлении произошла неизвестная ошибка (изменения не сохранены).');
            
            return false;
        }
    });
    
    return true;
}

for (let i in accountingAttributes) {
    accountingAttributes[i].on('change', function () {
        updateAccountingAttribute($(this));
    });
}

// удаление данных о ширине колонок в gridView
$('#resetWidthColumnBtn').on('click', function () {
    localStorage.removeItem('accountingViewTable');
    location.reload();
});

//инициализация пакета с изменение ширины колонок в GridView
$(function(){
    $("#accountingViewTable").colResizable({
        resizeMode:'overflow',
        liveDrag:true,
        postbackSafe:true,
    });
});

$('#createdatdaterangefield').on('cancel.daterangepicker', function(ev, picker) {
    let url = new URI(location.href);
    url.removeSearch(['createdAtDateRangeField']);
    location.href = url.toString();
});
