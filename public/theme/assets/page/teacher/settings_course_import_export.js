'use strict';

$(function () {
  loadSelect2();
  // validation
  $.validator.setDefaults({
    submitHandler: function(form){
      return true
    }
  });
  $('#validation-form').validate({
    rules: {
      title: {
        required: true,
      },
      academic_group_id: {
        required: true,
      },
      academic_struct_id: {
        required: true,
      },
      course_template_header_id: {
        required: true,
      }
    },
    messages: {
      title: {
        required: "Please enter a title for the course",
      },
      academic_group_id: {
        required: "Select atleast one group",
      },
      academic_struct_id: {
        required: "Select atleast one level",
      },
      course_template_header_id: {
        required: "Choose one template",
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

// Change Status
$('.change-status').on('click', function() {
  var thisObj = $(this);
  var id = $(this).data('id');
  var status = $(this).attr('data-inverse-status');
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
          $(thisObj).attr('data-inverse-status', (status=='n') ? 'y' : 'n');
          $(thisObj).html((status=='n') ? '<span class="badge bg-label-danger">Unpublished</span>' : '<span class="badge bg-label-success">Published</span>');
          toastr.success(response.success);
        }
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });
  }   
})

/*
let accountUserImage = document.getElementById('uploadedAvatar');
  const fileInput = document.querySelector('.account-file-input'),
    resetFileInput = document.querySelector('.account-image-reset');

  if (accountUserImage) {
    const resetImage = accountUserImage.src;
    fileInput.onchange = () => {
      if (fileInput.files[0]) {
        accountUserImage.src = window.URL.createObjectURL(fileInput.files[0]);
      }
    };
    resetFileInput.onclick = () => {
      fileInput.value = '';
      accountUserImage.src = resetImage;
    };
  }
*/


  $(document).on('change','input[name="have_theory_marks"]', function(e) {
		var have_theory_marks = $("input[name='have_theory_marks']:checked").val();
			"on" == have_theory_marks ? $("#theory_marks").attr("disabled", false).attr("required", true):$("#theory_marks").attr("disabled",true).val("").attr("required", false)
	});
  $(document).on('change','input[name="have_practical_marks"]', function(e) {
		var have_practical_marks = $("input[name='have_practical_marks']:checked").val();
			"on" == have_practical_marks ? $("#practical_marks").attr("disabled", false).attr("required", true):$("#practical_marks").attr("disabled",true).val("").attr("required", false)
	});
  $(document).on('change','input[name="have_viva_marks"]', function(e) {
		var have_viva_marks = $("input[name='have_viva_marks']:checked").val();
			"on" == have_viva_marks ? $("#viva_marks").attr("disabled", false).attr("required", true):$("#viva_marks").attr("disabled",true).val("").attr("required", false)
	});
  $(document).on('change','input[name="have_internal_marks"]', function(e) {
		var have_internal_marks = $("input[name='have_internal_marks']:checked").val();
			"on" == have_internal_marks ? $("#internal_marks").attr("disabled", false).attr("required", true):$("#internal_marks").attr("disabled",true).val("").attr("required", false)
	});

  $('#import_a_course').on('click', function() {
  /*  $('.terms-title').text('Import from terms');
    $('.course-title').text('Import to course');
    $('.checkbox-content').text('Import');

    $('.for-section').text('Import from section'); */


    $('.course-imp-title').text('Select to course section.');
    $('.terms-title').text('Import from terms');
    $('.course-title').text('Import to course');
    $('.checkbox-content').text('Import');
    $('.for-section').text('Import from section');
    $('#university_program_id_wrapper').css("display", "block");
    $('.all-content-msg').css("display", "block");

    $("#course_section_id").prop('selectedIndex', '-1');
    $("#university_program_id").prop('selectedIndex', '-1');
    $('#terms_id').empty();
    $('#course_id').empty();
    $('#section_id').empty();


    $('#import-export-button').text('Save and Import');
  });

  $('#export_this_course').on('click', function() {
  /*  $('.terms-title').text('Export from terms');
    $('.course-title').text('Export to course');
    $('.checkbox-content').text('Export');

    $('.for-section').text('Export from section');*/

    $('.course-imp-title').text('Select current course section.');
    $('.terms-title').text('Export from terms');
    $('.course-title').text('Export to course');
    $('.checkbox-content').text('Export');
    $('.for-section').text('Export to section');
    $('#university_program_id_wrapper').css("display", "none");
    $('.all-content-msg').css("display", "none");

    $('#course_id').empty();
    $('#section_id').empty();

    $('#import-export-button').text('Save and Export');

    select_course_for_export();
  });

function select_course_for_export()
{
      var newurl = $('#export_this_course').data('url');
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"post",
        url: newurl,
        dataType : "json",
        success:function(data){
          // $('.course_id').select2({
          //   data: data
          // });

          var select = $('#course_id');
          select.empty(); // Clear existing options

          select.append('<option value="">Select a Course</option>');

          // Append new options based on data received
          $.each(data, function(key, value) {
            select.append('<option value="' + value.id + '">' + value.title + '</option>');
          });

          // Initialize or update Select2 if used
          select.select2({
            // Your Select2 options here
          });
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          console.log(XMLHttpRequest);
        }
      });
}

