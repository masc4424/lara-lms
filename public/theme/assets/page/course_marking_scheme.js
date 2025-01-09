'use strict';

//Datatable
$(function () {
 

  $(document).on('change', '#gc_marking_scheme_header_id', function() {
    var id = $(this).val();
    var course_id = $(this).data('id');
    var ajaxUrl = $(this).data('action');
    if(id)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"post",
        url: ajaxUrl,
        dataType : "json",
        data: {id:id,course_id:course_id},
        success:function(response){
          console.log(response);
          if(response.success){
            $('.c_m_s').html(response.html);
          } 
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }   
  })

  $(document).on('click', '.save-marking-scheme', function (e) {
    e.preventDefault();
    console.log("Button clicked");
    
    const ajaxUrl = $(this).data('action');
    const courseId = $(this).data('id');
    const markingScheme = $('#gc_marking_scheme_header_id').val();

    console.log('ajaxUrl:', ajaxUrl);
    console.log('courseId:', courseId);
    console.log('markingScheme:' ,markingScheme);

    $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "POST",
        url: ajaxUrl,
        dataType: "json",
        data: {
            gc_marking_scheme_header_id: markingScheme,
            course_id: courseId
        },
        beforeSend: function() {
          console.log('Request Data:', {
              url: ajaxUrl,
              markingScheme: markingScheme,
              courseId: courseId
          });
        },
        success:function(response){
          console.log('Response:', response);
          if(response.error) {
            toastr.error(response.error);
          } else { 
            toastr.success(response.success);
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
      },      
    });
  })

  


  // Add this JavaScript code to course_marking_scheme.js
  // Handle save button click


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
      for(var instanceName in CKEDITOR.instances) {
        CKEDITOR.instances[ instanceName ].updateElement();
      }
      $.ajax({
        url: $(form).attr('action'),
        data: $(form).serialize(),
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
});

  


