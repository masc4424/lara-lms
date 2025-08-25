'use strict';

$(function () {

  var dt_ajax_table1 = '.datatables-ajax-1';
  var dt_ajax_table2 = '.datatables-ajax-2';
  var dt_ajax_table3 = '.datatables-ajax-3';
  var dt_ajax_table4 = '.datatables-ajax-4';
  
  if ($(dt_ajax_table1).length) {
    var config1 = {
      url: ajaxUrl,
      // language: {
      //   searchPlaceholder: "Search "+page.toLowerCase()+" here",
      // },
      columns: [
        {data: 'session_name', name: 'session_name', width: '30%'},
        {data: 'total_mentee', name: 'total_mentee', width: '10%'},
        {data: 'start_time', name: 'start_time', width: '20%'},
        {data: 'end_time', name: 'end_time', width: '20%'},
        {data: 'status', name: 'status', width: '5%'},
        {data: 'action', name: 'action', width: '15%'},
      ],
      columnDefs  : [
        {
          targets: 4,
          render: function (data, type, row) {
            if (data === 'r') {
              return '<span class="badge bg-label-success">Running</span>';
            } else if (data === 'u') {
              return '<span class="badge bg-label-info">Upcoming</span>';
            } else {
              return '<span class="badge bg-label-secondary text-black">Completed</span>';
            }
          }
        },
        { 
          targets: 5, 
          orderable:  false,
        }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };
    var config2 = {
      url: ajaxUrl2,
      // language: {
      //   searchPlaceholder: "Search "+page.toLowerCase()+" here",
      // },
      columns: [
        {data: 'session_name', name: 'session_name', width: '30%'},
        {data: 'total_mentee', name: 'total_mentee', width: '10%'},
        {data: 'start_time', name: 'start_time', width: '20%'},
        {data: 'end_time', name: 'end_time', width: '20%'},
        {data: 'status', name: 'status', width: '5%'},
        {data: 'action', name: 'action', width: '15%'},
      ],
      columnDefs  : [
        {
          targets: 4,
          render: function (data, type, row) {
            if (data === 'r') {
              return '<span class="badge bg-label-success">Running</span>';
            } else if (data === 'u') {
              return '<span class="badge bg-label-info">Upcomming</span>';
            } else {
              return '<span class="badge bg-label-secondary">Completed</span>';
            }
          }
        },
        { 
          targets: 5, 
          orderable:  false,
        }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };
    var config3 = {
      url: ajaxUrl3,
      // language: {
      //   searchPlaceholder: "Search "+page.toLowerCase()+" here",
      // },
      columns: [
        {data: 'session_name', name: 'session_name', width: '30%'},
        {data: 'total_mentee', name: 'total_mentee', width: '10%'},
        {data: 'start_time', name: 'start_time', width: '20%'},
        {data: 'end_time', name: 'end_time', width: '20%'},
        {data: 'status', name: 'status', width: '5%'},
        {data: 'action', name: 'action', width: '15%'},
      ],
      columnDefs  : [
        {
          targets: 4,
          render: function (data, type, row) {
            if (data === 'r') {
              return '<span class="badge bg-label-success">Running</span>';
            } else if (data === 'u') {
              return '<span class="badge bg-label-info">Upcomming</span>';
            } else {
              return '<span class="badge bg-label-secondary">Completed</span>';
            }
          }
        },
        { 
          targets: 5, 
          orderable:  false,
        }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };
    var config4 = {
      url: ajaxUrl4,
      // language: {
      //   searchPlaceholder: "Search "+page.toLowerCase()+" here",
      // },
      columns: [
        {data: 'session_name', name: 'session_name', width: '30%'},
        {data: 'total_mentee', name: 'total_mentee', width: '10%'},
        {data: 'start_time', name: 'start_time', width: '20%'},
        {data: 'end_time', name: 'end_time', width: '20%'},
        {data: 'status', name: 'status', width: '5%'},
        {data: 'action', name: 'action', width: '15%'},
      ],
      columnDefs  : [
        {
          targets: 4,
          render: function (data, type, row) {
            if (data === 'r') {
              return '<span class="badge bg-label-success">Running</span>';
            } else if (data === 'u') {
              return '<span class="badge bg-label-info">Upcomming</span>';
            } else {
              return '<span class="badge bg-label-secondary">Completed</span>';
            }
          }
        },
        { 
          targets: 5, 
          orderable:  false,
        }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };

    if(is_new == 'all')
    {
      loadDT(dt_ajax_table1, config1);
    }
    else if(is_new == 'running')
    {
      loadDT(dt_ajax_table2, config2);
    }
    else if(is_new == 'upcoming')
    {
      loadDT(dt_ajax_table3, config3);
    }
    else
    {
      loadDT(dt_ajax_table4, config4);
    }
  }

  $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
  var table = $(e.target).data("table")
    if (table == 2) {
      loadDT(dt_ajax_table2, config2);
    } 
    else if (table == 3) {
      loadDT(dt_ajax_table3, config3);
    }
    else if (table == 4) {
      loadDT(dt_ajax_table4, config4);
    } else {
      loadDT(dt_ajax_table1, config1);
    }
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
});