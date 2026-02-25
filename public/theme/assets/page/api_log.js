'use strict';
//Datatable
window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';
  if ($(dt_ajax_table).length>0) {
    var page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        { data: 'external_api_calllog_id', name: 'eacl.external_api_calllog_id', width: '5%'},
        { data: 'full_name', name: 'u.full_name', width: '30%'},
        { data: 'created_at', name: 'eacl.created_at', width: '20%'},
        { data: 'status', name: 'eacl.status', width: '10%'},
        {data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs: [
        {
          // For Checkboxes
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="external_api_calllog_id[]" data-tab="#navs-justified-profile" value="'+data+'">';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#navs-justified-profile">'
          }
        },
        {
          targets: 3,
          render: function (data, type, full, meta) {
            var $status_number = full['status'];
            var $status = {
              'f': { title: 'Failed', class: ' bg-label-danger' },
              's': { title: 'Success', class: ' bg-label-success' },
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
          targets: 4, 
          orderable:  false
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

  // Get Form
  $(document).on('click', '.form-req-res', function() {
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
        $('.modal[data-id="reqresModal"] .modal-title').html(title);
        $('.modal[data-id="reqresModal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="reqresModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="reqresModal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="reqresModal"]').modal('hide');
        } else {
          $('.modal[data-id="reqresModal"] form').attr('action',data.action)
          $('.modal[data-id="reqresModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="reqresModal"] .modal-body').html(data.html);
          $('.modal[data-id="reqresModal"]').modal('show');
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

  function toggleBulkDeleteBtn() {
    const checkedCount = $('.dt-checkboxes:checked').length;
    $('#bulk-delete-btn').toggleClass('d-none', checkedCount === 0);
  }

  $(document).on('change', '.dt-checkboxes, thead .form-check-input', toggleBulkDeleteBtn);

  $('.datatables-ajax').on('draw.dt', function () {
    toggleBulkDeleteBtn();
  });

  // Bulk delete functionality
  $('#bulk-delete-btn').on('click', function () {
    let selectedIds = [];
    $('.dt-checkboxes:checked').each(function () {
      selectedIds.push($(this).val());
    });

    if (selectedIds.length === 0) return;

    Swal.fire({
      title: 'Are you sure?',
      text: 'You are about to delete ' + selectedIds.length + ' records.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes',
      cancelButtonText: 'Cancel',
      customClass: {
        confirmButton: 'btn btn-danger me-3',
        cancelButton: 'btn btn-label-secondary'
      },
      buttonsStyling: false
    }).then(function (result) {
      if (result.value) {
        $.ajax({
          url: bulkdelete,
          type: 'POST',
          data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            ids: selectedIds
          },
          success: function (response) {
            if (response.success) {
              toastr.success(response.success);
              $('#bulk-delete-btn').addClass('d-none');
              loadDT('.datatables-ajax', config);
            } else {
              toastr.error(response.error || 'Deletion failed.');
            }
          },
          error: function () {
            toastr.error("Something went wrong!");
          }
        });
      }
    });
  });
});