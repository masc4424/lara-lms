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
        {data: 'university_program_name', name: 'university_program_name', width: '30%'},
        {data: 'program_name', name: 'program_name', width: '20%'},
        {data: 'start_date', name: 'start_date', width: '20%'},
        {data: 'end_date', name: 'end_date', width: '20%'},
        {data: 'status', name: 'status', width: '20%'},
        {data: 'action', name: 'action', width: '5%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs: [
        // {
        //   targets: 0,
        //   searchable: false,
        //   orderable: false,
        //   render: function (data) {
        //     return '<input type="checkbox" class="dt-checkboxes form-check-input row-checkbox" value="'+data+'">';
        //   },
        //   checkboxes: {
        //     selectRow: false,
        //     selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#navs-justified-profile">'
        //   }
        // },
        {
          targets: 4,
          render: function (data, type, row) {
            if (data === 'a') {
              return '<span class="badge bg-label-warning">Send for Assign</span>';
            } 
            else if (data === 'r') {
              return '<span class="badge bg-label-danger">Rejected</span>';
            } 
            else {
              return '<span class="badge bg-label-success">Approved</span>';
            }
          }
        },
        { 
          targets: 5, 
          orderable: false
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

  // on key up from input field
  $('input.dt-input').on('keyup', function () {
    filterColumn($(this).attr('data-column'), $(this).val());
  });

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 500);
});