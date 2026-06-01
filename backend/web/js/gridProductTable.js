///////
// 1 //
///////
var price = $('input[name="price"]');
var priceDiscount = $('input[name="price_discount"]');
var priceDiscountActive = $('input[name="price_discount_active"]');
var statusActive = $('input[name="status"]');
var productSize = $('input[name="sizes[]"]');
var score = $('input[name="score"]');
var comment = $('textarea[name="comment"]');
var manufacturerColor = $('input[name="manufacturer_color"]');
let underOrderStatus = $('input[name="under_order_status"]');
let underOrderDescription = $('textarea[name="under_order_description"]');

///////
// 2 //
///////
function updateProductAttribute(id, name, value)
{
    var xhr = $.ajax({
        url: '/product-ajax/update-attribute',
        type: 'post',
        dataType: 'json',
        data: {
            id: id,
            name: name,
            value: value
        },
        success: function (data) {
            if (data[0] != 200) {
                return alert(data[1]);
            }
        }, error: function () {
            return alert('При обновлении товара произошла неизвестная ошибка.');
        }
    });
}

///////
// 3 //
///////
price.change(function () {
    var id    = $(this).data('id'),
        value = $(this).val();
    
    updateProductAttribute(id, 'price', value);
});

priceDiscount.change(function () {
    var id    = $(this).data('id'),
        value = $(this).val();
    
    updateProductAttribute(id, 'price_discount', value);
});

priceDiscountActive.change(function () {
    var id    = $(this).data('id'),
        value = $(this).prop('checked') ? 1 : 0;
    
    updateProductAttribute(id, 'price_discount_active', value);
});

statusActive.change(function () {
    var id    = $(this).data('id'),
        value = $(this).prop('checked') ? 1 : 0;
    
    updateProductAttribute(id, 'status', value);
});

score.change(function () {
    var id    = $(this).data('id'),
        value = $(this).val();
    
    updateProductAttribute(id, 'score', value);
});

comment.change(function () {
    var id    = $(this).data('id'),
        value = $(this).val();
    
    updateProductAttribute(id, 'comment', value);
});

manufacturerColor.change(function () {
    var id    = $(this).data('id'),
        value = $(this).val();

    updateProductAttribute(id, 'manufacturer_color', value);
});

underOrderStatus.change(function () {
    let id    = $(this).data('id'),
        value = $(this).prop('checked') ? 1 : 0;

    updateProductAttribute(id, 'under_order_status', value);
});

underOrderDescription.change(function () {
    let id    = $(this).data('id'),
        value = $(this).val();

    updateProductAttribute(id, 'under_order_description', value);
});

///////
// 4 //
///////
$('#gridProductTable').checkboxes('range', true, '.groupPriceDiscountCheckboxes :checkbox');
$('#gridProductTable').checkboxes('range', true, '.groupStatusCheckboxes :checkbox');
$('#gridProductTable').checkboxes('range', true, '.groupSizeCheckboxes :checkbox');

///////
// 5 //
///////
function updateProductSize(productId, sizeId, sizeChecked)
{
    var xhr = $.ajax({
        url: '/product-ajax/update-size',
        type: 'post',
        dataType: 'json',
        data: {
            productId: productId,
            sizeId: sizeId,
            sizeChecked: sizeChecked
        },
        success: function (data) {
            if (data[0] != 200) {
                return alert(data[1]);
            }
        }, error: function () {
            return alert('При обновлении размеров произошла неизвестная ошибка.');
        }
    });
}

///////
// 6 //
///////
productSize.change(function () {
    var productId   = $(this).data('id'),
        sizeId      = $(this).val(),
        sizeChecked = $(this).prop('checked') ? 1 : 0;
    
    updateProductSize(productId, sizeId, sizeChecked);
});


////////////////////////
// КОПИРОВАНИЕ ТОВАРА //
////////////////////////
//var copy = $('.copy');
//
//function productCopy(productId)
//{
//    var xhr = $.ajax({
//        url: '/product-ajax/copy',
//        type: 'post',
//        dataType: 'json',
//        data: {
//            id: productId
//        },
//        success: function (data) {
//            if (data[0] != 200) {
//                return alert(data[1]);
//            } else {
//                var url = "/product/update?id="+data[2];
//                window.location.href = url;
//            }
//        }, error: function () {
//            return alert('При копировании товара произошла неизвестная ошибка.');
//        }
//    });
//}
//
//copy.on('click', function(e) {
//    e.preventDefault();
//
//    var productId = $(this).data('id');
//
//    productCopy(productId);
//});

// после загрузки страницы ставим курсор в поле артикула
// и выделяем значение, если оно задано
$(function() {
    $('input[name="ProductSearch[sku]"]').focus().select();
});
