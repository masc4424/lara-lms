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
        { data: 'id', name: 'id', width: '5%' },
        { data: 'name', name: 'name', width: '20%' },
        { data: 'email', name: 'email', width: '20%' },
        { data: 'unique_id', name: 'unique_id', width: '20%' },
      ],
      columnDefs: [
        {
            // For Checkboxes
            targets: 0,
            searchable: false,
            orderable: false,
            render: function (data, type, full, meta) {
                return '<input type="checkbox" class="dt-checkboxes form-check-input" name="id[]" data-tab="#navs-justified-profile" value="' + data + '">';
            },
            checkboxes: {
                selectRow: false,
                selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#navs-justified-profile">'
            }
        }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      },
    };
    loadDT(dt_ajax_table, config);
  }
});