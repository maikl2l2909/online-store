key('ctrl+m', function(){    // текст с новой строки после "."
        let productDescription = $('#product-description'),
            productDescriptionText = productDescription.val(),
            arrStr = productDescriptionText.split('.'),
            newProductDescriptionText = '';
        for (let i = 0; i < arrStr.length - 1; i++ )
        {
            newProductDescriptionText += arrStr[i].trim() + '.\r\n';
        }
        productDescription.val(newProductDescriptionText);
});