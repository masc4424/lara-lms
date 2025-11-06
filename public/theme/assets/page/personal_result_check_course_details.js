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
        { data: 'course', name: 'course', title: 'Course' },
        { data: 'custom_marks', name: 'custom_marks', title: 'Custom Marks' },
        { data: 'grade', name: 'grade', title: 'Grade' },
        { data: 'action', name: 'action', title: 'Action', orderable: false, searchable: false }
      ],
      order: [],
    };
    loadDT(dt_ajax_table, config);
  }

  loadSelect2();
});
