'use strict';
 
$(document).ready(function() {
  var dt_ajax_table = '.datatables-ajax',
      $cardDatatable = $('.card-datatable');
  
  // Check if the card-datatable element exists
  if ($cardDatatable.length === 0) {
    console.error('No .card-datatable element found');
    return;
  }
  
  var page = $cardDatatable.data('page'),
      ajaxUrl = $cardDatatable.data('ajax-url');
  
  console.log('AJAX URL:', ajaxUrl);
  
  // Check if the datatables-ajax element exists
  if ($(dt_ajax_table).length === 0) {
    console.error('No .datatables-ajax table found');
    return;
  }
 
  var config = {
    processing: true,
    serverSide: true,
    ajax: ajaxUrl,
    language: {
      searchPlaceholder: "Search timetable here",
    },
    columns: [
      { data: 'name', name: 'name', width: '25%' },
      { data: 'working_days', name: 'working_days', width: '25%' },
      { data: 'slots', name: 'slots', width: '25%' },
      { data: 'status', name: 'status', width: '15%' },
      { data: 'action', name: 'action', width: '15%', orderable: false, searchable: false, className: "text-center" }
    ],
    columnDefs: [
      {
        targets: 1,
        render: function (data, type, full, meta) {
          var $status = {
            'Active': { title: 'Active', class: ' bg-label-success' },
            'Inactive': { title: 'Inactive', class: ' bg-label-danger' },
          };
 
          if (typeof $status[data] === 'undefined') {
            return data;
          }
 
          return '<span class="badge ' + $status[data].class + '">' + $status[data].title + '</span>';
        }
      },
      {
        targets: 2,
        orderable: false
      }
    ],
    order: []
  };
 
  loadDT(dt_ajax_table, config);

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