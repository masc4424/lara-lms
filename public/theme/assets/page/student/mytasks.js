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
        {data: 'exam_name', name: 'exam_name', width: '25%'},
        {data: 'exam_type', name: 'exam_type', width: '15%'},
        {data: 'exam_scheduled_status', name: 'exam_scheduled_status', width: '15%'},
        {data: 'end_date', name: 'end_date', width: '15%', visible:true},
        {data: 'action', name: 'action', width: '25%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs  : [
      /*  {
          targets: 2,
          render: function (data, type, full, meta) {
            var $status_number = full['is_active'];
            var $status = {
              'c': { title: 'Checked', class: ' bg-label-success' },
              'n': { title: 'Unchecked', class: ' bg-label-danger' },
              'p': { title: 'In Progress', class: ' bg-label-warning' },
            };
            if (typeof $status[$status_number] === 'undefined') {
              return data;
            }
            return (
              '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
            );
          }
        }, */
        
        {
          targets: 2,
          render: function (data, type, full, meta) {
            var $status_number = full['exam_scheduled_status'];
            var $status = {
              'completed': { title: 'Completed', class: ' bg-label-success pt-2 pb-2' },
              'upcoming': { title: 'Upcoming', class: ' bg-label-primary pt-2 pb-2' },
              'expired': { title: 'Expired', class: ' bg-label-danger pt-2 pb-2' },
              'yet_to_start': { title: 'Pending', class: ' bg-label-warning pt-2 pb-2' },
              'resume_exam': { title: 'Incomplete', class: ' bg-label-danger pt-2 pb-2' },
            };
            if (typeof $status[$status_number] === 'undefined') {
              return data;
            }
            return (
              '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
            );
          }
        },
        { 
          targets: 3 , 
          orderable:  false,
        }
      ],
      order: []
    };
    loadDT(dt_ajax_table, config);
  }

  // on key up from input field
  $('input.dt-input').on('keyup', function () {
    filterColumn($(this).attr('data-column'), $(this).val());
  });

  $(document).on('click', '#search', function() {
    config.data = {
 
      exam_name: $('#exam_name').val(),
     // sort_by : $('#sort_by').val(),
     // status : $('#status').val(),
     // exam_type : exam_type,
    
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);
  loadSelect2();
});