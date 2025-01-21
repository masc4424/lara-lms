'use strict';

//Datatable
$(function () {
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
        {data: 'id', name: 'id', width: '5%', searchable: false, orderable: false},
        {data: 'full_name', name: 'users.full_name', width: '20%'},
        {data: 'role_name', name: 'role_name', width: '10%', searchable: false},
        {data: 'email', name: 'users.email', width: '20%'},
        {data: 'dob', name: 'dob', width: '10%'},
        {data: 'mobile', name: 'users.mobile', width: '10%'},
        {data: 'verified', width: '10%', searchable: false},
        {data: 'status', width: '10%', searchable: false},
        {data: 'action', width: '10%', visible:isActionVisible, orderable: false, searchable: false, className: "text-center"}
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
          targets: 6,
          render: function (data, type, full, meta) {
            var $status_number = full['verified'];
            var $status = {
              '1': { title: 'Done', class: ' bg-label-success' },
              '0': { title: 'Pending', class: ' bg-label-warning' },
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
          targets: 7,
          render: function (data, type, full, meta) {
            var $status_number = full['status'];
            var $status = {
              '1': { title: 'Active', class: ' bg-label-success' },
              '0': { title: 'Inactive', class: ' bg-label-danger' },
            };
            if (typeof $status[$status_number] === 'undefined') {
              return data;
            }
            return (
              '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
            );
          }
        },
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };
    loadDT(dt_ajax_table, config);
  }

  //====== END Account Role=========//

  // Change Status
  $(document).on('click', '.change-status', function() {
    var id = $(this).data('id');
    var status = $(this).data('inverse-status');
    if(id)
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
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);

  loadSelect2();
  loadDatePicker();
  loadPophover();

  $(document).on('click', '.form-export', function() {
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
          //$('.modal[data-id="commonModal"] form').attr('id','stfFrm');
          $('.modal[data-id="commonModal"] form').attr('action',data.action);
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="commonModal"] .modal-body').html(data.html);
          $('.modal[data-id="commonModal"]').modal('show');
          loadModalSelect2();
          loadDatePicker();
          $('#accordionTwo').find('.form-select, .form-control').each(function() {
            $('#export_'+$(this).attr('id')).val($(this).val());
          })
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  });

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

  $(document).on('change', '.form-check-input', function(event) {
    $('input[name="user_id[]"]:checked').length>0?$(".form-delete-all").removeClass("d-none"):$(".form-delete-all").addClass("d-none");
  });

  $(document).on('submit', '.form-delete-all', function(event) {
    event.preventDefault();
    var data = new Array();
    var title = $(this).data('title'),
        action = $(this).attr('action');
    if($('input[name="user_id[]"]:checked').length==0) {
      toastr.error("Please select atleast one "+title);
      $('button.remove-user[type="submit"]').prop('disabled',false);
      return false;
    }
    Swal.fire({
      title: 'Are you sure you want to delete selected '+title+' ?',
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
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          url: action,
          data: $('input[name="user_id[]"]:checked').serialize()+'&user_type='+title,
          type: 'POST',
          success: function(response) {
            if(response.error) {
              toastr.error(response.error);
            } else {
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
          complete: function() {
            loadDT(dt_ajax_table, config);
            $('button.remove-user[type="submit"]').prop('disabled',false);
            $(".form-delete-all").addClass("d-none");
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            toastr.error("Something went wrong! Please try again");
          }
        });
      } else {
        $('button.remove-user[type="submit"]').prop('disabled',false);
      }
    });    
  });

  $(document).on('click', '#search', function() {
    config.data = {
      mobile_no: $('#mobile_no').val(),
      email : $('#email').val(),
      role : $('#role').val(),
      full_name : $('#full_name').val(),
      status : $('#status').val(),
      verified : $('#verified').val(),
      term_id : $('#term_id').val(),
      university_program_id : $('#university_program_id').val(),
      program_id : $('#program_id').val(),
      account : $('#account').val(),
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });

});
