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
        //{data: 'id', width: '5%'},
        {data: 'name_with_avatar', name: 'name', width: '10%'},
        {data: 'credit', name: 'credit', width: '10%'},
        {data: 'cgpa', name: 'cgpa', width: '10%'},
        {data: 'score', name: 'score', width: '10%'},
      ],
      // columnDefs: [
      //   {
      //     // For Checkboxes
      //     targets: 0,
      //     searchable: false,
      //     orderable: false,
      //     render: function (data, type, full, meta) {
      //       return '<input type="checkbox" class="dt-checkboxes form-check-input" name="term_id[]" data-tab="#navs-justified-profile" value="'+data+'">';
      //     },
      //     checkboxes: {
      //       selectRow: false,
      //       selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#navs-justified-profile">'
      //     }
      //   },
      // ],
      order: [],
      
    };
    loadDT(dt_ajax_table, config);
  }
});
