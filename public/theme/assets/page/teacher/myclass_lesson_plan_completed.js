'use strict';

$(function () {
  $.validator.setDefaults({
    submitHandler: function(form){
      var data = $(form).serialize();
      $.ajax({
        url: $(form).attr('action'),
        data: data,
        type: 'POST',
        success: function(response) {
          $('.modal[data-id="commonModal"]').modal('hide');
          if(response.error) {
            toastr.error(response.error);
          } else {
            // loadDT(dt_ajax_table, config);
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
                // window.location = response.redirect_url;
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
      'unit_ids[]': {
        required: function(element) {
          return $('input[name="unit_ids[]"]:checked').length === 0;
        }
      }
    },
    messages: {
      'unit_ids[]': {
        required: "Please select at least one unit",
      }
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      if (element.attr("name") === "unit_ids[]") {
        element.closest('.form-group').append(error);
      } else {
        element.closest('.form-group').append(error);
      }
    },
    highlight: function (element) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element) {
      $(element).removeClass('is-invalid');
    }
  });
  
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
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })

  $(".allocate-assignment").on("click", function(e) {
    var routine_id = $(this).data('routine-id');

    $.ajax({
      url: allocateassignmentUrl,
      type: "POST",
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      data: {
        routine_id: routine_id
      },
      success: function(response) {
        if (response.status === 'success') {
          toastr.success(response.message, 'Success', { timeOut: 3000 });
          setTimeout(function() {
            location.reload();
          });
        } else {
            toastr.error('Failed to update status.', 'Error', { timeOut: 3000 });
        }
      },
      error: function(xhr) {
        toastr.error('Something went wrong.', 'Error', { timeOut: 3000 });
      }
    });
  });

  $(".lesson_quiz").on("click", function(e) {
    var routine_id = $(this).data('routine-id');

    $.ajax({
      url: startQuizUrl,
      type: "POST",
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      data: {
        routine_id: routine_id
      },
      success: function(response) {
        if (response.status === 'success') {
          toastr.success(response.message, 'Success', { timeOut: 3000 });
          setTimeout(function() {
            location.reload();
          });
        } else {
            toastr.error('Failed to update status.', 'Error', { timeOut: 3000 });
        }
      },
      error: function(xhr) {
        toastr.error('Something went wrong.', 'Error', { timeOut: 3000 });
      }
    });
  });

  $('.publish-leaderboard-btn').on('click', function() {
    var routine_id = $(this).data('routine-id');

    $.ajax({
        url: publishLeaderboardUrl,
        type: "POST",
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: {
          routine_id: routine_id
        },
        success: function(response) {
          if (response.status === 'success') {
            toastr.success(response.message, 'Success', { timeOut: 3000 });
            setTimeout(function() {
              location.reload();
            });
          } else {
              toastr.error('Failed to update status.', 'Error', { timeOut: 3000 });
          }
        },
        error: function(xhr) {
          toastr.error('Something went wrong.', 'Error', { timeOut: 3000 });
        }
    });
  });

  $(document).on('click', '.mark-complete-btn', function(e) {
    e.preventDefault();
    e.stopPropagation();
    
    var btn = $(this),
        form = btn.closest('.mark-complete-form'),
        action = form.attr('action'),
        data = form.serialize();

    $.ajax({
      url: action,
      type: 'POST',
      data: data,
      success: function(response) {        
        if (response.status === 'warning') {          
          Swal.fire({
            title: response.message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Complete',
            cancelButtonText: 'No',
            customClass: {
              confirmButton: 'btn btn-primary me-3',
              cancelButton: 'btn btn-label-secondary'
            },
            buttonsStyling: false,
            allowOutsideClick: false,
            allowEscapeKey: false
          }).then(function(result) {            
            if (result.isDismissed || result.dismiss === Swal.DismissReason.cancel) {
              Swal.close();
              setTimeout(function() {
                $('.swal2-container, .swal2-backdrop-show').remove();
                $('body').removeClass('swal2-shown swal2-height-auto');
                btn.prop('disabled', false);
              }, 300);
              return;
            }
            
            if (result.isConfirmed) {              
              btn.prop('disabled', true);
              var forceData = data + '&force_complete=YES';
              
              $.ajax({
                url: action,
                type: 'POST',
                data: forceData,
                success: function(resp) {
                  if (resp.error) {
                    toastr.error(resp.error);
                    btn.prop('disabled', false);
                  } else {
                    Swal.fire({
                      title: resp.success || resp.message,
                      text: resp.success_details || '',
                      icon: 'success',
                      customClass: {
                        confirmButton: 'btn btn-primary'
                      },
                      buttonsStyling: false
                    }).then(function(result) {
                      if (result.isConfirmed) {
                        location.reload();
                      }
                    });
                  }
                },
                error: function(xhr, status, error) {
                  toastr.error("Something went wrong! Please try again");
                  btn.prop('disabled', false);
                }
              });
            }
          });
          
        } else if (response.status === 'success') {          
          Swal.fire({
            title: response.message,
            icon: 'success',
            customClass: {
              confirmButton: 'btn btn-primary'
            },
            buttonsStyling: false
          }).then(function() {
            location.reload();
          });
          
        } else {
          toastr.error(response.message || 'Unknown error occurred');
          btn.prop('disabled', false);
        }
      },
      error: function(xhr, status, error) {
        toastr.error("Something went wrong! Please try again");
        btn.prop('disabled', false);
      }
    });
    
    return false;
  });

  $(document).on('hidden.bs.modal', '.modal[data-id="commonModal"]', function () {
    $('.mark-complete-btn').prop('disabled', false);
  });
});