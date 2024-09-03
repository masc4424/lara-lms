'use strict';
var exam_type = 'e';
var dt_ajax_table = '.datatables-ajax-'+exam_type;
var dt_static_table = '.datatables-static';
//Datatable
$(function () {
  var page = $('.card-datatable[data-exam-type="'+exam_type+'"]').data('page');
  if ($(dt_ajax_table).length>0) {
    var config = {
      url: $('.card-datatable[data-exam-type="'+exam_type+'"]').data('ajax-url'),
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      data: {
        datatable:true,
        exam_type:exam_type,
      },
      columns: [
        // {data: 'examination_id', width: '5%'},
        {data: 'name', name: 'name', width: '18%'},
        {data: 'assign_student', name: 'assign_student', width: '10%'},
        {data: 'schedule_exam', name: 'schedule_exam', width: '22%'},
        {data: 'examination_step_complete', name: 'examination_step_complete', width: '10%'},
        {data: 'action', name: 'action', width: '17%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs: [
        {
          targets: 3,
          render: function (data, type, full, meta) {
            var $status_number = full['examination_step_complete'];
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
        },

        { 
          targets: 0, 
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
    loadSelect2();
  }

  

  $(document).on('click', '#search', function() {
    config.data = {
 
      exam_name: $('#exam_name').val(),
      sort_by : $('#sort_by').val(),
      status : $('#status').val(),
      exam_type : exam_type,
    
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });

  

  $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
    exam_type = $(e.target).data("exam-type");
    dt_ajax_table = '.datatables-ajax-'+exam_type;
    page = $('.card-datatable[data-exam-type="'+exam_type+'"]').data('page');
    config.url = $('.card-datatable[data-exam-type="'+exam_type+'"]').data('ajax-url')
    config.language = {
      searchPlaceholder: "Search "+page.toLowerCase()+" here",
    };
    config.data = {
      datatable:true,
      exam_type:exam_type,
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

});