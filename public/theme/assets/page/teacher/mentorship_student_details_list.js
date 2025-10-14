'use strict';
loadDatePicker();
var totalIncidents = $('.medical-incident-item').length;
const validator = $('#validation-form').validate({
  rules: {
    agenda_desc: {
      required: true
    },
    notes: {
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
  ignore: [],
  submitHandler: function (form, event) {
    event.preventDefault(); // stop browser refresh

    // Optional: do your AJAX submit or logic here
    console.log("Form is valid — you can now handle AJAX submission.");

    // Example: serialize and post data
    $.ajax({
      url: $(form).attr('action'),
      method: $(form).attr('method') || 'POST',
      data: $(form).serialize(),
      success: function (response) {
        alert('Form submitted successfully!');
      },
      error: function () {
        alert('Something went wrong.');
      }
    });
  }
});

function validateDynamicFields() {
  $('.medical-incident-item').each(function(index1, element) {
    var index = $(element).data('key');
    // Select fields inside this incident item
    let descField = $(element).find('textarea[name^="medical_incidents[desc]['+index+']"]');
    let dateField = $(element).find('input[name^="medical_incidents[date]['+index+']"]');

    // Dynamically add validation rules if not already added
    if (!descField.hasClass('validated')) {
      descField.rules('add', {
        required: true,
        messages: { required: "Please explain the medical incident" }
      });
      descField.addClass('validated');
    }

    if (!dateField.hasClass('validated')) {
      dateField.rules('add', {
        required: true,
        messages: { required: "Please select an incident date" }
      });
      dateField.addClass('validated');
    }

    // Trigger validation check on these fields
    validator.element(descField);
    validator.element(dateField);
  });
}

validateDynamicFields();


$(function () {
  $('#add-medical-incident').on('click', function () {
    $.ajax({
      url: incidentRow+'?index=' + totalIncidents,
      method: 'GET',
      dataType: 'json',
      success: function (response) {
        const $newItem = $(response.html);
        $('#medical-incident-container').append($newItem);
        loadDatePicker();
        validateDynamicFields();
        totalIncidents++;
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