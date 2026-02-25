'use strict';

//Datatable
window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';
  var ajaxUrl = $('.card-datatable').data('ajax-url');

  if (dt_ajax_table.length > 0) {
    var config = {
      url: ajaxUrl,
      columns: [
        { data: 'exam_name', name: 'exam_name', width: '15%' },
        { data: 'slot', name: 'slot', width: '25%' },
        { data: 'type', name: 'type', width: '15%' },
        { data: 'students', name: 'students', width: '15%' },
        { 
          data: 'status', 
          name: 'status',
          orderable: false, 
          searchable: false,
          render: function(data, type, row) {
            return data;
          }
        },
        { 
          data: 'action', 
          name: 'action',
          orderable: false, 
          searchable: false,
          render: function(data, type, row) {
            return data;
          }
        }
      ],
      order: [[0, 'desc']],
      searching: false,
      lengthChange: false,
      info: false,
      paging: false  
    };
    loadDT(dt_ajax_table, config);
  }
});