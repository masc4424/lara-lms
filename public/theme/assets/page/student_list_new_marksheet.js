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
        { data: 'program_student_id', width: '1%' },
        {data: 'student_name', name: 'student_name', width: '30%'},
        {data: 'semester', name: 'semester', width: '30%'},
        {data: 'marksheet', name: 'marksheet', width: '20%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs: [
        {
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            var isChecked = !full.marksheet_ind_student_id ? 'checked' : '';
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="user_id[]" data-tab="#navs-justified-profile" value="' + data + '" ' + isChecked + '>';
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