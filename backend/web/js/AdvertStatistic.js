var AdvertStatisticAttributes = [
    $('input[data-name="instagram_clicks"]'),
    $('input[data-name="instagram_cost"]')
];

function stringToFloat(string) {
    return parseFloat(string.replace(',', '.'));
}

function floatToString(float) {
    return float.toFixed(2).toString().replace('.', ',');
}

function RecalculateSummaryCost(selector) {
    let RowId = selector.data('id');
    
    let GoogleAdWordsCost = stringToFloat($('tr[data-key="' + RowId + '"] td.googleAdwordsCost').text());
    let YandexDirectCost = stringToFloat($('tr[data-key="' + RowId + '"] td.yandexDirectCost').text());
    let InstagramCost = stringToFloat($('tr[data-key="' + RowId + '"] input[data-name="instagram_cost"]').val());
    
    let SummaryCost = GoogleAdWordsCost + YandexDirectCost + InstagramCost;
    
    $('tr[data-key="' + RowId + '"] td.summaryCost').text(floatToString(SummaryCost));
}

function UpdateAdvertStatisticAttribute(selector) {
    $.ajax({
        url: '/advert-statistic/update',
        type: 'post',
        dataType: 'json',
        data: {
            attributeId: selector.data('id'),
            attributeName: selector.data('name'),
            attributeValue: selector.val()
        },
        success: function (data) {
            if (data.status_code !== 200) {
                alert(data.reason_phrase);
            }
            
            /* ........................................... */
            /* . */ RecalculateSummaryCost(selector); /* . */
            /* ........................................... */
        },
        error: function () {
            alert('При обновлении произошла неизвестная ошибка. Изменения не '
            + 'сохранены. Обновите страницу и повотрно выполните операцию.');
        }
    });
}

for (let i in AdvertStatisticAttributes) {
    AdvertStatisticAttributes[i].on('change', function () {
        UpdateAdvertStatisticAttribute($(this));
    });
}
