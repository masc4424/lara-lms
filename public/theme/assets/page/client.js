'use strict';
loadSelect2();

var dt_ajax_table = '.datatables-ajax';

$(function () {
  if ($(dt_ajax_table).length>0) {
    var page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');
      var config = {
          url: ajaxUrl,
          language: {
              searchPlaceholder: "Search "+page.toLowerCase()+" here",
          },
          columns: [
              // {data: 'client_id', width: '5%'},
              {data: 'name', name: 'name', width: '15%'},
              {data: 'code', name: 'code', width: '15%'},
              {data: 'active_from', name: 'active_from', width: '15%'},
              {data: 'active_to', name: 'active_to', width: '15%'},
              {data: 'is_active', name: 'is_active', width: '10%'},
              {data: 'action', name: 'action', width: '15%', orderable: false, searchable: false}
              //{data: 'terms', name: 'terms', width: '30%'},
              //{data: 'action', name: 'action', width: '15%', orderable: false, searchable: false, className: "text-center"}
          ],
          columnDefs  : [
              {
              targets: 0,
              searchable: false,
              orderable: false,
              // render: function (data, type, full, meta) {
              //     return '<input type="checkbox" class="dt-checkboxes form-check-input" name="user_id[]" value="'+full.id+'">';
              // },
              // checkboxes: {
              //     selectRow: true,
              //     selectAllRender: '<input type="checkbox" class="form-check-input">'
              // }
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
              },
              // { 
              // targets: 3 , 
              // orderable:  false,
              // }
          ],
          order: [],
          select: {
              style: 'multi'
          }
          };
          loadDT(dt_ajax_table, config);
  }
  // Change Status
  $(document).on('click', '.change-status', function() {
      var client_id = $(this).data('id'),
          status = $(this).data('inverse-status'),
          ajaxUpdateStatusUrl = $(this).data('action');
      if(client_id && status)
      {
      $.ajax({
          headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          type:"post",
          url: ajaxUpdateStatusUrl,
          dataType : "json",
          data: {client_id:client_id,status:status},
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
  });
  $(document).on('submit', '.form-delete', function(event) {
      event.preventDefault();
      var text = $(this).data('title'),
          data = $(this).serialize(),
          action = $(this).attr('action');
      Swal.fire({
        title: 'Are you sure you want to delete '+text+' ?',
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
  loadPophover();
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