'use strict';

//Datatable
window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';
  var ajaxUrl = $(dt_ajax_table).data('ajax-url');

  if (dt_ajax_table.length>0) {
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search course here",
      },
      columns: [
         { data: 'code', name: 'code', width: '25%' },
        { data: 'course_name', name: 'course_name', width: '25%' },
        // { data: 'marking_submit_status', name: 'marking_submit_status', width: '30%' }, 
        { data: 'action', name: 'action', width: '20%' },
      ],
      columnDefs: [],
      order: []
    };
    loadDT(dt_ajax_table, config);
  }
  if($('#program_id').val()) {
    $('#program_id').change()
  } else if($('#term_id').val()) {
    $('#term_id').change()
  }

  $(document).on('click', '#search', function() {
    config.data = {
      term_id: $('#term_id').val(),
      university_program_id : $('#university_program_id').val(),
      program_id: $('#university_program_id').val(),
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });
  

  // Change Status
  $(document).on('click', '.change-status', function() {
    var id = $(this).data('id');
    var status = $(this).data('inverse-status');
    var ajaxUpdateStatusUrl = $(this).data('action');
    if(id && status)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"post",
        url: ajaxUpdateStatusUrl,
        dataType : "json",
        data: {id:id,status:status},
        success:function(response){
          if(response.error) {
            toastr.error(response.error);
          } else { 
            toastr.success(response.success);
            loadDT(dt_ajax_table, config);
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }   
  })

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

  // validation
  $.validator.setDefaults({
    submitHandler: function(form){
      var data = $(form).serialize();
      $.ajax({
        url: $(form).attr('action'),
        data: data,
        type: 'POST',
        success: function(response) {
          $('.modal[data-id="commonModal"]').modal('hide');
          if(response.errors) {
            Swal.fire({
              title: 'Warning',
              html:  ajaxError(response.errors),
              icon: 'warning',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            });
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
  $('#validation-form').validate({
    rules: {
      title: {
        required: true,
      },
      publish_on: {
        required: true,
      },
    },
    messages: {
      title: {
        required: "Please enter title",
      },
      publish_on: {
        required: "Please choose publish date",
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

  $(document).on('click', '#search', function() {
    config.data = {

      term_id: $('#term_id').val(),
      university_program_id: $('#university_program_id').val(),
      semester_id: $('#semester_id').val(),
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });

  $(document).on('click', '.marks-submit-btn', function () {
      const courseId = $(this).data('course-id');

      Swal.fire({
          title: 'Are you sure?',
          text: 'You want to submit the final marks for this course?',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Yes',
      }).then((result) => {
          if (result.isConfirmed) {
              $.ajax({
                  url: markSubmit,
                  method: 'POST',
                  data: {
                      _token: $('meta[name="csrf-token"]').attr('content'),
                      course_id: courseId,
                  },
                  success: function (response) {
                      Swal.fire('Success!', response.message, 'success');
                      loadDT(dt_ajax_table, config);
                  },
                  error: function (xhr) {
                      Swal.fire('Error!', 'Something went wrong.', 'error');
                  }
              });
          }
      });
  });


});