'use strict';

$(function () {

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
                              //window.location = response.redirect_url;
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

  $('#validation-form').validate({
      rules: {
        name: {
            required: true,
        },
        total_marks: {
            required: true,
        },
        duration: {
            required: true,
        },
        break_between_pls_gd: {
          required: true,
        },
        no_student_in_gd: {
          required: true,
        },
      },
      messages: {
        name: {
            required: "Please enter name",
        },
        total_marks: {
            required: "Please enter marks",
        },
        duration: {
            required: "Please enter duration",
        },
        break_between_pls_gd: {
          required: "Please enter break time",
        },
        no_student_in_gd: {
          required: "Please enter number of student",
        },
      },
      errorElement: 'span',
      errorPlacement: function (error, element) {
          error.addClass('invalid-feedback');
          element.closest('.form-group').append(error);
      },
      highlight: function (element) {
          $(element).addClass('is-invalid');
      },
      unhighlight: function (element) {
          $(element).removeClass('is-invalid');
      }
  });

  // Get Form
  $(document).on('click', '.form-open', function () {
      var title = $(this).data('title'),
          ajaxFormUrl = $(this).data('action');
      $.ajax({
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          type: "GET",
          url: ajaxFormUrl,
          dataType: "json",
          beforeSend: function () {
              $('.modal[data-id="commonModal"] .modal-title').html(title);
              $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', true);
              $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
              $('.modal[data-id="commonModal"]').modal('show');
          },
          success: function (data) {
              if (data.error) {
                  toastr.error(data.error);
                  $('.modal[data-id="commonModal"]').modal('hide');
              } else {
                  $('.modal[data-id="commonModal"] form').attr('action', data.action);
                  $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', false);
                  $('.modal[data-id="commonModal"] .modal-body').html(data.html);
                  $('.modal[data-id="commonModal"]').modal('show');
                  loadModalSelect2();
                  loadDateTimePicker();
              }
          },
          error: function () {
              toastr.error("Something went wrong! Please try again");
          }
      });
  });

  $(document).on('click', '.form-delete', function(event) {
    event.preventDefault();

    var termText = $(this).data('title');
    var data = $(this).serialize();
    var action = $(this).data('action');

    Swal.fire({
        title: 'Are you sure you want to delete ' + termText + ' ?',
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
        if (result.isConfirmed) {
            $.ajax({
                url: action,
                data: data,
                type: 'POST',
                success: function(response) {
                    if (response.error) {
                        toastr.error(response.error);
                    } else {
                        loadDT(dt_ajax_table, config);
                        Swal.fire({
                            title: 'Deleted!',
                            text: response.success,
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