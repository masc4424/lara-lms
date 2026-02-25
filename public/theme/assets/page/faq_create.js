'use strict';

//Datatable
$(function () {
  
   // validation
  $.validator.setDefaults({
    submitHandler: function(form){
      //var data = $(form).serialize();

      for(var instanceName in CKEDITOR.instances) {
        CKEDITOR.instances[ instanceName ].updateElement();
      }
      var formData = new FormData(document.getElementById("validation-form"));


      $.ajax({
        url: $(form).attr('action'),
        data: formData,
        processData: false,
        contentType: false,
        type: 'POST',
        dataType : "json",
        beforeSend:function() {
          $(form).find('button[type="submit"]').html('<span class="spinner-grow me-1" role="status" aria-hidden="true"></span> Submitting...')
        },
        success: function(response) {
         // $('.modal[data-id="commonModal"]').modal('hide');
          if(response.error) {
           // toastr.error(response.error);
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
            //loadDT(dt_ajax_table, config);
            Swal.fire({
              title: response.success,
              text:  response.success_details,
              icon: 'success',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            }).then((result) => {

    // Redirect to your desired URL
    window.location.href = response.returnurl;
  
});
          }
           
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        },
        complete: function() {
          $(form).find('button[type="submit"]').html('Submit');
        }
      });
    }
  });

  $.validator.addMethod("notEmptyOrSpaces", function(value, element) {
    return $.trim(value).length > 0;
  }, "This field is required.");

  $('#validation-form').validate({
    rules: {
      question_category: {
        required: true,
      },
      question: {
        required: true,
        notEmptyOrSpaces: true 
      }
    },
    messages: {
      question_category: {
        required: "Please select Question Category",
      },
      question: {
        required: "Please enter Question",
        notEmptyOrSpaces: "Question cannot be only spaces"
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
    }
  });

});