'use strict';
$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
  }
});

//Datatable
$(function () {
  var dt_basic_table = $('.datatables-basic'),
  dt_basic;


  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);

  loadSelect2();

  $(document).on('change', '#section_id', function() {
    const sectionId = $(this).val();
    const currentUrl = window.location.href;
    
    const url = new URL(currentUrl);
    
    url.searchParams.delete('section_id');
    
    if (sectionId) {
        url.searchParams.append('section_id', sectionId);
    }
    
    window.location.href = url.toString();
  });
  
  function selectFirstSection() {
    const sectionSelect = $('#section_id');
    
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

  $(document).on('click', '.side_modal_open', function() {
  //var title = $(this).data('title'),
  var ajaxFormUrl = $(this).data('action');
  let rubricId = $(this).data('rubric-id');
  let markingSchemeId = $(this).data('marking-scheme-id');
  let courseTitle = $(this).data('course-title');
  let customName = $(this).data('custom-name');
  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"get",
    url: ajaxFormUrl,
    data: {
        rubric_id: rubricId,
        tran_gc_marking_scheme_id: markingSchemeId,
        course_title: courseTitle,
        custom_name: customName,
    },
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

$('.rubric-score-select').on('change', function () {
    const select = $(this);
    const selected = select.find('option:selected');
    const studentId = select.data('student-id');
    const rubricId = select.data('rubric-id');
    const indicatorId = selected.data('indicator-id');

    select.prop('disabled', true);

    $.ajax({
        url: ajaxUrl,
        type: 'POST',
        data: {
            student_id: studentId,
            rubric_id: rubricId,
            gc_marking_scheme_custom_marks_indicators_id: indicatorId
        },
        success: function (response) {
            console.log(response);
            select.prop('disabled', false);
        },
        error: function (xhr) {
            console.error(xhr.responseText);
            alert('Failed to save score');
            select.prop('disabled', false);
        }
    });
});

// Submit validation for "final submit" button
$('#rubric-final-submit-form .btn.btn-primary').on('click', function (e) {
  e.preventDefault();

  let isValid = true;
  $('.rubric-score-select').each(function () {
    if (!$(this).val()) {
      isValid = false;
      return false; // break loop
    }
  });

  if (!isValid) {
    Swal.fire({
      title: 'Warning!',
      text: 'You cannot submit without giving all the marks for the students.',
      icon: 'warning',
      confirmButtonText: 'OK',
      customClass: {
        confirmButton: 'btn btn-primary'
      },
      buttonsStyling: false
    });
    return;
  }

  // All selects are filled — stay on page and show a success message (you can change this later)
  Swal.fire({
    title: 'Success!',
    text: 'All students are marked.',
    icon: 'success',
    confirmButtonText: 'OK',
    customClass: {
      confirmButton: 'btn btn-primary'
    },
    buttonsStyling: false
  });
});




});