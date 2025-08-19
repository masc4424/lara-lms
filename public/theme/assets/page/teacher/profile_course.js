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
        {data: 'course_code', name: 'course_code', width: '15%'},
        {data: 'title', name: 'title', width: '25%'},
        {data: 'is_active', name: 'is_active', width: '15%'},
      ],
      columnDefs: [
   
        {
          targets: 2,
          render: function (data, type, full, meta) {
            var $status_number = full['is_active'];
            var $status = {
              'y': { title: 'Published', class: ' bg-label-success' },
              'n': { title: 'Unpublished', class: ' bg-label-danger' },
            };
            if (typeof $status[$status_number] === 'undefined') {
              return data;
            }
            return (
              '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
            );
          }
        },
      ],
      order: []
    };
    loadDT(dt_ajax_table, config);
  }


  // on key up from input field
  $('input.dt-input').on('keyup', function () {
    filterColumn($(this).attr('data-column'), $(this).val());
  });

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);

});