$(document).ready(function () {
    $('[data-toggle="popover"]').popover({
        title: '<div class="header-region-popover-title">' +
            'Ваш регион' +
            '<div class="header-region-popover-title-location">'+ 'не определён' +'</div>' +
            '</div>',
        content: '<div>' +
            '<div class="header-region-popover-btn-yes btn btn-warning">Да, спасибо</div>' +
            '<div class="header-region-popover-btn-no btn">Выбрать</div>' +
            '</div>',
        html: true,
        //trigger: 'focus'
    });

    var responseDaData;
    var token = dadataToken;

// удаляет районы города и всё с 65 уровня
    function removeNonCity(suggestions) {
        return suggestions.filter(function(suggestion) {
            return suggestion.data.city_district === null && suggestion.data.fias_level !== "65";
        });
    }

    function join(arr /*, separator */) {
        var separator = arguments.length > 1 ? arguments[1] : ", ";
        return arr.filter(function(n){return n}).join(separator);
    }

    function cityToString(address) {
        return join([
            join([address.city_type, address.city], " "),
            join([address.settlement_type, address.settlement], " ")
        ]);
    };

    function detectAddressByIp(ip) {
        var serviceUrl = "https://suggestions.dadata.ru/suggestions/api/4_1/rs/iplocate/address";
        if (ip) {
            serviceUrl += "?ip=" + ip;
        }
        var params = {
            type: "GET",
            contentType: "application/json",
            headers: {
                "Authorization": "Token " + token
            }
        };
        return $.ajax(serviceUrl, params);
    };

    function detect() {
        var ip = userIP;
        detectAddressByIp(ip).done(function(response) {
            if (response['location']) {
                $(".header-region a span").text(response['location']['data']['city']);

                if (Cookies.get('city-data')) {
                    cityName = Cookies.getJSON('city-data')['cityName'];
                } else {
                    cityName = response['location']['data']['city'];
                }

                var popover = $('[data-toggle="popover"]').data('bs.popover');
                popover.options.title = '<div class="header-region-popover-title">' +
                    'Ваш регион' +
                    '<div class="header-region-popover-title-location">'+ cityName +'</div>' +
                    '</div>';

                Cookies.set('city-data', {
                    'cityName': encodeURIComponent(response['location']['data']['city']),
                    'countryName': encodeURIComponent(response['location']['data']['country']),
                    'region': encodeURIComponent(response['location']['data']['region']),
                    'postalCode': response['location']['data']['postal_code'],
                }, { expires: 365*10});


                $('[data-toggle="popover"]').popover('show');

                $.ajax({
                    type: 'post',
                    data: {
                        "city-name" : response['location']['data']['city'],
                        "country-name" : response['location']['data']['country'],
                        "city-postal-code" : response['location']['data']['postal_code'],
                    },
                    url: "/site/region-definition",
                    success: function (data) {}
                });
            } else {
                if (regionBy) {   // regionBy передаётся из base (layout)
                    var popover = $('[data-toggle="popover"]').data('bs.popover');
                    popover.options.title = '<div class="header-region-popover-title">' +
                        'Ваш регион' +
                        '<div class="header-region-popover-title-location">'+ 'Минск' +'</div>' +
                        '</div>';

                    $(".header-region a span").text('Минск');

                    Cookies.set('city-data', {
                        'cityName': 'Минск',
                        'countryName': 'Беларусь',
                        'region': 'Минская',
                        'postalCode': '220000'
                    }, { expires: 365*10});
                } else {
                    var popover = $('[data-toggle="popover"]').data('bs.popover');
                    popover.options.title = '<div class="header-region-popover-title">' +
                        'Ваш регион' +
                        '<div class="header-region-popover-title-location">'+ 'не определён' +'</div>' +
                        '</div>';
                    $(".header-region a span").text('');
                }

                $('[data-toggle="popover"]').popover('show');
            }
        })
            .fail(function(jqXHR, textStatus, errorThrown) {
                console.log(textStatus);
                console.log(errorThrown);
            });
        return responseDaData;
    };

    if (Cookies.get('city-data')) {
        $(".header-region a span").text(decodeURIComponent(Cookies.getJSON('city-data')['cityName']));

        var popover = $('[data-toggle="popover"]').data('bs.popover');
        popover.options.title = '<div class="header-region-popover-title">' +
            'Ваш регион' +
            '<div class="header-region-popover-title-location">'+decodeURIComponent(Cookies.getJSON('city-data')['cityName'])+'</div>' +
            '</div>';
    } else {
        detect();
    }
    
    $('#exampleModalCenter').on('shown.bs.modal', function (e) {
        var $city = $("#city");
        // Ограничиваем область поиска от города до населенного пункта
        $city.suggestions({
            token: token,
            type: "ADDRESS",
            hint: false,
            bounds: "city-settlement",
            onSuggestionsFetch: removeNonCity,
            constraints: {
                locations: { country: "*" }
            },
            onSelect: function(suggestion) {
                $(".continue-with-new-region-btn").attr('data-city-name', suggestion['data']['city']);
                $(".continue-with-new-region-btn").attr('data-city-postal-code', suggestion['data']['postal_code']);
                $(".continue-with-new-region-btn").attr('data-country-name', suggestion['data']['country']);
                $(".continue-with-new-region-btn").attr('data-region-name', suggestion['data']['region']);
            }
        });

        // Определяем город по IP-адресу
        $city.suggestions().getGeoLocation()
            .done(function(locationData) {
                var sgt = {
                    value: null,
                    date: locationData
                };
                $city.suggestions().setSuggestion(sgt);
                $city.val(cityToString(locationData));
            });
    });

    $(document).on('click', '.continue-with-new-region-btn', function() {
        var cityName = $(".continue-with-new-region-btn").attr("data-city-name");
        var postalCode = $(".continue-with-new-region-btn").attr("data-city-postal-code");
        var countryName = $(".continue-with-new-region-btn").attr("data-country-name");
        var regionName = $(".continue-with-new-region-btn").attr("data-region-name");
        $.ajax({
            type: 'post',
            data: {
                "city-name" : cityName,
                "city-postal-code" : postalCode,
                "country-name" : countryName,
            },
            url: "/site/region-definition",
            success: function (data) {
                Cookies.set('city-data', {
                    'cityName': encodeURIComponent(cityName),
                    'countryName': encodeURIComponent(countryName),
                    'region': encodeURIComponent(regionName),
                    'postalCode': postalCode
                }, { expires: 365*10});

                $('#exampleModalCenter').modal('hide');
                $(".header-region a span").text(cityName);

                var popover = $('[data-toggle="popover"]').data('bs.popover');
                popover.options.title = '<div class="header-region-popover-title">' +
                    'Ваш регион' +
                    '<div class="header-region-popover-title-location">'+ cityName +'</div>' +
                    '</div>';
            }
        });
    });


    $(document).on('click', '.header-region-popover-btn-yes', function() {
        $('[data-toggle="popover"]').popover('hide');
    });

    $(document).on('click', '.header-region-popover-btn-no', function() {
        $('[data-toggle="popover"]').popover('hide');
        $('#exampleModalCenter').modal('show');
    });

    $(document).on('click', '.header-region', function() {
        if (Cookies.get('city-data')) {
            var popover = $('[data-toggle="popover"]').data('bs.popover');
            popover.options.title = '<div class="header-region-popover-title">' +
                'Ваш регион' +
                '<div class="header-region-popover-title-location">'+ decodeURIComponent(Cookies.getJSON('city-data')['cityName']) +'</div>' +
                '</div>';
        }
    });

    $(document).on('click', '.region-auto-definition', function() {
        Cookies.remove('city-data');

        var popover = $('[data-toggle="popover"]').data('bs.popover');
        popover.options.title = '<div class="header-region-popover-title">' +
            'Ваш регион' +
            '<div class="header-region-popover-title-location">'+ '' +'</div>' +
            '</div>';
        detect();

        $('#exampleModalCenter').modal('hide');
    });
});
