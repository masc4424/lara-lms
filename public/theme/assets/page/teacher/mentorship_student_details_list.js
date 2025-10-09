'use strict';
loadDatePicker();
$(function () {

  // validator init
  var validator = $('#validation-form').validate({
    rules: {
      agenda_desc: { required: true },
      notes: { required: true }
    },
    messages: {
      agenda_desc: { required: "Please write a description" },
      notes: { required: "Please write a solution" }
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group, .col-md-6').append(error);
    },
    highlight: function (element) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element) {
      $(element).removeClass('is-invalid');
    },
    ignore: []
  });

  $('#add-medical-incident').on('click', function () {
    $.ajax({
      url: incidentRow,
      method: 'GET',
      dataType: 'json', 
      success: function (response) {
        $('#medical-incident-container').append(response.html); 
        loadDatePicker();
      },
      error: function () {
        alert('Unable to add');
      }
    });
  });

  // Remove medical incident
  $(document).on('click', '.remove-medical-incident', function (e) {
    e.preventDefault();
    var $row = $(this).closest('.medical-incident-item');

    // $row.find('.explain-field').rules('remove');
    // $row.find('.date-field').rules('remove');

    $row.remove();
  });

});
