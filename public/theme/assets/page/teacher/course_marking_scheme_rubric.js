'use strict';

//Datatable
$(function () {
 

  $(document).on('change', '#marking_scheme', function() {
    var id = $(this).val();
    var course_id = $(this).data('id');
    var ajaxUrl = $(this).data('action');
    if(id)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"post",
        url: ajaxUrl,
        dataType : "json",
        data: {id:id,course_id:course_id},
        success:function(response){
          console.log(response);
          if(response.success){
            $('.c_m_s').html(response.html);
          } 
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }   
  })

$(document).on('input change', '#rubric-form input, #rubric-form textarea', function () {
  $('#next-button').addClass('d-none');
  $('#save-button').removeClass('d-none');
});
 $('#rubric-form').validate({
    rules: {
      total_marks: {
        required: true,
      },
      'criterion_name[]': {
        required: true,
      },
      'criterion_point[]': {
        required: true,
      }
    },
    messages: {
      total_marks: {
        required: "Please enter total marks",
      },
      'criterion_name[]': {
        required: "Please enter performance title",
      },
      'criterion_point[]': {
        required: "Please enter performance marks",
      },
    },
    errorElement: 'span',
      errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.after(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });


$(document).on('click', '#save-button', function (e) {
  e.preventDefault();

  let form = $('#rubric-form');
  if (!form.valid()) {
    return; 
  }
  $.ajax({
    url: form.attr('action'),
    method: form.attr('method'),
    data: form.serialize(),
    success: function (response) {
      if (response.success) {
        Swal.fire({
          title: 'Success',
          text: response.message,
          icon: 'success',
          confirmButtonText: 'OK'
        }).then(() => {
          $('#save-button').addClass('d-none');
          $('#next-button').removeClass('d-none');
        });
      } else {
        Swal.fire({
          title: 'Error',
          text: response.message,
          icon: 'error',
          confirmButtonText: 'OK'
        });
      }
    },
    error: function () {
      Swal.fire({
        title: 'Error',
        text: 'Something went wrong. Please try again.',
        icon: 'error',
        confirmButtonText: 'OK'
      });
    }
  });
});

$(document).on('input change', '#indicator-form input, #indicator-form textarea', function () {
    $('#next-btn').addClass('d-none');
    $('#save-indicator-btn').removeClass('d-none');
});
 


$(document).on('click', '#save-indicator-btn', function (e) {
  e.preventDefault();

  let form = $('#indicator-form');
  if (!form.valid()) {
    return; 
  }
  $.ajax({
    url: form.attr('action'),
    method: form.attr('method'),
    data: form.serialize(),
    success: function (response) {
      if (response.success) {
        Swal.fire({
          title: 'Success',
          text: response.message,
          icon: 'success',
          confirmButtonText: 'OK'
        }).then(() => {
          $('#save-indicator-btn').addClass('d-none');
          $('#next-btn').removeClass('d-none');
        });
      } else {
        Swal.fire({
          title: 'Error',
          text: response.message,
          icon: 'error',
          confirmButtonText: 'OK'
        });
      }
    },
    error: function () {
      Swal.fire({
        title: 'Error',
        text: 'Something went wrong. Please try again.',
        icon: 'error',
        confirmButtonText: 'OK'
      });
    }
  });
});

 $('#indicator-form').validate({
    rules: {
     
      'indicator_title[]': {
        required: true,
      },
      'indicator_description[]': {
        required: true,
      }
    },
    messages: {
     
      'indicator_title[]': {
        required: "Please enter Indicator Name",
      },
      'indicator_description[]': {
        required: "Please enter Description",
      },
    },
    errorElement: 'span',
      errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      if (element.closest('.form-group').length) {
        element.closest('.form-group').append(error);
      } else {
        element.closest('.mb-2').append(error);
      }
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
});


$(document).on('input change', '#scoping-form input, #scoping-form textarea', function () {
  $('#next-score-button').addClass('d-none');
  $('#save-score-button').removeClass('d-none');
});

$(document).on('click', '#save-score-button', function (e) {
  e.preventDefault();

  let form = $('#scoping-form');

  $.ajax({
    url: form.attr('action'),
    method: form.attr('method'),
    data: form.serialize(),
    success: function (response) {
      if (response.success) {
        Swal.fire({
          title: 'Success',
          text: response.message,
          icon: 'success',
          confirmButtonText: 'OK'
        }).then(() => {
          $('#save-score-button').addClass('d-none');
          $('#next-score-button').removeClass('d-none');
        });
      } else {
        Swal.fire({
          title: 'Error',
          text: response.message,
          icon: 'error',
          confirmButtonText: 'OK'
        });
      }
    },
    error: function () {
      Swal.fire({
        title: 'Error',
        text: 'Something went wrong. Please try again.',
        icon: 'error',
        confirmButtonText: 'OK'
      });
    }
  });
});

  $(document).on('submit', '#review-form', function(e) {
    e.preventDefault();
  
    let form = $(this);
  
    $.ajax({
      url: form.attr('action'),
      method: form.attr('method'),
      data: form.serialize(),
      success: function(response) {
        if (response.success) {
          Swal.fire({
            title: 'Success',
            text: response.message,
            icon: 'success',
            confirmButtonText: 'OK'
          }).then((result) => {
            if (result.isConfirmed) {
              window.location = response.redirect_url;
            }
          });
        } else {
          Swal.fire({
            title: 'Error',
            text: response.message,
            icon: 'error',
            confirmButtonText: 'OK'
          });
        }
      },
      error: function(xhr) {
        // Handle errors
        Swal.fire({
          title: 'Error',
          text: 'Something went wrong. Please try again.',
          icon: 'error',
          confirmButtonText: 'OK'
        });
      }
    });
  });
  
  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);

  loadSelect2();

  // validation
  $.validator.setDefaults({

    submitHandler: function(form){
      for(var instanceName in CKEDITOR.instances) {
        CKEDITOR.instances[ instanceName ].updateElement();
      }
      $.ajax({
        url: $(form).attr('action'),
        data: $(form).serialize(),
        type: 'POST',
        success: function(response) {
          $('.modal[data-id="commonModal"]').modal('hide');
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
            loadDT(dt_ajax_table, config);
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
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }
  });
  $('#validation-form').validate({
    rules: {
      title: {
        required: true,
      },
      publish_on: {
        required: true,
      },
    },
    messages: {
      title: {
        required: "Please enter title",
      },
      publish_on: {
        required: "Please choose publish date",
      },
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


  // Get Form
  $(document).on('click', '.form-open', function() {
    var title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      dataType : "json",
      beforeSend:function(){ 
        $('.modal[data-id="commonModal"] .modal-title').html(title);
        $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="commonModal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="commonModal"]').modal('hide');
        } else {
          $('.modal[data-id="commonModal"] form').attr('action',data.action)
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="commonModal"] .modal-body').html(data.html);
          $('.modal[data-id="commonModal"]').modal('show');
          loadModalSelect2();
          loadDatePicker();
          initCkeditor('detail')
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  });



  // Add Dynamic Question Option */
  $(document).on('click','#add_qua',function(){
    //var question_type_label_id = $('#question_type_id').val();
    var i = parseInt($('#i').val()) + 1;
    $('#i').val(i);
   // $("#rem_qua").prop("disabled",false);
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"GET",
      url: routegetRubricRowTemplate,
      data: {i:i},
      success:function(data){   
        $('#dynamic_table').append(data).hide().fadeIn(500);
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });
  });

  /* Remove Dynamic Question Option */
  $(document).on('click','#rem_qua',function(){
    if($('#i').val()>1) {
      var i = parseInt($('#i').val()) - 1;
      $('#i').val(i);
      $('#dynamic_table .card:last-child').remove();
      //if($('#i').val()<=1) $("#rem_qua").prop("disabled",true);
    }
  });

  $(document).on('click', '#remove_row', function() {
    var rowId = $(this).data('rowid');
    $('#rubric_' + rowId).fadeOut(500, function() {
      $(this).remove();
    });
  });

  $('#add-indicator-btn').on('click', function () {
    $.ajax({
      url: indicatorRow,
      method: 'GET',
      success: function (response) {
        $('#indicator-container').append(response);
      },
      error: function () {
        alert('Unable to add');
      }
    });
  });

  $(document).on('click', '.remove-row', function () {
    $(this).closest('.indicator-block').remove();
    $('#next-btn').addClass('d-none');
    $('#save-indicator-btn').removeClass('d-none');
  });

  $('#add-performance-row').on('click', function () {
    $.ajax({
      url: performanceRow,
      method: 'GET',
      success: function (response) {
        $('#evaluation-container').append(response);
      },
      error: function () {
        alert('Unable to add');
      }
    });
  });

 $(document).on('click', '.remove-performance', function () {
    $(this).closest('.performance-block').remove();
    $('#next-button').addClass('d-none');
    $('#save-button').removeClass('d-none');  
  });
});