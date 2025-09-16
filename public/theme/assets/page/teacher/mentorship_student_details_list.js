'use strict';

$(function () {
  var today = new Date().toISOString().split('T')[0];
  var incidentIndex = 0;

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

  // Add medical incident
  $(document).on('click', '#add-medical-incident', function (e) {
    e.preventDefault();

    var html = `
      <div class="row medical-incident-item mb-3">
        <div class="col-md-6 form-group">
          <label class="form-label">Explain Medical Incident</label>
          <textarea name="medical_incidents[explain][${incidentIndex}]" class="form-control explain-field" rows="2" placeholder="Write description"></textarea>
        </div>
        <div class="col-md-6 form-group">
          <label class="form-label">Incident Date</label>
          <input type="date" name="medical_incidents[date][${incidentIndex}]" class="form-control date-field" max="${today}" />
        </div>
        <div class="col-12 mt-2">
          <button type="button" class="btn btn-sm btn-outline-danger remove-medical-incident">
            Remove
          </button>
        </div>
      </div>
    `;

    var $row = $(html);
    $('#medical-incident-container').append($row);

    // Attach rules
    $row.find('.explain-field').rules('add', {
      required: true,
      messages: { required: "Please explain the medical incident" }
    });

    $row.find('.date-field').rules('add', {
      required: true,
      date: true,
      messages: {
        required: "Please select the incident date",
        date: "Please enter a valid date"
      }
    });

    incidentIndex++;
  });

  // Remove medical incident
  $(document).on('click', '.remove-medical-incident', function (e) {
    e.preventDefault();
    var $row = $(this).closest('.medical-incident-item');

    // Remove rules before removing DOM
    $row.find('.explain-field').rules('remove');
    $row.find('.date-field').rules('remove');

    $row.remove();
  });

  // set max attribute for all date inputs
  $('input[type="date"]').attr('max', today);
});
