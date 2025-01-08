'use strict';
//Datatable
$(function () {
  var dt_ajax_table = '.datatables-ajax-list';
  if ($(dt_ajax_table).length>0) {
    var page = $('.card-datatable-list').data('page'),
        ajaxUrl = $('.card-datatable-list').data('ajax-url');
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'student_name', name: 'student_name', width: '10%'},
        {data: 'physics_quiz', name: 'physics_quiz', width: '10%'},
        {data: 'physics_quiz', name: 'physics_quiz', width: '10%'},
        {data: 'physics_quiz', name: 'physics_quiz', width: '10%'},
        {data: 'physics_quiz', name: 'physics_quiz', width: '10%'},
        {data: 'viva', name: 'viva', width: '10%'},
        {data: 'lab_practicals', name: 'lab_practicals', width: '10%'},
        {data: 'total_percentage', name: 'total_percentage', width: '10%'},
        {data: 'grade', name: 'grade', width: '10%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs: [        
        { 
          targets: 1, 
          orderable:  false
        }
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
      term_name: $('#term_name').val(),
    
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });

});