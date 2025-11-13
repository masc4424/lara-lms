'use strict';

//Datatable
window.onload = (function () {
  var dt_basic_table = $('.datatables-basic'),
  dt_basic;


  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);

  loadSelect2();

  // $(document).on('change', '#section_id', function() {
  //   const sectionId = $(this).val();
  //   const currentUrl = window.location.href;
    
  //   const url = new URL(currentUrl);
    
  //   url.searchParams.delete('section_id');
    
  //   if (sectionId) {
  //       url.searchParams.append('section_id', sectionId);
  //   }
    
  //   window.location.href = url.toString();
  // });
  
  // function selectFirstSection() {
  //   const sectionSelect = $('#section_id');
    
  //   if (!sectionSelect.val()) {
  //     const firstOptionWithValue = sectionSelect.find('option[value!=""]').first();
      
  //     if (firstOptionWithValue.length) {
  //       sectionSelect.val(firstOptionWithValue.val());
        
  //       if ($.fn.select2) {
  //         sectionSelect.trigger('change.select2');
  //       }
        
  //       sectionSelect.trigger('change');
  //     }
  //   }
  // }

  $(document).on('change', '#course_section', function(e) {
    var sectionRedirectUrl = $(this).val();
    if (sectionRedirectUrl) {
        window.location.href = sectionRedirectUrl; // Redirects to the selected route
    }
});
function selectFirstSection() {
    const sectionSelect = $('#course_section');
    if (!sectionSelect.val()) {
        const firstOptionWithValue = sectionSelect.find('option[value!=""]').first();
        if (firstOptionWithValue.length) {
            sectionSelect.val(firstOptionWithValue.val());
            if ($.fn.select2) {
                sectionSelect.trigger('change.select2');
            }
            sectionSelect.trigger('change');
        }
    }
}

// Initialize on document ready
$(document).ready(function() {
    // Auto-select first section if none is selected
    selectFirstSection();
    
    // Initialize select2 if available
    if ($.fn.select2) {
        $('#course_section').select2({
            placeholder: "Select a section",
            allowClear: false
        });
    }
});
  
  setTimeout(selectFirstSection, 300);


    $.validator.setDefaults({
    submitHandler: function(form){
      var data = $(form).serialize();
      $.ajax({
        url: $(form).attr('action'),
        data: data,
        type: 'POST',
        success: function(response) {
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
            }).then(function() {
              if(response.success)
              {
                window.location = response.redirect_url;
              }
              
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
      
    },
    messages: {
      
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