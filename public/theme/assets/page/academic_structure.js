'use strict';
var globalGrandParentStructId=0;
var globalParentStructId=0;
var globalStructId=0;
var edit = false;
$(function () {

  // validation
  $.validator.setDefaults({
    submitHandler: function(form){
      //return true;
      var data = $(form).serialize();
     
      $.ajax({
        url: $(form).attr('action'),

        data: data,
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
            $('#addAccountButton').removeClass('d-none');
            initDataList(globalParentStructId).then(
              function(resHtml) {
                if(globalParentStructId) {
                  $('#account_structure'+globalParentStructId).html(resHtml);
                  $('#collapse'+globalStructId).collapse('show');
                } else {
                  $('#account_hierarchy').html(resHtml);
                  $('#collapse'+globalStructId).collapse('show');
                }
                loadTooltip();
              }
            );
            Swal.fire({
              title: response.success,
              text:  response.success_details,
              icon: 'success',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
           }).then(function (result) {
            if(result.value) {
              if($("#is_redirect").length>0 && $("#is_redirect").val()=='y') {
                window.location.href = response.readnotification_url;
              }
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
      name: {
        required: true,
      },
      code: {
        required: true,
      },
      academic_type_id: {
        required: true,
      },
      description:{
        required: true,
      }
    },
    messages: {
      name: {
        required: "Please enter name",
      },
      code: {
        required: "Please enter code",
      },
      academic_type_id: {
        required: "Please choose one type",
      },
      description:{
        required: "Please enter description",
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

    // Get Form
  $(document).on('click', '.form-open', function() {
    var title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
    globalStructId = $(this).data('structure');  
    globalParentStructId = $(this).data('parent-structure');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      data:{academic_struct_id:globalStructId,parent_academic_struct_id:globalParentStructId},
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
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })

  $(document).on('submit', '.form-delete', function(event) {
    event.preventDefault();
    var termText = $(this).data('title'),
        data = $(this).serialize(),
        action = $(this).attr('action'),
        globalStructId = $(this).data('structure'),
        globalParentStructId = $(this).data('parent-structure'),
        globalGrandParentStructId = $(this).data('grand-parent-structure');
    Swal.fire({
      title: 'Are you sure you want to delete '+termText+' ?',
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
        $.ajax({
          url: action,
          data: data,
          type: 'POST',
          success: function(response) {
            if(response.errors) {
              toastr.error(response.errors);
            } else {
              // Show success SweetAlert first
              Swal.fire({
                title: 'Deleted!',
                text: response.success_details || response.success || termText + ' has been deleted successfully',
                icon: 'success',
                customClass: {
                  confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
              }).then(function (deleteResult) {
                // After user clicks OK on success message, refresh the data
                initDataList(globalGrandParentStructId).then(
                  function(resHtml) {
                    if(globalGrandParentStructId) {
                      $('#account_structure'+globalGrandParentStructId).html(resHtml);
                      $('#collapse'+globalGrandParentStructId).collapse('show');
                      if(globalParentStructId) {
                        $('#collapse'+globalParentStructId).collapse('show');
                      }
                    } else {
                      $('#account_hierarchy').html(resHtml);
                      $('#collapse'+globalParentStructId).collapse('show');
                      if(globalStructId) {
                        $('#collapse'+globalStructId).collapse('show');
                      }
                    }
                    loadTooltip();
                  }
                );
              });
            }
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            toastr.error("Something went wrong! Please try again");
          }
        });
      }
    });    
  });

  async function initDataList(structId)
  {
    var ajaxUrl = accountURL+"?academic_struct_id="+structId;
    return new Promise(function(resolve, reject) {
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"get",
        url: ajaxUrl,
        success:function(data){
          if(data.total_parent_account) {
            $('#totalparentAccount').html('('+data.total_parent_account+')');
          } else {
            $('#addAccountButton').addClass('d-none');
            $('#totalparentAccount').html('');
          }
          resolve(data.html);
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          Swal.fire({title: 'Error!', text: errorThrown, icon: 'warning', confirmButtonText: 'Ok'})
        }
      });
    }); 
  }
});