'use strict';

$(function () {
  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 300);

  loadSelect2();

  $.validator.setDefaults({
    submitHandler: function(form){
      var data = $(form).serialize();
      window.location.href = $(form).attr('action')+'?'+data;
    }
  });
  $('#validation-form').validate({
    rules: {
      program_id: {
        required: true,
      },
      term_id: {
        required: true,
      },
    },
    messages: {
      program_id: {
        required: "Please select a program",
      },
      term_id: {
        required: "Please select a term",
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

  if($('#program_id').val()) {
    $('#program_id').change()
  } else if($('#term_id').val()) {
    $('#term_id').change()
  }

  $('#gd_is_percentage').on('click', function(e) {
    var is_percentage = $(this).is(':checked') ? 1 : 0;
    var baseUrl = $(this).data('url');
    var urlParams = new URLSearchParams(window.location.search);
    
    urlParams.set('percent', is_percentage ? 'yes' : 'no');
    
    // Preserve existing parameters if they're in the URL
    // If not in URL, get from select elements
    if (!urlParams.has('term_id')) {
      var term_id = $('#term_id').val();
      if (term_id) urlParams.set('term_id', term_id);
    }
    
    if (!urlParams.has('university_program_id')) {
      var university_program_id = $('#university_program_id').val();
      if (university_program_id) urlParams.set('university_program_id', university_program_id);
    }
    
    if (!urlParams.has('course_id')) {
      var course_id = $('#course_id').val();
      if (course_id) urlParams.set('course_id', course_id);
    }
    
    window.location.href = baseUrl + '?' + urlParams.toString();
  });


  $(document).on('click', '.side_modal_open', function() {
    //var title = $(this).data('title'),
    var ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      dataType : "json",
      beforeSend:function(){         
        $('.side_modal[data-id="common_sideModal"]').offcanvas('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.side_modal[data-id="common_sideModal"]').offcanvas('hide');
        } else {
          $('.side_modal[data-id="common_sideModal"] .side_modal_body').html(data.html);
          $('.side_modal[data-id="common_sideModal"]').offcanvas('show');          
        }
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })

});