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
        { data: 'name', name: 'name', width: '20%' },
        { data: 'email', name: 'email', width: '20%' },
        { data: 'unique_id', name: 'unique_id', width: '20%' },
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      },
    };
    loadDT(dt_ajax_table, config);
  }
});