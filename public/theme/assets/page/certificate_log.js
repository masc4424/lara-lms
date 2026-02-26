'use strict';

loadSelect2();
loadDatePicker();

window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';
  if ($(dt_ajax_table).length>0) {
    var page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'full_name', name: 'full_name', width: '20%'},
        {data: 'certificate_no', name: 'certificate_no', width: '20%'},
        {data: 'course_name', name: 'course_name', width: '20%'},
        {data: 'term_name', name: 'term_name', width: '20%'},
        {data: 'publish_date', name: 'publish_date', width: '20%'},
        {data: 'action', name: 'action', orderable: false, searchable: false, className: "text-center", width: '10%'}
      ],
      columnDefs: [
        
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };   
      loadDT(dt_ajax_table, config);
  }

  $(document).on('click', '#search', function() {
    config.data = {
      term_id: $('#term_id').val(),
      course_id: $('#course_id').val(),
      section_id: $('#section_id').val(),
      certificate_no: $('#certificate_no').val(),
      identification_number: $('#identification_number').val(),
      publish_date: $('#publish_date').val(),
      student_name: $('#student_name').val(),
      email: $('#email').val(),

      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });

  if($('#term_id').val()) {
    $('#term_id').change()
  } else if($('#course_id').val()) {
    $('#course_id').change()
  }
});
