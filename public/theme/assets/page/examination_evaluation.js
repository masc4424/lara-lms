'use strict';

window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';
  if($(dt_ajax_table).length>0) {
    var ajaxUrl = $(dt_ajax_table).data('ajax-url');
    var page = $(dt_ajax_table).data('page');
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'name', name: 'name', width: '25%'},
        {data: 'course_name', name: 'course_name', width: '25%'},
        {data: 'schedule', name: 'schedule', width: '20%'},
        
        {data: 'duration', name: 'duration', width: '10%', visible:false},
        {data: 'foil_no', name: 'foil_no', width: '10%'},
        {data: 'total_foil_student', name: 'total_foil_student', width: '10%'},
        // {data: 'is_active', name: 'is_active', width: '10%', visible:false},
        {data: 'marks', name: 'marks', width: '10%', visible:false},
        {data: 'action', name: 'action', width: '25%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs  : [
        {
          // targets: 6,
          // render: function (data, type, full, meta) {
          //   var $status_number = full['is_active'];
          //   var $status = {
          //     'c': { title: 'Checked', class: ' bg-label-success' },
          //     'n': { title: 'Unchecked', class: ' bg-label-danger' },
          //     'p': { title: 'In Progress', class: ' bg-label-warning' },
          //   };
          //   if (typeof $status[$status_number] === 'undefined') {
          //     return data;
          //   }
          //   return (
          //     '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
          //   );
          // }
        },
        { 
          targets: 7 , 
          orderable:  false,
        }
      ],
      order: []
    };
    loadDT(dt_ajax_table, config);
  }

  $(document).on('click', '#search', function() {
    config.data = {
 
      exam_name: $('#exam_name').val(),
      sort_by : $('#sort_by').val(),
      status : $('#status').val(),
    
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });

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
  loadSelect2();
});