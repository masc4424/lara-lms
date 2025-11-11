'use strict';

loadSelect2();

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
        {data: 'full_name', name: 'full_name', width: '20%'},
        {data: 'certificate_no', name: 'certificate_no', width: '20%'},
        {data: 'course_name', name: 'course_name', width: '20%'},
        {data: 'term_name', name: 'term_name', width: '20%'},
        {data: 'publish_date', name: 'publish_date', width: '20%'},
        {data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs: [
        { 
          targets: 5, 
          orderable:  false,
        }
      ],
      order: [],
      
    };
    loadDT(dt_ajax_table, config);
  }
});

if($('#term_id').val()) {
  $('#term_id').change()
} else if($('#course_id').val()) {
  $('#course_id').change()
}