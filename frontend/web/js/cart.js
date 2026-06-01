$(function () {
    $('#order-form').on('submit', function () {
        $('.deliver-to-the-address-button').prop('disabled', true);
        $('#SubmitSuccessBlock').show();
    });
});
