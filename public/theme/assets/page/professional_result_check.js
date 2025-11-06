'use strict';

window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax',
      ajaxUrl = $('.card-datatable').data('ajax-url');

  if ($(dt_ajax_table).length) {
    var config = {
      ajax: {
        url: ajaxUrl,
        type: "GET"
      },
      columns: [
        { data: 'full_name', name: 'full_name' },
        { data: 'credit_score', name: 'credit_score' },
        { data: 'grade', name: 'grade' },
        { data: 'action', name: 'action', title: 'Action', orderable: false, searchable: false }

      ],
      order: [],
    };
    loadDT(dt_ajax_table, config);
  }

  loadSelect2();
});
