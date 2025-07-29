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