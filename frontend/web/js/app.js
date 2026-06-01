$('input[name="filter_sku"]').change(function () {
    var sku = $(this).val(),
        url = new URI(location.href);
    
    url
        .query('')
        .addQuery('sku', sku)
    ;
    
    location.href = url.toString();
});

$('ul[name="sort_mode"] li').on('click', function () {
    var sort_mode = $(this).attr('name'),
        url = new URI(location.href);
    
    url
        .removeQuery('sort_mode')
        .addQuery('sort_mode', sort_mode)
    ;
    
    location.href = url.toString();
});

/* /бренды */
var BrandSearch = new List('brand-search--container', {
    valueNames: [
        'name'
    ]
});
                
BrandSearch.on('updated', function () {
    if ($('.brand-search--input').val() !== '') {
        $('.brand-search--more-wrapper').hide();
        $('.brand-search--list .checkbox').show();
    } else {
        $('.brand-search--more-wrapper').show();
        $('.brand-search--list .checkbox:nth-child(n+10)').hide();
    }
});

$('.brand-search--more-link').on('click', function () {
    $('.brand-search--list .checkbox:nth-child(n+10)').show(500);
    $('.brand-search--more-wrapper').hide();
});
/* ./бренды */

/* /цвета */
var ColorSearch = new List('color-search--container', {
    valueNames: [
        'name'
    ]
});

ColorSearch.on('updated', function () {
    if ($('.color-search--input').val() !== '') {
        $('.color-search--more-wrapper').hide();
        $('.color-search--list .checkbox-color').show();
    } else {
        $('.color-search--more-wrapper').show();
        $('.color-search--list .ccheckbox-color:nth-child(n+10)').hide();
    }
});

$('.color-search--more-link').on('click', function () {
    $('.color-search--list .checkbox-color:nth-child(n+10)').show(500);
    $('.color-search--more-wrapper').hide();
});
/* ./цвета */

$('#filters input[type="checkbox"]').change(function () {
    $('#filters').submit();
});

$(document).ready(function () {
    // start scroll to main container when has filter query param
    let uri = new URI(location.href);
    
    let filterQueryParam = [
        'per-page',
        'discount',
        'sort_mode',
        'size',
        'height',
        'price_retail_from',
        'price_retail_to',
        'brand_id[]',
        'productColors_ids[]',
        'discount_range[]'
    ];
    
    function hasFilterQueryParam() {
        for (let index in filterQueryParam) {
            if (uri.hasQuery(filterQueryParam[index])) {
                return true;
            }
        }
        
        return false;
    }
    
    if (hasFilterQueryParam()) {
        $('html, body').animate({
            scrollTop: $(".ref-slider").offset().top + $('.cat-image').height()
        }, 1000);
    }
    // end scroll to main container when has filter query param
    
    if ($(window).width() > 1024) {
        // Sliza
        var sliza = document.createElement('script');
        sliza.setAttribute('type', 'text/javascript');
        sliza.setAttribute('src', 'https://sliza.ru/widget.php?id=3801&h=d5eeca7bdb2446121ab2ea7ffdceb449&t=s');
        document.body.appendChild(sliza);

        // Grably
        /*var grably = document.createElement('script');
        grably.setAttribute('type', 'text/javascript');
        grably.setAttribute('src', 'https://grably-parser.ru/js/parser_widget.js');
        document.body.appendChild(grably);*/
    }

    // в футере ссылки полная и мобильная версии
    var fullVersion = $('.full-version'),
        mobileVersion = $('.mobile-version'),
        statusBtn = Cookies.get('statusBtn');

    fullVersion.on('click', function(){
        var currentUrl = window.location.href;
        Cookies.set('statusBtn', 'fullVersion');
        $(this).attr('href', currentUrl);
    });
    mobileVersion.on('click', function(){
        var currentUrl = window.location.href;
        Cookies.set('statusBtn', 'mobileVersion');
        $(this).attr('href', currentUrl);
    });
});
