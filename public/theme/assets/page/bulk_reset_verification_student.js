'use strict';

//Datatable
window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';
  var validateForm = false;

  if ($(dt_ajax_table).length>0) {
    var config = {
      url: ajaxUrlAccountRole,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      searching: false,
      columns: [
        {data: 'id', name: 'id', width: '5%', searchable: false, orderable: false, visible:true},
        {data: 'full_name', name: 'users.full_name', width: '20%'},
        {data: 'role_name', name: 'role_name', width: '10%', searchable: false},
        {data: 'account_name', name: 'account_name', width: '10%', searchable: false},
        {data: 'email', name: 'users.email', width: '20%'},
        {data: 'mobile', name: 'users.mobile', width: '10%'}
       
      ],
      columnDefs: [
        {
          targets: 0,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="user_id[]" value="'+full.id+'">';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input">'
          }
        },
        {
          targets: 2,
          render: function ( data, type, row ) {
            if(data) {
              var role_array = data.split(',');
              return role_array.length > 1 ? role_array[0]+'<a href="javascript:void(0);" data-bs-toggle="popover" data-bs-placement="right" data-bs-html="true" data-bs-content="'+role_array.join(', ')+'" data-bs-original-title="ROLE"> +'+(role_array.length-1)+' more</a>' : data;
            } else {
              return data;
            }
          }
        },
        {
          targets: 3,
          render: function ( data, type, row ) {
            if(data) {
              var account_array = data.split(',');
              return account_array.length > 1 ? account_array[0]+'<a href="javascript:void(0);" data-bs-toggle="popover" data-bs-placement="right" data-bs-html="true" data-bs-content="'+account_array.join(', ')+'" data-bs-original-title="Account"> +'+(account_array.length-1)+' more</a>' : data;
            } else {
              return data;
            }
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

  $.validator.setDefaults({
    submitHandler: function(form){
      if($(form).find('input[name="user_id[]"]:checked').length==0) {
        toastr.error("Please select atleast one student");
        $(form).find('button[type="submit"]').prop('disabled',false);
        return false;
      } else {
        var data = $(form).serialize();
        var successURL = $(form).attr('success-url');
        $.ajax({
          url: $(form).attr('action'),
          data: data,
          type: 'POST',
          success: function(response) {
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
              }).then(function (result) {
                if (result.value) {
                  window.location.href = successURL;
                } else {
                  $(form).find('button[type="submit"]').prop('disabled',false);
                }
              });
            }
          },
          complete: function() {
            $(form).find('button[type="submit"]').prop('disabled',false);
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            toastr.error("Something went wrong! Please try again");
          }
        });
      }
    }
  });
  $('#validation-form').validate();

});
