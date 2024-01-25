'use strict';

var exam_configuration_container = $("#exam_configuration");
$(function () {
  loadSelect2();
	loadDateTimePicker();
	loadDateTimePickerDisablePreviousDay();
	initCkeditor('lebel_txt',110);
	// validation
  $.validator.setDefaults({
    submitHandler: function(form){
      for(var instanceName in CKEDITOR.instances) {
        CKEDITOR.instances[ instanceName ].updateElement();
      }
      var data = $(form).serialize();
      $.ajax({
        url: $(form).attr('action'),
        data: data,
        type: 'POST',
        success: function(response) {
          console.log(response.next_url);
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
            Swal.fire({
              title: response.success,
              text:  response.success_details,
              icon: 'success',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            }).then(function (result) {
              console.log(response.next_url);
      				if (result.value) {
      					window.location.href=response.next_url;
      				}
      			});
          }
        },
        complete: function() {
            $(form).find('button[type="submit"]').prop('disabled',false);
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
          $(form).find('button[type="submit"]').prop('disabled',false);
        }
      });
    }
  });
  $('#validation-form').validate({
    rules: {
      // sl_no: {
      //   required: true,
      // },
    },
    messages: {
      // sl_no: {
      //   required: "Please enter Question Serial No.",
      // },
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




