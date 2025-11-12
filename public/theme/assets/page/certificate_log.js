'use strict';

loadSelect2();

// Declare globally so accessible in all scopes
var dt_ajax_table = '.datatables-ajax';
var config = {};

window.onload = (function () {
  if ($(dt_ajax_table).length > 0) {
    var page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');
    
    config = {
      ajax: {
        url: ajaxUrl,
        data: function(d) {
          d.term_id = $('#term_id').val();
          d.course_id = $('#course_id').val();
          d.section_id = $('#section_id').val();
        }
      },
      language: {
        searchPlaceholder: "Search " + page.toLowerCase() + " here",
      },
      columns: [
        {data: 'full_name', name: 'full_name', width: '20%'},
        {data: 'certificate_no', name: 'certificate_no', width: '20%'},
        {data: 'course_name', name: 'course_name', width: '20%'},
        {data: 'term_name', name: 'term_name', width: '20%'},
        {data: 'publish_date', name: 'publish_date', width: '20%'},
        {data: 'action', name: 'action', orderable: false, searchable: false, className: "text-center", width: '10%'}
      ],
      order: []
    };

    loadDT(dt_ajax_table, config);
  }
});

// ✅ Fix: `dt_ajax_table` and `config` now accessible here
$(document).on('click', '#search', function() {
  // reload DataTable with new params
  $(dt_ajax_table).DataTable().ajax.reload();
});

// Optional auto trigger if values preloaded
if($('#term_id').val()) {
  $('#term_id').change()
} else if($('#course_id').val()) {
  $('#course_id').change()
}
