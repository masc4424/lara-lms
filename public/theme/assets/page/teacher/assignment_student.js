'use strict';

$(function () {
  var dt_ajax_table = '.datatables-ajax';
  
  if ($(dt_ajax_table).length>0) {
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search student here",
      },
      columns: [
        {data: 'name', name: 'u.fname', width: '25%'},
        {data: 'is_active', width: '10%'},
        {data: 'marks', width: '10%'},
        {data: 'action', width: '25%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs  : [
        {
          targets: 2,
          render: function (data, type, full, meta) {
            return (data) ? data : '-'
          }
        },
        { 
          targets: 3, 
          orderable:  false,
        }
      ],
      order: []
    };
    loadDT(dt_ajax_table, config);
    loadSelect2();
  }

  // Change Status
  $(document).on('click', '.change-status', function() {
    var id = $(this).data('id');
    var status = $(this).data('inverse-status');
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
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);

  $(document).on('change', '.search-data', function() {
    config.data = {
      sort_by : $('#sort_by').val(),
      section : $('#section').val(),
      status : $('#status').val(),
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });

});