'use strict';
//Datatable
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
        {data: 'name', name: 'name', width: '10%'},
      ],
      columnDefs: [
        // {
        //   // For Checkboxes
        //   targets: 0,
        //   searchable: false,
        //   orderable: false,
        //   render: function (data, type, full, meta) {
        //     return '<input type="checkbox" class="dt-checkboxes form-check-input" name="term_id[]" data-tab="#navs-justified-profile" value="'+data+'">';
        //   },
        //   checkboxes: {
        //     selectRow: false,
        //     selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#navs-justified-profile">'
        //   }
        // },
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