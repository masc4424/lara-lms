'use strict';
window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax',
      page = $('.card-datatable').data('page'),
      ajaxUrl = $('.card-datatable').data('ajax-url');
      console.log(ajaxUrl);

    if ($(dt_ajax_table).length > 0) {
    var config = {
        processing: true,
        serverSide: true,
        ajax: ajaxUrl,
        language: {
          searchPlaceholder: "Search timetable here",
        },
        columns: [
          { data: 'name', name: 'name', width: '25%' },
          { data: 'working_days', name: 'working_days', width: '20%' },
          { data: 'slots', name: 'slots', width: '15%' },
          { data: 'status', name: 'status', width: '15%' },
          { data: 'action', name: 'action', width: '15%', orderable: false, searchable: false, className: "text-center" }
        ],
        columnDefs: [
          {
            targets: 3,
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
            targets: 4, 
            orderable: false 
          }
        ],
        order: []
    };

    loadDT(dt_ajax_table, config);
    }
});