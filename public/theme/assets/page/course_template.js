'use strict';

function deleteTemplateStructure(templateId, obj, e) {
  $.ajax({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type: "POST",
    url: deleteTemplateStruct, // Use the actual route URL
    dataType: "json",
    data: {
      course_template_id: templateId
    },
    beforeSend: function() {
      // Show loading state
      $(obj).find('.btn').prop('disabled', true).html('<i class="ti ti-loader ti-xs me-1"></i>Deleting...');
    },
    success: function(response) {
      // This handles successful responses (200 status)
      if (response.error) {
        toastr.error(response.error);
        // Re-enable button on error
        $(obj).find('.btn').prop('disabled', false).html('<i class="ti ti-x ti-xs me-1"></i><span class="align-middle">Remove</span>');
      } else {
        toastr.success(response.success);
        if (response.success_details) {
          toastr.info(response.success_details);
        }
        
        // Remove the element from DOM
        var currentRow = $(obj).data('row');
        if (currentRow && currentRow > 1) {
          row = currentRow - 1;
        }
        $(obj).slideUp(e, function() {
          $(this).remove();
        });
        $(obj).nextAll('.repeater').each(function() {
          $(this).slideUp().remove();
        });
      }
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.error('Error:', textStatus, errorThrown);
      console.error('Response:', XMLHttpRequest.responseJSON); // Debug log
      
      // Handle error responses (400, 404, 500 status codes)
      if (XMLHttpRequest.responseJSON && XMLHttpRequest.responseJSON.error) {
        // Show the specific error message from your PHP response
        toastr.error(XMLHttpRequest.responseJSON.error);
      } else {
        // Fallback error message
        toastr.error("Something went wrong! Please try again");
      }
      
      // Re-enable button on error
      $(obj).find('.btn').prop('disabled', false).html('<i class="ti ti-x ti-xs me-1"></i><span class="align-middle">Remove</span>');
    }
  });
}

//Datatable
window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax',
      page = $('.card-datatable').data('page'),
      ajaxUrl = $('.card-datatable').data('ajax-url');

  if (dt_ajax_table.length>0) {
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'name', name: 'name', width: '40%'},
        {data: 'is_active', name: 'is_active', width: '30%'},
        {data: 'action', name: 'action', width: '30%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs: [
        {
          targets: 1,
          render: function (data, type, full, meta) {
            var $status_number = full['is_active'];
            var $status = {
              'y': { title: 'Active', class: ' bg-label-success' },
              'n': { title: 'Inactive', class: ' bg-label-danger' },
            };
            if (typeof $status[$status_number] === 'undefined') {
              return data;
            }
            return (
              '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
            );
          }
        },
        { 
          targets: 2, 
          orderable:  false
        }
      ],
      order: [],
      select:{
        style:"multi",
        selector: 'td:first-child .dt-checkboxes'
      },
    };
    loadDT(dt_ajax_table, config);
  }

  $(document).on('click', '#search', function() {
    config.data = {
      name: $('#name').val(),
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });

  // Change Status
  $(document).on('click', '.change-status', function() {
    var id = $(this).data('id'),
        status = $(this).data('inverse-status'),
        ajaxUpdateStatusUrl = $(this).data('action');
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
            toastr.success(response.success);
            loadDT(dt_ajax_table, config);
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }   
  })

  // on key up from input field
  $('input.dt-input').on('keyup', function () {
    filterColumn($(this).attr('data-column'), $(this).val());
  });

  // Filter form control to default size
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);

  // validation
  $.validator.setDefaults({
    submitHandler: function(form){
      return true;
    }
  });
  $('#validation-form').validate({
    rules: {
      name: {
        required: true,
      },
    },
    messages: {
      name: {
        required: "Please enter the template name",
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
        action = $(this).attr('action');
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
            if(response.error) {
              toastr.error(response.error);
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
  });
});

// bootstrap-maxlength & repeater (jquery)
$(function () {
  var formRepeater = $('#validation-form');
  
  if (formRepeater.length) {
    formRepeater.repeater({
      initEmpty: false,
      isFirstItemUndeletable: true,
      show: function () {
        var fromControl = $(this).find('.form-control, .form-select');
        var formLabel = $(this).find('.form-label');
        var level = row+1;

        fromControl.each(function (i) {
          var id = 'form-repeater-' + row;
          $(fromControl[i]).attr('id', id);
          $(formLabel[i]).attr('for', id);
          $(formLabel[i]).html('Tag for level '+level);
          $(formLabel[i]).parent().removeAttr('style').css("--depth", level);
          $(formLabel[i]).parents('.repeater').attr('data-row', level);
        });
        row++;
        $(this).slideDown();
      },
      hide: function (e) {
        var obj = this;
        var templateId = $(obj).data('template-id');
        
        console.log('Template ID:', templateId); // Debug log
        
        // Check if this is an existing template level that needs API deletion
        if (templateId && templateId !== '' && templateId !== undefined) {
          Swal.fire({
            title: 'Are you sure you want to remove this template?',
            text: "This will permanently delete the template and all its child levels from the database",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Delete',
            cancelButtonText: 'Cancel',
            customClass: {
              confirmButton: 'btn btn-danger me-3',
              cancelButton: 'btn btn-label-secondary'
            },
            buttonsStyling: false
          }).then(function (result) {
            if (result.value) {
              deleteTemplateStructure(templateId, obj, e);
            }
          });
        } else {
          // Handle new/unsaved levels (original logic)
          Swal.fire({
            title: 'Are you sure you want to remove?',
            text: "All child levels will be lost",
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
              var currentRow = $(obj).data('row');
              if (currentRow && currentRow > 1) {
                row = currentRow - 1;
              }
              $(obj).slideUp(e, function() {
                $(this).remove();
              });
              $(obj).nextAll('.repeater').each(function() {
                $(this).slideUp().remove();
              });
            }
          });
        }
      }
    });
  }
});

$('button[data-bs-toggle="modal"]').on('click', function(e) {
    var currentHierarchyCount = $('.repeater').length;

    // Show Swal only if hierarchy is being added/removed
    if(currentHierarchyCount !== originalHierarchyCount && originalHierarchyCount > 0) {
        e.preventDefault();

        Swal.fire({
            title: 'Confirm Hierarchy Change',
            text: "If you create this Hierarchy, the Previous Hierarchy content will not be visible.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, create it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if(result.isConfirmed) {
                $('#validation-form').submit();
            }
        });
    }
    // else just submit (only updating names)
});