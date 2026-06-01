$(document).ready(function () {
    // product/create
    $('.product-form #product-category_id').chosen({placeholder_text_single: 'Категория'});
    $('.product-form #product-vendor_id').chosen({placeholder_text_single: 'Поставщик'});
    $('.product-form #product-brand_id').chosen({placeholder_text_single: 'Бренд'});

    // sku/create
    $('.sku-form #sku-brand_id').chosen({placeholder_text_single: 'Бренд'});
    
    // vendor/view
    $('.vendor-view #product-category_id').chosen({placeholder_text_single: 'Категория'});
    $('.vendor-view #product-brand_id').chosen({placeholder_text_single: 'Бренд'});
    
    // product/index
    $('select[name="ProductSearch[brand_id]"]').chosen({placeholder_text_single: ' ', allow_single_deselect: true}).next().css({'display': 'block', 'width': '100%', 'min-width': '175px'});
});
