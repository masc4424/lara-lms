'use strict';
initCkeditor('answer');
$(function () {
  // on key up from input field
  $('input.dt-input').on('keyup', function () {
    filterColumn($(this).attr('data-column'), $(this).val());
  });

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);

  loadSelect2();
  loadDatePicker();
  loadTimePicker();

  // validation
  $.validator.setDefaults({
    submitHandler: function(form){
      return true;
    }
  });
  $('#validation-form').validate({
    rules: {
      term_id: {
        required: true,
      },
      program_id: {
        required: true,
      },
      course_id: {
        required: true,
      },
      instructor_id: {
        required: true,
      },
      class_mode: {
        required: true,
      },
      start_date: {
        required: true,
      },
      begin_at: {
        required: true,
      },
      duration: {
        required: true
      }
    },
    messages: {
      term_id: {
        required: "Please choose a Term",
      },
      program_id: {
        required: "Please choose a program",
      },
      course_id: {
        required: "Please choose a course",
      },
      section_id: {
        required: "Please choose atleast one section",
      },
      instructor_id: {
        required: "Please choose one teacher",
      },
      class_mode: {
        required: "Please choose a class mode (online/offline)",
      },
      start_date: {
        required: "Please enter start date",
      },
      begin_at: {
        required: "Please enter start time",
      },
      duration: {
        required: "Please enter duration",
      },
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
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