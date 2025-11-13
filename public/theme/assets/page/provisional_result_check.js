
'use strict';

window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax',
      ajaxUrl = $('.card-datatable').data('ajax-url');

  $('.card-datatable').hide();

  $('#search').on('click', function (e) {
    e.preventDefault();

    $('.card-datatable').show();

    if ($.fn.DataTable.isDataTable(dt_ajax_table)) {
      $(dt_ajax_table).DataTable().destroy();
    }

    var config = {
      ajax: {
        url: ajaxUrl,
        type: "GET",
        data: function (d) {
          d.examination_schedule_id = $('#examination_schedule_id').val();
          d.university_program_id = $('#university_program_id').val();
          d.program_id = $('#program_id').val();

          console.log("Data sent to server:", d); 
        }
      },
      columns: [
        { data: 'program_name', name: 'program_name' },
        { data: 'semester_name', name: 'semester_name' },
        { data: 'checking_status', name: 'checking_status' },
        { data: 'action', name: 'action', orderable: false, searchable: false }
      ],
      order: []
    };

    $(dt_ajax_table).DataTable(config);
  });

  $(document).on('change', '#examination_schedule_id, #university_program_id', function () {
    var exam_schedule_id = $('#examination_schedule_id').val();
    var university_program_id = $('#university_program_id').val();

    if (exam_schedule_id && university_program_id) {
      $('#search').prop('disabled', false);
    } else {
      $('#search').prop('disabled', true);
    }
  });

  loadSelect2();
});

