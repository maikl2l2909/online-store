var showInfoAlert = function() {
    $.alert({
        title: 'Горячие клавиши',
        useBootstrap: false,
        boxWidth: '25%',
        backgroundDismiss: true,
        draggable: false,
        content:
              '<i>Общие</i>:<br>'
            + '<kbd>i</kbd> — вызвать справку<br>'
            + '<kbd>a</kbd> — добавить товар<br><br>'
            + '<i>Товар (<span style="background-color: #ffffd5;">требует выделения</span>)</i>:<br>'
            + '<kbd>c</kbd> — копировать товар<br>'
            + '<kbd>v</kbd> — просмотр товара<br>'
            + '<kbd>e</kbd> — редактировать товар<br>'
            + '<kbd>d</kbd> — удалить товар<br>'
            + '<kbd>f</kbd> — быстрое копирование<br>'
    });
};

$(function () {
    let rows = $('#gridProductTable tr[data-key]');
    let productId = 0;
    let rowId = 0;
    
    if (Cookies.get('active_grid_row') !== undefined) {
        productId = Cookies.get('active_grid_row');
        rowId = $('#gridProductTable tr[data-key=' + productId + ']');
        rowId.attr({style: "background-color: #ffffd5"});
        
        if (rowId.length === 1) {
            $([document.documentElement, document.body]).animate({
                scrollTop: rowId.offset().top
            }, 2000);
        }
    }
    
    key('up', function () {
        if (productId && rowId) {
            rowId = rowId.eq(0).prev();
            productId = rowId.data('key');
            Cookies.set('active_grid_row', productId);
            rows.removeAttr('style');
            rowId.attr({style: "background-color: #ffffd5"});
        } else {
            rowId = rows.last();
            productId = rowId.data('key');
            Cookies.set('active_grid_row', productId);
            rows.removeAttr('style');
            rowId.attr({style: "background-color: #ffffd5"});
        }
    });
    
    key('down', function () {
        if (productId && rowId) {
            rowId = rowId.eq(0).next();
            productId = rowId.data('key');
            Cookies.set('active_grid_row', productId);
            rows.removeAttr('style');
            rowId.attr({style: "background-color: #ffffd5"});
        } else {
            rowId = rows.first();
            productId = rowId.data('key');
            Cookies.set('active_grid_row', productId);
            rows.removeAttr('style');
            rowId.attr({style: "background-color: #ffffd5"});
        }
    });
    
    rows.on('click', function () {
        productId = $(this).data('key');
        rowId = $(this);
        Cookies.set('active_grid_row', productId);
        
        rows.removeAttr('style');
        $(this).attr({style: "background-color: #ffffd5"});
    });
    
    key('esc', function() {
        rows.removeAttr('style');
        productId = 0;
        rowId = 0;
        Cookies.remove('active_grid_row');
    });
    
    key('i', showInfoAlert);
    
    
    // --> ACTIONS <-- //
    
    key('a', function() {
        location.href = '/product/create';
    });
    
    key('c', function() {
        if (productId) {
            location.href = '/product/copy?id=' + productId;
        }
    });
    
    key('v', function() {
        if (productId) {
            location.href = '/product/view?id=' + productId;
        }
    });
    
    key('e', function() {
        if (productId) {
            location.href = '/product/update?id=' + productId;
        }
    });
    
    key('enter', function() {
        if (productId) {
            location.href = '/product/update?id=' + productId;
        }
    });
    
    key('d', function() {
        if (productId) {
            let isConfirmed = confirm('Вы действительно хотите удалить выделенный элемент?');
            if (true == isConfirmed) {
                Cookies.remove('active_grid_row');
                location.href = '/product/safe-delete?id=' + productId;
            }
        }
    });
    
    key('f', function() {
        if (productId) {
            location.href = '/product/duplicate?id=' + productId;
        }
    });
});
