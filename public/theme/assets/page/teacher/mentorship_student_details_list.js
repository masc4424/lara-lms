'use strict';
loadDatePicker();

$('#validation-form').validate({
  rules: {
    agenda_desc: {
      required: true
    },
    notes: {
      required: true
    },
    'medical_incidents[desc][]': {
      required: true
    },
    'medical_incidents[date][]': {
      required: true
    }
  },
  messages: {
    agenda_desc: {
      required: "Please write a description"
    },
    notes: {
      required: "Please write a solution"
    },
    'medical_incidents[desc][]': {
      required: "Please explain the medical incident"
    },
    'medical_incidents[date][]': {
      required: "Please select an incident date"
    }
  },
  errorElement: 'span',
  errorPlacement: function (error, element) {
    error.addClass('invalid-feedback');
    element.closest('.form-group, .col-md-6').append(error);
  },
  highlight: function (element, errorClass, validClass) {
    $(element).addClass('is-invalid');
  },
  unhighlight: function (element, errorClass, validClass) {
    $(element).removeClass('is-invalid');
  },
  ignore: []
});

$(function () {
  $('#add-medical-incident').on('click', function () {
    $.ajax({
      url: incidentRow,
      method: 'GET',
      dataType: 'json',
      success: function (response) {
        $('#medical-incident-container').append(response.html);
        loadDatePicker();
        // Revalidate form to include new fields
        $('#validation-form').validate().element('#medical-incident-container');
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
    $row.remove();
    // Revalidate form after removing
    $('#validation-form').validate().resetForm();
  });
});