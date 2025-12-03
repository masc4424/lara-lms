
'use strict';

$(function () {
    loadTimePicker();
    $('#add-slot').on('click', function () {
        $.ajax({
        url: createSlot,
        method: 'GET',
        success: function (response) {
            $('#evaluation-container').append(response);
            loadTimePicker();
        },
        error: function () {
            alert('Unable to add');
        }
        });
    });
    $(document).on('click', '.remove-row', function () {
        $(this).closest('.card').remove();
    });




});