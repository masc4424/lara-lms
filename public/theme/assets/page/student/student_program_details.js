'use strict';
//Datatable
window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';
  // if($(dt_ajax_table).length>0) {
  //   var page = $('.card-datatable').data('page'),
  //   ajaxUrl = $('.card-datatable').data('ajax-url');
  //   var config = {
  //     url: ajaxUrl,
  //     language: {
  //       searchPlaceholder: "Search "+page.toLowerCase()+" here",
  //     },
  //     columns: [
  //       {data: 'program_student_id', width: '5%', searchable: false,visible: false,},
  //       {data: 'program_name', name: 'program_name', width: '15%'},
  //       {data: 'roll_no', name: 'roll_no', width: '15%'},
  //       {data: 'school_type', name: 'school_type', width: '15%'},
  //       {data: 'section_name', name: 'section_name', width: '10%'},
  //       {data: 'stream_name', name: 'stream_name', width: '10%'},
  //       {data: 'action', width: '15%', orderable: false, searchable: false,visible: false, className: "text-center"}
  //     ],
  //     columnDefs: [
  //       {
  //         targets: 0,
  //         searchable: false,
  //         orderable: false,
  //         visible:false,
  //         render: function (data, type, full, meta) {
  //           return '<input type="checkbox" class="dt-checkboxes form-check-input" name="user_id[]" value="'+full.id+'">';
  //         },
  //         checkboxes: {
  //           selectRow: true,
  //           selectAllRender: '<input type="checkbox" class="form-check-input">'
  //         }
  //       },
  //       { 
  //         //targets: 3, 
  //         orderable:  false
  //       }
  //     ],
  //     order: [],
  //     select: {
  //       style: 'multi',
  //       selector: 'td:first-child .dt-checkboxes'
  //     }
  //   };
  //   loadDT(dt_ajax_table, config);
  // }

  if($(dt_ajax_table).length>0) {
    var page = $('.card-datatable').data('page'),
    ajaxUrl = $('.card-datatable').data('ajax-url');
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'program_student_id', width: '5%', searchable: false, visible: false},
        {data: 'program_name', name: 'program_name', width: '40%'},
        {data: 'semester_name', name: 'semester_name', width: '30%'},
        {data: 'enrolled_on', name: 'enrolled_on', width: '30%'},
      ],
      columnDefs: [
        {
          targets: 0,
          searchable: false,
          orderable: false,
          visible: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="program_student_id[]" value="'+full.program_student_id+'">';
          },
          checkboxes: {
            selectRow: true,
            selectAllRender: '<input type="checkbox" class="form-check-input">'
          }
        },
        { 
          targets: [1, 2, 3], 
          orderable: false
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