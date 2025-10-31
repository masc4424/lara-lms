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
    let $section = $(this).closest('.update-section');
    
    let data = {
      top_sheet_details_id: top_sheet_details_id
    };

    if ($section.find('input[name="evaluator_recept_date"]').length > 0) {
      data.section = 'evaluation';
      data.evaluator_recept_date = $section.find('input[name="evaluator_recept_date"]').val();
      data.evaluator_submition_date = $section.find('input[name="evaluator_submition_date"]').val();
      data.evaluator_reback_date = $section.find('input[name="evaluator_reback_date"]').val();
      data.evaluation_status = $section.find('select[name="evaluation_status"]').val();
    } 
    else if ($section.find('input[name="scrutinizer_recept_date"]').length > 0) {
      data.section = 'scrutiny';
      data.scrutinizer_recept_date = $section.find('input[name="scrutinizer_recept_date"]').val();
      data.scrutinizer_submition_date = $section.find('input[name="scrutinizer_submition_date"]').val();
      data.scrutinizer_reback_date = $section.find('input[name="scrutinizer_reback_date"]').val();
      data.scrutinizer_status = $section.find('select[name="scrutinizer_status"]').val();
    } 
    else if ($section.find('input[name="head_examiner_recept_date"]').length > 0) {
      data.section = 'head_examiner';
      data.head_examiner_recept_date = $section.find('input[name="head_examiner_recept_date"]').val();
      data.head_examiner_submition_date = $section.find('input[name="head_examiner_submition_date"]').val();
      data.head_examiner_reback_date = $section.find('input[name="head_examiner_reback_date"]').val();
      data.head_examiner_status = $section.find('select[name="head_examiner_status"]').val();
    }

    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: "post",
      url: updateDetails,
      data: data,
      success: function (response) {
        if (response.status === 'success') {
          toastr.success(response.message);
          window.location.reload();
        } else if (response.status === 'no_change') {
          toastr.warning(response.message);
        }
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