'use strict';

window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';
  if ($(dt_ajax_table).length > 0) {
    var page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');
    var config = {
      ajax: ajaxUrl,
      language: {
        searchPlaceholder: "Search " + page.toLowerCase() + " here",
      },
      columns: [
        {data: 'name_with_avatar', name: 'name', width: '50%'},
        {data: 'score', name: 'score', width: '30%'},
        {data: 'grade', name: 'grade', width: '20%'},
      ],
      order: [],
      
    };
    loadDT(dt_ajax_table, config);
  }
});