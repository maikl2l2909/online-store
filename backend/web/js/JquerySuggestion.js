$(function () {
    let addressSelector = $('input[name="address"]');
    let startedLength = addressSelector.val().length;
    
    addressSelector.suggestions({
        token: "42c8b32c968b005a225e057f6ceadf0dc2197b8b",
        type: "ADDRESS",
        onSelect: function() {
            let changedLength = $(this).val().length;
            
            if (startedLength !== changedLength) {
                updateOrderAttribute($(this));
            }
        }
    });
});
