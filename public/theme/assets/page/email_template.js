'use strict';

//Datatable
window.onload = (function () {

  loadSelect2();

  $('select[name="template_id"]').on('change', function(e) {
    $('.button-save-email').prop('disabled', false);
    var email_template_code = $(this).val();
    getEditor(email_template_code);
  });

  function getEditor(email_template_code) {
    $.ajax({
      url: route_edit_form,
      method: 'POST',
      data: {
        email_template_code: email_template_code,
      },
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      dataType:'json',
      success: function (result) {
        

        $('#email_template_form').html(result.html);

        if (CKEDITOR.instances['body']) {
                CKEDITOR.instances['body'].destroy(true);
            }
            CKEDITOR.replace('body');

        // if(result.success == true)
        // {
        //   exam_configuration_container.html(result.html);
        //   initConfigurationJS();
        //   offlinehideShow();
        // }
        // else
        // {
        //   exam_configuration_container.html('');
        // }
        // when call is sucessfull
      },
      error: function (err) {
      // check the err for error details
      },
      complete:function(){
        //loadTooltip();
      }
    }); // ajax call closing
  }

  $('#validation-form').validate({
    ignore: [],
    rules: {
      subject: {
        required: true,
      },
      body: {
        required: function () {
                return CKEDITOR.instances.body.getData().trim() === '';
        }
      },
      template_id: {
        required: true,
      }
    },
    messages: {
      subject: {
        required: "Please enter subject",
      },
      body: {
        required: "Please enter description",
      },
      template_id: {
        required: "Please select template"
      }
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
    },
    submitHandler: function(form, event) {
      event.preventDefault();
        // Sync all CKEditor instances
        for (let instance in CKEDITOR.instances) {
          CKEDITOR.instances[instance].updateElement();
        }
        $.ajax({
          url: route_update_form,
          method: 'POST',
          data: $(form).serialize(),
          success: function(response) {
              if(response.errors) {
                $('.button-save-email').prop('disabled', false);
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
                $('.button-save-email').prop('disabled', false);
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
          error: function(error) {
              console.error('Error:', error);
          }
        });
    }
  });


});