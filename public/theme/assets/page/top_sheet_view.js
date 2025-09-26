window.onload = (function () {
  loadSelect2();
  loadDateTimePicker();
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
        {data: 'student_name', name: 'student_name', width: '18%'},
        {data: 'attendance', name: 'attendance', width: '10%'},
        {data: 'action', name: 'action', width: '8%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs: [
        {
          targets: 1,
          render: function(data, type, row) {
            if (!data || data === 'i') {
              return '<span class="badge bg-label-danger">Absent</span>';
            } else if (data === 'a') {
                return '<span class="badge bg-label-danger">Absent</span>';
            } else if (data === 'p') {
                return '<span class="badge bg-label-success">Present</span>';
            } else {
                return data;
            }
          }
        },
        { 
          targets: 2, 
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
  }

  $('input.dt-input').on('keyup', function () {
    filterColumn($(this).attr('data-column'), $(this).val());
  });

  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 500);

  $('.update-detail-btn').on('click', function () {
    let top_sheet_details_id = $(this).data('id');

    let data = {
      top_sheet_details_id: top_sheet_details_id,
      evaluator_recept_date: $('input[name="evaluator_recept_date"]').val(),
      evaluator_submition_date: $('input[name="evaluator_submition_date"]').val(),
      evaluator_reback_date: $('input[name="evaluator_reback_date"]').val(),
      evaluation_status: $('select[name="evaluation_status"]').val(),
      scrutinizer_recept_date: $('input[name="scrutinizer_recept_date"]').val(),
      scrutinizer_submition_date: $('input[name="scrutinizer_submition_date"]').val(),
      scrutinizer_reback_date: $('input[name="scrutinizer_reback_date"]').val(),
      scrutinizer_status: $('select[name="scrutinizer_status"]').val(),
      head_examiner_recept_date: $('input[name="head_examiner_recept_date"]').val(),
      head_examiner_submition_date: $('input[name="head_examiner_submition_date"]').val(),
      head_examiner_reback_date: $('input[name="head_examiner_reback_date"]').val(),
      head_examiner_status: $('select[name="head_examiner_status"]').val()
    };

    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"post",
      url: updateDetails,
      data: data,
      success: function (response) {
        toastr.success(response.message);
        window.location.reload();
      },
      error: function (xhr) {
        let err = xhr.responseJSON;
        toastr.error(err.message || 'An error occurred.');
      }
    });
  });

  $(document).on('click', '.change-status', function() {
    var id = $(this).data('id'),
        status = $(this).data('inverse-status'),
        ajaxUpdateStatusUrl = $(this).data('action');

    if(id && status) {
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"post",
        url: ajaxUpdateStatusUrl,
        dataType : "json",
        data: {
          foil_registration_question_papper_id: id,
          attendence_status: status
        },
        success:function(response){
          if(response.error) {
            toastr.error(response.error);
          } else { 
            toastr.success(response.success);
            loadDT(dt_ajax_table, config);
          }
        },
        error: function(xhr, status, error) {
          console.error("AJAX Error:", xhr.responseText, status, error);
          toastr.error("Something went wrong! Please try again");
        }
      });
    }   
  });
});