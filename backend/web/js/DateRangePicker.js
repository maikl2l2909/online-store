$(function() {
    moment.locale('ru');
    
    let url = new URI(location.href);
    let query = URI.parseQuery(url.search());
    
    let startDate = url.hasQuery('startDate') ? moment(query.startDate) : moment().subtract(29, 'days');
    let endDate = url.hasQuery('endDate') ? moment(query.endDate) : moment();
    
    function cb(startDate, endDate) {
        $('#report-range span').html(startDate.format('LL') + ' — ' + endDate.format('LL'));
    }
    
    $('#report-range').daterangepicker({
        autoApply: true,
        alwaysShowCalendars: true,
        startDate: startDate,
        endDate: endDate
    }, cb);
    
    cb(startDate, endDate);
    
    $('#report-range').on('apply.daterangepicker', function(event, picker) {
        let url = new URI(location.href);
        url.removeSearch(['startDate', 'endDate']);
        url.addQuery('startDate', picker.startDate.format('YYYY-MM-DD'));
        url.addQuery('endDate', picker.endDate.format('YYYY-MM-DD'));
        location.href = url.toString();
    });
});
