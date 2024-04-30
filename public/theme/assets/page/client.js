'use strict';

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