// get term
$(function () {
  $(document).on('change', '#terms_id', function() {
    var terms_id = $(this).val();
    var university_program_id = $('#university_program_id').val();
    var newurl = $(this).data('url');
    var cur_course_id = $(this).data('cur_course_id');
    if(terms_id)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"post",
        url: newurl,
        dataType : "json",
        data: {terms_id:terms_id,university_program_id:university_program_id,cur_course_id:cur_course_id},
        success:function(data){
          // $('.course_id').select2({
          //   data: data
          // });

          var select = $('#course_id');
          select.empty(); // Clear existing options

          select.append('<option value="">Select a Course</option>');

          // Append new options based on data received
          $.each(data, function(key, value) {
            select.append('<option value="' + value.id + '">' + value.title + '</option>');
          });

          // Initialize or update Select2 if used
          select.select2({
            // Your Select2 options here
          });
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          console.log(XMLHttpRequest);
        }
      });
    }
    else
    {
      var select = $('#course_id');
          select.empty(); // Clear existing options
    }
    
  })
});

  // get courses by term
$(function () {
  $(document).on('change', '#university_program_id', function() {
    var university_program_id = $(this).val();
    var newurl = $(this).data('url');
    if(university_program_id)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"post",
        url: newurl,
        dataType : "json",
        data: {university_program_id:university_program_id},
        success:function(data){
          // $('.course_id').select2({
          //   data: data
          // });

           $('#course_id').empty();

          var select = $('#terms_id');
          select.empty(); // Clear existing options
          select.append('<option value="">Select a Terms</option>');
          // Append new options based on data received
          $.each(data, function(key, value) {
            select.append('<option value="' + value.term_id + '">' + value.term_name + '</option>');
          });

          // Initialize or update Select2 if used
          select.select2({
            // Your Select2 options here
          });
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          console.log(XMLHttpRequest);
        }
      });
    }
    else
    {
      var select = $('#terms_id');
          select.empty(); // Clear existing options
    }
    
  })
});


// get section
$(function () {
  $(document).on('change', '#course_id', function() {
    var course_id = $(this).val();
    var newurl = $(this).data('url');
    if(course_id)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"post",
        url: newurl,
        dataType : "json",
        data: {course_id:course_id},
        success:function(data){
          // $('.course_id').select2({
          //   data: data
          // });
          // alert(data.status);
          // alert(data.contain_seperation);

          if(data.status=='true')
          {
            if(data.contain_seperation=='n')
            {
              var select = $('#section_id');
              select.removeAttr('disabled');
              select.empty(); // Clear existing options
              select.append('<option value="">Select a Section</option>');
              // Append new options based on data received
              $.each(data.result, function(key, value) {
                select.append('<option value="' + value.section_id + '">' + value.name + '</option>');
              });
              // Initialize or update Select2 if used
              select.select2({
                // Your Select2 options here
              });
            }
            else
            {
              var select = $('#section_id');
              select.attr('disabled','disabled');
              select.empty(); // Clear existing options
              select.append('<option value="">Select a Section</option>');
              // Append new options based on data received
              $.each(data.result, function(key, value) {
                select.append('<option value="' + value.section_id + '">' + value.name + '</option>');
              });
              // Initialize or update Select2 if used
              select.select2({
                // Your Select2 options here
              });
            }
          }
          else
          {
            var select = $('#section_id');
            select.empty();
            //select.attr('disabled','disabled');
          }
          



        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          console.log(XMLHttpRequest);
        }
      });
    }
    else
    {
      var select = $('#section_id');
          select.empty(); // Clear existing options
    }
    
  })
});