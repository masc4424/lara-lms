'use strict';

window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax',
      page = $('.card-datatable').data('page'),
      ajaxUrl = $('.card-datatable').data('ajax-url');

  // Ajax Sourced Server-side
  if (dt_ajax_table.length && typeof(ajaxUrl) != 'undefined') {
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        // {data: 'id', width: '5%'},
        {data: 'role_name', name: 'role_name', width: '18%'},
        {data: 'auth', name: 'auth', width: '13%'},
        {data: 'dependency', name: 'dependency', width: '17%'},
        {data: 'access_information', name: 'access_information', width: '22%'},
        {data: 'is_active', name: 'is_active', width: '10%'},
        {data: 'action', name: 'action', width: '15%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs  : [
        // {
        //   targets: 0,
        //   searchable: false,
        //   orderable: false,
        //   render: function (data, type, full, meta) {
        //     return '<input type="checkbox" class="dt-checkboxes form-check-input" name="user_id[]" value="'+full.id+'">';
        //   },
        //   checkboxes: {
        //     selectRow: true,
        //     selectAllRender: '<input type="checkbox" class="form-check-input">'
        //   }
        // },
        {
          targets: 1,
          render: function (data, type, full, meta) {
            var $system_create = full['system_create'];
            if ($system_create === 'y') {
              return data+' <span class="text-danger">(System Generated)</span>';
            } else {
              return data;
            }
          }
        },
        {
          targets: 4,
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
        }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };
    loadDT(dt_ajax_table, config);
  }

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
        success:function(data){ 
          toastr.success(data.success);
          loadDT(dt_ajax_table, config);
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }   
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

  // on key up from input field
  $('input.dt-input').on('keyup', function () {
    filterColumn($(this).attr('data-column'), $(this).val());
  });

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);

  // Get Form
  $(document).on('click', '.form-open', function() {
    var title = $(this).data('title');
    var ajaxFormUrl = $(this).data('action');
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
  });

  $(document).on('click', '.edit-btn', function() {
    var page = $(this).data('page');
    $(this).addClass('d-none');
    $("#validation-form").find('[disabled="disabled"]').prop("disabled", false);
    $(".edit-mode").removeClass('d-none');
    $(".title").html('Edit '+page);
    $('#dependency_role').select2();
  });
});

// validation
$(function () {
  $.validator.setDefaults({
    submitHandler: function () {
      return true
    }
  });
  $('#validation-form').validate({
    rules: {
      role_name: {
        required: true,
      },
    },
    messages: {
      role_name: {
        required: "Please enter role name",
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
});

// Select All checkbox click
$(function () {
  var selectAll         = $('.selectAll'),
      selectModule      = $('.selectModule'),
      selectPermission  = $('.selectPermission');

  toggleSelectAll();

  selectAll.on('change', function(t) {
    var inputPermission   = [];
    var parent = document.getElementById($(this).parents('.accordion-collapse').attr('id'));
    var moduleCheckboxList =  parent.querySelectorAll('[type="checkbox"]');
    var checkboxLength = moduleCheckboxList.length;
    var i = 1;
    moduleCheckboxList.forEach(e => {
      e.indeterminate = false;
      e.checked = t.target.checked;
      if(e.classList.contains('selectPermission'))
      {
        inputPermission.push({permission_id:e.value, checked:e.checked});
      }
      if(i>=checkboxLength) { 
        setPermission(inputPermission);
      }
      i++;
    });
  })

  selectModule.on('change', function(t) {
    var inputPermission   = [];
    var parent = document.getElementById($(t.target).parents('tr').find('.permission-checkbox').attr('id'));
    var permissionCheckboxList =  parent.querySelectorAll('[type="checkbox"]');
    var checkboxLength = permissionCheckboxList.length;
    var i = 1;
    permissionCheckboxList.forEach(e => {
      e.checked = t.target.checked;
      inputPermission.push({permission_id:e.value, checked:e.checked});
      if(i>=checkboxLength) { 
        toggleSelectAll();
        setPermission(inputPermission);
      }
      i++;
    });
  });

  selectPermission.on('change', function(t) {
    var inputPermission   = [];
    var parent = document.getElementById($(t.target).parents('tr').find('.permission-checkbox').attr('id'));
    var em = document.getElementById($(t.target).parents('tr').find('.selectModule').attr('id'));
    var e = document.getElementById($(t.target).parents('.accordion-collapse').find('.selectAll').attr('id'));
    em.indeterminate = false;
    var permissionCheckboxList =  parent.querySelectorAll('[type="checkbox"]');
    var permissionCheckboxCheckedList =  parent.querySelectorAll('[type="checkbox"]:checked');
    if(permissionCheckboxCheckedList.length == 0) {
      em.checked = false;
      toggleSelectAll();
    }
    else if(permissionCheckboxCheckedList.length < permissionCheckboxList.length) {
      em.indeterminate = true;
      e.indeterminate  = true;
    } else {
      em.checked = true;
      toggleSelectAll();
    }
    inputPermission.push({permission_id:t.target.value, checked:t.target.checked});
    setPermission(inputPermission);
  });

});

function toggleSelectAll() {
  var selectAll = document.querySelectorAll('.selectAll');
  selectAll.forEach(e => {
    e.indeterminate = false;
    var parent = document.getElementById($(e).parents('.accordion-collapse').attr('id'));
    var moduleCheckboxList =  parent.querySelectorAll('[type="checkbox"]:not(.selectAll):not(.selectModule)');
    var moduleCheckboxCheckedList =  parent.querySelectorAll('[type="checkbox"]:not(.selectAll):not(.selectModule):checked');
    var selectModule = parent.querySelectorAll('.selectModule');
    selectModule.forEach(em => {
      em.indeterminate = false;
      var parent = document.getElementById($(em).parents('tr').find('.permission-checkbox').attr('id'));
      var permissionCheckboxList =  parent.querySelectorAll('[type="checkbox"]:not(.selectModule)');
      var permissionCheckboxCheckedList =  parent.querySelectorAll('[type="checkbox"]:not(.selectModule):checked');
      if(permissionCheckboxCheckedList.length == 0) {
        em.checked = false;
      }
      else if(permissionCheckboxCheckedList.length < permissionCheckboxList.length) {
        em.indeterminate = true;
      } else {
        em.checked = true;
      }
    });
    if(moduleCheckboxCheckedList.length == 0) {
      e.checked = false;
    }
    else if(moduleCheckboxCheckedList.length < moduleCheckboxList.length) {
      e.indeterminate = true;
    } else {
      e.checked = true;
    }
  });
  
}

function setPermission(inputPermission) {
  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"post",
    url: ajaxUpdatePermissionUrl,
    dataType : "json",
    data: {permission : JSON.stringify(inputPermission)},
    success:function(data){ 
      toastr.success(data.success);
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      toastr.error("Something went wrong! Please try again");
    }
  });
}