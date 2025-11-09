'use strict';

window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';
  var ajaxUrl = $('.card-datatable').data('ajax-url');

  if ($(dt_ajax_table).length) {
    var columns = [];
    columns.push({ data: 'student', name: 'student', orderable: false });

    // Dynamically detect how many subject columns exist
    var subjectCount = $('table thead th').length - 2; // minus student + action
    for (var i = 1; i <= subjectCount; i++) {
      columns.push({ data: 'subject_' + i, name: 'subject_' + i, orderable: false });
    }

    columns.push({ data: 'action', name: 'action', orderable: false });

    var config = {
      ajax: { url: ajaxUrl, type: "GET" },
      columns: columns,
      order: [],
    };
    loadDT(dt_ajax_table, config);
  }

  loadSelect2();
});
