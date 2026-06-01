let ShipperAssignmentCheckbox = $('input[name="UserForm[roles][]"][value="shipper"]');
let VendorDropDownList = $('select[name="UserForm[vendor_id]"]');
let ShipperAssignmentContainer = $('.ShipperAssignmentContainer');

ShipperAssignmentCheckbox.on('change', function () {
    ShipperAssignmentContainer.css('display', $(this).is(':checked') ? 'block' : 'none');
});

VendorDropDownList.on('change', function () {
    if ($(this).val() == 0) {
        ShipperAssignmentCheckbox.prop('checked', false);
        ShipperAssignmentContainer.css('display', 'none');
    }
});
