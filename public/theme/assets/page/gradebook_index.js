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

  // $('#gd_is_percentage').on('click', function(e){
  //   var is_percentage = $(this).val();
  //   var url = $(this).data('url');
  //   console.log(is_percentage);
  //   var is_percentage = $(this).is(':checked') ? 1 : 0;
  //   var url = $(this).data('url');
  //   console.log(url);

  //   if (is_percentage) {
  //       window.location.href = url+'?percent=yes';
  //   } else {
  //       window.location.href = url+'?percent=no';
  //   }

  // });

  $('#gd_is_percentage').on('click', function(e) {
    var is_percentage = $(this).is(':checked') ? 1 : 0;
    var baseUrl = $(this).data('url');
    
    // Get current URL parameters
    var urlParams = new URLSearchParams(window.location.search);
    
    // Update or add the percentage parameter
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
    
    // Create final URL
    window.location.href = baseUrl + '?' + urlParams.toString();
});

});