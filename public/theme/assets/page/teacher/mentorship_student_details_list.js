'use strict';
loadDatePicker();
var incidentCounter = 0;

$(function () {
  // Add medical incident
  $(document).on('click', '#add-medical-incident', function(e) {
    e.preventDefault();

    var html = `
      <div class="row medical-incident-item mb-3">
        <div class="col-md-6">
          <label class="form-label">Explain Medical Incident</label>
          <textarea name="medical_incidents[explain][]" class="form-control" rows="2" placeholder="Write description"></textarea>
        </div>
        <div class="col-md-6">
          <label class="form-label">Incident Date</label>
          <div class="input-group datepicker-disable-future">
            <input type="text" id="medical_incidents[date][]" class="form-control" placeholder="DD-MM-YYYY" name="medical_incidents[date][]"/>
            <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
          </div>
        </div>
        <div class="col-12 mt-2">
          <button type="button" class="btn btn-sm btn-outline-danger remove-medical-incident">
            Remove
          </button>
        </div>
      </div>
    `;
    
    $('#medical-incident-container').append(html);
    incidentCounter++;
  });

  // Remove medical incident
  $(document).on('click', '.remove-medical-incident', function(e) {
    e.preventDefault();
    $(this).closest('.medical-incident-item').remove();
  });
});