var favButton = $('button[name="add-to-favorites"]');
var addAction = 'add-favorite';
var deleteAction = 'delete-favorite';

function favHandler(userId, productId, favAction)
{
    return $.ajax({
        url: '/favorite-ajax/' + favAction,
        type: 'POST',
        dataType: 'json',
        data: {
            user_id: userId,
            product_id: productId
        }
    });
}

favButton.on('click', function (e)
{
    e.preventDefault();
    
    // добавление закладки
    if ($(this).data('action') === addAction) {
        favHandler(
            $(this).data('user_id'),
            $(this).data('product_id'),
            addAction
        );
        
        var iconButton = '<i class="material-icons mdc-button__icon" aria-hidden="true">favorite</i>';
        var textButton = $(this).data('translate-delete');
        favButton.html(iconButton + ' ' + textButton);
        
        $(this).data('action', deleteAction);
        
    // удаление закладки
    } else if ($(this).data('action') === deleteAction) {
        favHandler(
            $(this).data('user_id'),
            $(this).data('product_id'),
            deleteAction
        );

        var iconButton = '<i class="material-icons mdc-button__icon" aria-hidden="true">favorite_border</i>';
        var textButton = $(this).data('translate-add');
        favButton.html(iconButton + ' ' + textButton);
        
        $(this).data('action', addAction);
    }
});
