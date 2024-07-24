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
          //   Swal.fire({
          //     title: response.success,
          //     text:  response.success_details,
          //     icon: 'success',
          //     customClass: {
          //       confirmButton: 'btn btn-primary'
          //     },
          //     buttonsStyling: false
          //  }).then(function (result) {
          //   if(result.value) {
          //     if($("#is_redirect").length>0 && $("#is_redirect").val()=='y') {
          //       window.location.href = response.readnotification_url;
          //     }
          //   }
          //  });
          } 
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }
  });
  // $('#validation-form-2').validate({
  //   rules: {
  //     name: {
  //       required: true,
  //     }
  //   },
  //   messages: {
  //     name: {
  //       required: "Please enter name",
  //     }
  //   },
  //   errorElement: 'span',
  //   errorPlacement: function (error, element) {
  //     error.addClass('invalid-feedback');
  //     element.closest('.form-group').append(error);
  //   },
  //   highlight: function (element, errorClass, validClass) {
  //     $(element).addClass('is-invalid');
  //   },
  //   unhighlight: function (element, errorClass, validClass) {
  //     $(element).removeClass('is-invalid');
  //   }
  // });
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

  function loadAccount(data){
    console.log(data.client_id);
    var csrf = document.querySelector('meta[name="csrf-token"]').content;
    var resHtml ='<div class="card accordion-item border" id="item_'+data.group_id+'_'+data.struct_id+'">'+
    '<h2 class="accordion-header d-flex align-items-center">'+
      
      '<button type="button" class="accordion-button px-2 radio-course-structure collapsed" data-bs-toggle="collapse" data-bs-target="#collapse'+data.struct_id+'" aria-expanded="true"  data-client-id="'+data.client_id+'"  data-group-id="'+data.group_id+'"     data-struct-id="'+parseInt(data.struct_id)+'"  data-structure-name="'+data.name+'"> '+data.name+'</button>'+
      '<button type="button" class="btn btn-label-primary btn-sm me-1 form-open" data-action="'+data.create_route+'" data-parent-structure="'+data.struct_id+'"  data-course-structure="'+data.struct_id+'" data-type="all" data-title="New level"> <i class="ti ti-plus me-1"></i></button>'+
      '<div class="d-inline-block me-3">'+
          '<a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots"></i></a>'+
          '<div class="dropdown-menu dropdown-menu-end m-0">'+
            '<a href="javascript:void(0);" class="dropdown-item item-edit form-open" data-action="'+data.edit_route+'" data-title="Edit Level">Edit</a>'+
            '<div class="dropdown-divider"></div>'+
            '<a href="javascript:;" class="dropdown-item change-status" data-id="'+data.group_id+'" data-action="'+data.status_route+'" data-inverse-status="'+(data.is_active=='n' ? "y" : "n")+'">'+(data.is_active=='n' ? "Active" : "Inactive")+'</a>'+
            '<div class="dropdown-divider"></div>'+
            '<form class="form-delete" id="form_delete_'+data.struct_id+'" data-title="'+data.name+'" action="'+data.delete_route+'" method="post">'+
            '<input type="hidden" name="_token" value="' + csrf + '">'+
            '<button type="submit" class="dropdown-item text-danger">Delete</button>'+
            '</form>'+
          '</div>'+
        '</div>'+
    '</h2>'+
    '<div id="collapse'+data.struct_id+'" class="accordion-collapse collapse">'+
        '<div class="accordion-body">'+
          '<div class="accordion " id="account_'+data.group_id+'_'+data.struct_id+'">'+
  
          '</div>'+
          
  
        '</div>'+
      '</div>'+
  '</div>';

    if(data.type=='account'){
      if(data.job =='add'){
        $('#account'+data.struct_id).append(resHtml);
      }else{console.log(data.group_id,data.struct_id);
        $('#item_'+data.group_id+'_'+data.struct_id).replaceWith(resHtml);
      }
      
    }else{
      if(data.job =='add'){
        $('#account_'+data.group_id+'_'+data.parent_id).append(resHtml);
      }else{
        $('#item_'+data.group_id+'_'+data.struct_id).replaceWith(resHtml);
      }
    }
    
  }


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

  $(document).on('click', '.edit-btn', function() {
    $(this).addClass('d-none');
    $("#validation-form-2").find('[disabled="disabled"]').prop("disabled", false);
    $(".edit-mode").removeClass('d-none');
    $(".title").html('Edit '+page);
  });

  $(document).on('submit', '.form-delete', function(event) {
    event.preventDefault();
    var termText = $(this).data('title'),
        data = $(this).serialize(),
        action = $(this).attr('action'),
        globalStructId = $(this).data('structure');
        globalParentStructId = $(this).data('parent-structure');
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
              initDataList(globalGrandParentStructId).then(
                function(resHtml) {
                  if(globalGrandParentStructId) {
                    $('#account_structure'+globalGrandParentStructId).html(resHtml);
                    $('#collapse'+globalGrandParentStructId).collapse('show');
                    $('#collapse'+globalParentStructId).collapse('show');
                  } else {
                    $('#account_hierarchy').html(resHtml);
                    $('#collapse'+globalGrandParentStructId).collapse('show');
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


  //Aivie Ladge 20.02.2024

  $(document).on('click', '.radio-course-structure', function() {
    var thisObj = $(this);
    var groupId = parseInt($(this).data('group-id'));
    var clientId = parseInt($(this).data('client-id'));
    var structId = parseInt($(this).data('struct-id'));
    initDataList(groupId, clientId, structId).then(
      function(resHtml) {
        thisObj.find('.fa').toggleClass('fa-folder-open-o');
        $('#account_'+groupId+'_'+structId).html(resHtml);
      }
    );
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