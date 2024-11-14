'use strict';

// Function to load Select2 and DateTime Picker
$(function () {
    loadSelect2();
    loadDateTimePicker();

    // Handle adding new schedule entry
    $('#addScheduleButton').on('click', function() {
        let newSchedule = `
            <div class="border border-label-light mb-3 mt-3 px-3 rounded-3 border-3 schedule-entry">
                <div class="row">
                    <i class="d-flex justify-content-end mt-2 ti ti-x remove-schedule" style="cursor:pointer";></i>
                    
                    <div class="col-md-6">
                        <div class="col mb-3">
                            <div class="form-group">
                                <label class="form-label" for="start_on">Start Date and Time</label>
                                <div class="input-group has-end-datetimepicker datetimepicker datepicker-disable-past" id="datepickerStart">
                                    <input type="text" name="start_on[]" class="form-control datepicker" placeholder="00:00" autocomplete="off" data-input required>
                                    <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="col mb-3">
                            <div class="form-group">
                                <label class="form-label" for="end_at">End Date and Time</label>
                                <div class="input-group has-end-datetimepicker datetimepicker datepicker-disable-past" id="datepickerEnd">
                                    <input type="text" name="end_at[]" class="form-control datepicker" placeholder="00:00" autocomplete="off" data-input required>
                                    <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>      
                </div>
            </div>
        `;

        // Append the new schedule entry to the container
        $('#scheduleContainer').append(newSchedule);
        
        // Reinitialize DateTime Pickers for the new fields
        loadDateTimePicker();
    });

    // Handle removing a schedule entry
    $(document).on('click', '.remove-schedule', function() {
        $(this).closest('.schedule-entry').remove();
    });

    // Your existing form submission logic
    $('#panelForm').on('submit', function(e) {
        e.preventDefault();
        let form = $(this);

        $.ajax({
            type: 'POST',
            url: form.attr('action'),
            data: form.serialize(),
            success: function(response) {
                if(response.redirect_url) {
                    window.location.href = response.redirect_url;
                } else {
                    alert('An error occurred. Please try again.');
                }
            },
            error: function(xhr) {
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    let errors = xhr.responseJSON.errors;
                    alert('There were errors in your submission: ' + Object.values(errors).join(', '));
                } else {
                    alert('An unexpected error occurred. Please try again later.');
                }
            }
        });
    });

    // Validation
    $.validator.setDefaults({
      submitHandler: function (form) {
          var data = $(form).serialize();
          $.ajax({
              url: $(form).attr('action'),
              data: data,
              type: 'POST',
              success: function (response) {
                  $('.modal[data-id="commonModal"]').modal('hide');
                  if (response.error) {
                      toastr.error(response.error);
                  } else {
                      loadDT(dt_ajax_table, config);
                      Swal.fire({
                          title: response.success,
                          text: response.success_details,
                          icon: 'success',
                          customClass: {
                              confirmButton: 'btn btn-primary'
                          },
                          buttonsStyling: false
                      }).then(function () {
                          if (response.success) {
                              $('#slot-empty').addClass('d-none');
                              $('#slottable-div').removeClass('d-none');
                              window.location = response.redirect_url;
                          }
                      });
                  }
              },
              error: function () {
                  toastr.error("Something went wrong! Please try again");
              }
          });
      }
    });

    $(document).on('submit', '.form-delete', function(event) {
      event.preventDefault();
      var termText = $(this).data('title'),
          data = $(this).serialize(),
          action = $(this).attr('action');
      Swal.fire({
        title: 'Are you sure you want to delete '+termText+' ?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes',
        cancelButtonText: 'No',
        customClass: {
          confirmButton: 'btn btn-primary me-3',
          cancelButton: 'btn btn-label-secondary'
        },
        buttonsStyling: false
      }).then(function (result) {
        if (result.value) {
          $.ajax({
            url: action,
            data: data,
            type: 'POST',
            success: function(response) {
              if(response.error) {
                toastr.error(response.error);
              } else {
                window.location.href = response.redirect_url;
                //loadDT(dt_ajax_table, config);
                Swal.fire({
                  title: response.success,
                  text:  response.success_details,
                  icon: 'success',
                  customClass: {
                    confirmButton: 'btn btn-primary'
                  },
                  buttonsStyling: false
                }); 
              }
            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
              toastr.error("Something went wrong! Please try again");
            }
          });
        }
      });    
    });
});
