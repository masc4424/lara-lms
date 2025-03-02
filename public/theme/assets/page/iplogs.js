'use strict';
loadDatePicker();
loadSelect2();
//Datatable
$(function () {
  var dt_ajax_table = '.datatables-ajax';
  if ($(dt_ajax_table).length>0) {
    var page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search logs here",
      },
      columns: [
        // {data: 'term_id', name: 'term_id', width: '5%'},
        {data: 'id', name: 'id', width: '10%'},
        {data: 'user_name', name: 'user_name', width: '30%'},
        {data: 'date_time', name: 'date_time', width: '25%'},
        {data: 'action_taken', name: 'action_taken', width: '20%'},
        {data: 'category', name: 'category', width: '15%'},
        {data: 'ip_address', name: 'ip_address', width: '20%'},
        {data: 'location', name: 'location', width: '20%'},

        {data: 'user_agent', name: 'user_agent', width: '20%'}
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
      category: $('#category').val(),
      user_id: $('#user_id').val(),
      created_at: $('#created_at').val(),
      updated_at: $('#updated_at').val(),
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });
  

});