'use strict';
//Datatable
$(function () {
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
        {data: 'course', name: 'course', width: '50%'},
        {data: 'type', name: 'type', width: '20%'},
        {data: 'credit', name: 'credit', width: '10%'},
        {data: 'marks', name: 'marks', width: '10%'},
        {data: 'grade', name: 'grade', width: '10%'}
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