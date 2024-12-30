'use strict';

$(function () {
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
        {data: 'checkbox', name: 'checkbox', orderable: false, searchable: false, width: '5%'},
        {data: 'name_with_avatar', name: 'name', width: '10%'},
        {data: 'score', name: 'score', width: '10%'},
        {data: 'grade', name: 'grade', width: '10%'},
        {data: 'action', name: 'action', width: '10%', orderable: false, searchable: false, className: "text-center"}
      ],
      order: [],
      
    };
    loadDT(dt_ajax_table, config);
  }
});
