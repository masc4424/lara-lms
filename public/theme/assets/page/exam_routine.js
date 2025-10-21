'use strict';

  loadSelect2();
  loadDatePicker();
  loadTimePicker();
  $(function () {

    $('#clearTime').on('click', function() {
      const fp = $('#start_time')[0]._flatpickr;
      if (fp) fp.clear();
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
                loadDT(dt_ajax_table, config);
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