Cookies.remove('productId');

$('.card-product[data-product_id]').on('mousedown touchstart', function () {
    var productId = $(this).data('product_id');
    Cookies.set('productId', productId);
});
