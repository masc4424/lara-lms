'use strict';

$(function () {
  $(document).on('click', '#add-medical-incident', function(e) {
    e.preventDefault();

    $.ajax({
      url: addRow,
      type: 'GET',
      beforeSend: function() {
        $('#add-medical-incident').prop('disabled', true);
      },
      success: function(response) {
        $('#medical-incident-container').append(response.html);
        $('#add-medical-incident').prop('disabled', false);
      },
      error: function() {
        $('#medical-incident-container').append('<div class="text-danger">Failed to load.</div>');
        $('#add-medical-incident').prop('disabled', false);
      }
    });
  });
});
