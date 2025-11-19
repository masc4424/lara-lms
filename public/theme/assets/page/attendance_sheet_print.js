'use strict';

loadSelect2();
loadDateTimePicker();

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
        {data: 'exam_schedule_foil_id', name: 'exam_schedule_foil_id', width: '5%'},
        {data: 'schedule_title', name: 'schedule_title', width: '10%'},
        {data: 'course_name', name: 'course_name', width: '20%'},
        {data: 'venue_name', name: 'venue_name', width: '10%'},
        {data: 'foil_no', name: 'foil_no', width: '10%'},
        {data: 'student', name: 'student', width: '10%'},
        {data: 'action', name: 'action', width: '10%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs: [
        {
          // For Checkboxes
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="exam_schedule_foil_id[]" data-tab="#navs-justified-profile" value="'+data+'">';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#navs-justified-profile">'
          }
        },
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
      examination_schedule_id: $('#examination_schedule_id').val(),
      university_program_id: $('#university_program_id').val(),
      program_id: $('#program_id').val(),
      mst_courses_id: $('#mst_courses_id').val(),
      datetime: $('#datetime').val(),

      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });

  $(document).on('change', '.dt-checkboxes', function () {
    let selected = $('.dt-checkboxes:checked').length;
    if (selected > 0) {
      $('#printAll').removeAttr('disabled');
    } else {
      $('#printAll').attr('disabled', true);
    }
  });

  $(document).on('change', 'thead .form-check-input', function () {
    let selected = $('.dt-checkboxes:checked').length;
    if (selected > 0) {
      $('#printAll').removeAttr('disabled');
    } else {
      $('#printAll').attr('disabled', true);
    }
  });

  $(document).on('click', '#printAll', function () {
    let ids = [];
    $('.dt-checkboxes:checked').each(function () {
      ids.push($(this).val());
    });

    let url = "/attendance_sheet_print/bulk-print?ids=" + ids.join(",");
    window.open(url);
  });
});