$('select[name="sort_mode"]').change(function () {
    
    var queryParam = 'sort_mode',
        sortMode   = $(this).val(),
        url        = new URI(location.href);
    
    url
        .removeSearch(queryParam)
        .addQuery(queryParam, sortMode)
    ;
    
    location.href = url.toString();
});

// Показывать по
$('select[name="per-page"]').change(function () {

    var queryParam = 'per-page',
        show       = $(this).val(),
        url        = new URI(location.href);

    url
        .removeSearch(queryParam)
        .addQuery(queryParam, show)
    ;

    location.href = url.toString();
});

$('input[name="discount"]').change(function () {

    if($(this).attr("checked") == 'checked') {
        var url = new URI(location.href);
        var queryParam = 'discount';
        url.removeSearch(queryParam);
        location.href = url.toString();
    } else {
        var queryParam = 'discount',
            show       = $(this).val(),
            url        = new URI(location.href);

        url
            .removeSearch(queryParam)
            .addQuery(queryParam, show)
        ;

        location.href = url.toString();
    }
});
