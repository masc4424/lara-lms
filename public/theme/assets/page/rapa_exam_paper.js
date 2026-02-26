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
        {data: 'slot', name: 'slot', width: '15%'},
        {data: 'status', name: 'status', width: '15%'},
        {data: 'action', name: 'action', width: '15%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs: [
        { 
          targets: 2, 
          orderable:  false
        },
        {
          targets: 1,
          render: function (data, type, full, meta) {
            var $status_number = full['is_examination_paper_generate'];
            var $status = {
              'on': { title: 'Generated', class: ' bg-label-success' },
              'off': { title: 'In Progress', class: ' bg-label-warning' },
              'complete': { title: 'Completed', class: ' bg-label-success' },
            };
            if (typeof $status[$status_number] === 'undefined') {
              return data;
            }
            return (
              '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
            );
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
      student_name: $('#student_name').val(),
    
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });

});