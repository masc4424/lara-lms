'use strict';

$(function () {
  loadSelect2();
  for(var i=0; i<sectionRow; i++)
  {
    validateForm(i);
  }
});




$(document).on('click', '.form-section', function() {
  sectionRow = sectionRow+1;
  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"post",
    url: ajaxCreateSectionUrl,
    data: {row:sectionRow},
    success:function(response){
      if(response.error) {
        toastr.error(response.error);
      } else {
        $('.nosec-avail').hide();
        $("#section-container").append(response.html)
        loadSelect2();
        validateForm(sectionRow)
      }
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      toastr.error("Something went wrong! Please try again");
    }
  });
})





$(document).on('click', '.item-edit', function() {
  var row = $(this).data('row');
  $('#teacher_id'+row).prop('disabled',false);
  $('#program_id'+row).prop('disabled',false);
  $('#mentor'+row).prop('disabled',false);
  $('#action'+row).removeClass('d-none');
  
  // Add the class to the form-group div
  $('#program_id' + row).closest('.form-group').addClass('select2-primary');
  $('#teacher_id' + row).closest('.form-group').addClass('select2-primary');
  $('#mentor' + row).closest('.form-group').addClass('select2-primary');

  $(this).addClass('d-none');
})

function validateForm(id)
{
  $('#validation-form-'+id).validate({
    rules: {
      section_id: {
        required: true,
      },
      "teacher_id[]": {
        required: true,
      }
    },
    messages: {
      section_id: {
        required: "Please choose one section",
      },
      "teacher_id[]": {
        required: "Please choose atleast one teacher",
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
}

$(document).on('click', '.delete-section', function(event) {
  var form = '#form_delete_'+$(this).data('key');
  var swalText = $(this).data('title');
  Swal.fire({
    title: 'Are you sure you want to delete '+swalText+' ?',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Yes',
    cancelButtonText: 'No',
    customClass: {
      confirmButton: 'btn btn-primary me-3',
      cancelButton: 'btn btn-label-secondary'
    },
    buttonsStyling: false
  }).then(function (result) {
    if (result.value) {
      $(form).submit();
    }
  });    
});