window.onload = (function () {
  loadSelect2();
  loadDateTimePicker();
  var dt_ajax_table = '.datatables-ajax';
  var dt_ajax_table_1 = '.datatables-ajax-1';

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

  if ($(dt_ajax_table_1).length>0) {
    var page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');
    var config1 = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'student_name', name: 'student_name', width: '18%'},
        {data: 'attendance', name: 'attendance', width: '10%'},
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
          targets: 1, 
          orderable:  false
        }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };
    loadDT(dt_ajax_table_1, config1);
  }

  $('input.dt-input').on('keyup', function () {
    filterColumn($(this).attr('data-column'), $(this).val());
  });

  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 500);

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
            location.reload();
          }
        },
        error: function(xhr, status, error) {
          console.error("AJAX Error:", xhr.responseText, status, error);
          toastr.error("Something went wrong! Please try again");
        }
      });
    }   
  });

  $(document).on('click', '.form-open', function() {
    var title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
        
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      dataType : "json",
      beforeSend:function(){ 
        $('.modal[data-id="commonModal"] .modal-title').html(title);
        $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="commonModal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="commonModal"]').modal('hide');
        } else {
          $('.modal[data-id="commonModal"] form').attr('action',data.action)
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="commonModal"] .modal-body').html(data.html);
          $('.modal[data-id="commonModal"]').modal('show');
          loadModalSelect2();
          loadDatePicker();
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })

  $(document).on('submit', '.modal[data-id="commonModal"] form', function(e) {
    e.preventDefault();
    var form = $(this),
        url = form.attr('action'),
        formData = form.serialize();

    $.ajax({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        type: "post",
        url: url,
        data: formData,
        dataType: "json",
        beforeSend: function() {
            form.find('button[type="submit"]').prop('disabled', true);
        },
        success: function(response) {
            if(response.status) {
                toastr.success(response.success);
                if(response.redirect_url) {
                    window.location.href = response.redirect_url;
                }
            } else {
                toastr.error(response.message || "Something went wrong");
            }
        },
        error: function(xhr) {
            if(xhr.responseJSON && xhr.responseJSON.errors) {
                $.each(xhr.responseJSON.errors, function(key, val) {
                    toastr.error(val[0]);
                });
            } else {
                toastr.error("Something went wrong! Please try again");
            }
        },
        complete: function() {
            form.find('button[type="submit"]').prop('disabled', false);
        }
    });
  });


  $(document).on('change', 'select[name="evaluation_status"]', function () {
    let container = $(this).closest('.evaluator');

    let received = container.find('input[name="evaluator_recept_date"]');
    let expected = container.find('input[name="evaluator_expected_submition_date"]');
    let submitted = container.find('input[name="evaluator_submition_date"]');
    let returned = container.find('input[name="evaluator_reback_date"]');

    let status = $(this).val();

    let receivedVal = received.val();
    let expectedVal = expected.val();
    let submittedVal = submitted.val();

    received.prop('disabled', true);
    expected.prop('disabled', true);
    submitted.prop('disabled', true);
    returned.prop('disabled', true);
  
    if (status === 'r') {
      received.prop('disabled', false);
      expected.prop('disabled', false);
    }

    if (status === 's' && receivedVal !== "") {
      submitted.prop('disabled', false);
    }

    if (status === 'rb' && receivedVal !== "" && submittedVal === "") {
      returned.prop('disabled', false);
    }
  });

  $(document).on('change', 'input[name="evaluator_recept_date"], input[name="evaluator_submition_date"]', function () {
    $(this).closest('.evaluator').find('select[name="evaluation_status"]').trigger('change');
  });

  $(document).on('change', 'select[name="scrutinizer_status"]', function () {
    let container = $(this).closest('.scrutinizer');

    let received = container.find('input[name="scrutinizer_recept_date"]');
    let expected = container.find('input[name="scrutinizer_expected_submition_date"]');
    let submitted = container.find('input[name="scrutinizer_submition_date"]');
    let returned = container.find('input[name="scrutinizer_reback_date"]');

    let status = $(this).val();
    
    let receivedVal = received.val();
    let expectedVal = expected.val();
    let submittedVal = submitted.val();

    received.prop('disabled', true);
    expected.prop('disabled', true);
    submitted.prop('disabled', true);
    returned.prop('disabled', true);
    
    if (status === 'r') {
      received.prop('disabled', false);
      expected.prop('disabled', false);
    }

    if (status === 's' && receivedVal !== "") {
      submitted.prop('disabled', false);
    }

    if (status === 'rb' && receivedVal !== "" && submittedVal === "") {
      returned.prop('disabled', false);
    }
  });

  $(document).on('change', 'input[name="scrutinizer_recept_date"], input[name="scrutinizer_submition_date"]', function () {
    $(this).closest('.scrutinizer').find('select[name="scrutinizer_status"]').trigger('change');
  });

  $(document).on('change', 'select[name="head_examiner_status"]', function () {
    let container = $(this).closest('.head_examiner');

    let received = container.find('input[name="head_examiner_recept_date"]');
    let expected = container.find('input[name="head_examiner_expected_submition_date"]');
    let submitted = container.find('input[name="head_examiner_submition_date"]');
    let returned = container.find('input[name="head_examiner_reback_date"]');

    let status = $(this).val();
    
    let receivedVal = received.val();
    let expectedVal = expected.val();
    let submittedVal = submitted.val();
    
    received.prop('disabled', true);
    expected.prop('disabled', true);
    submitted.prop('disabled', true);
    returned.prop('disabled', true);
    
    if (status === 'r') {
      received.prop('disabled', false);
      expected.prop('disabled', false);
    }

    if (status === 's' && receivedVal !== "") {
      submitted.prop('disabled', false);
    }

    if (status === 'rb' && receivedVal !== "" && submittedVal === "") {
      returned.prop('disabled', false);
    }
  });

  $(document).on('change', 'input[name="head_examiner_recept_date"], input[name="head_examiner_submition_date"]', function () {
    $(this).closest('.hoe').find('select[name="head_examiner_status"]').trigger('change');
  });

  $('.update-detail-btn').on('click', function (e) {
    e.preventDefault();
    
    let top_sheet_details_id = $(this).data('id');
    let section = $(this).data('section');
    
    let data = {
      top_sheet_details_id: top_sheet_details_id,
      section: section
    };

    if (section === 'evaluation') {
      let receptInput = $('#evaluator_recept_date_' + top_sheet_details_id);
      let expectedInput = $('#evaluator_expected_submition_date_' + top_sheet_details_id);
      let submitInput = $('#evaluator_submition_date_' + top_sheet_details_id);
      let rebackInput = $('#evaluator_reback_date_' + top_sheet_details_id);
      let statusSelect = $('#evaluation_status_' + top_sheet_details_id);
      
      receptInput.prop('disabled', false);
      expectedInput.prop('disabled', false);
      submitInput.prop('disabled', false);
      rebackInput.prop('disabled', false);
      
      data.evaluator_recept_date = receptInput.val();
      data.evaluator_expected_submition_date = expectedInput.val();
      data.evaluator_submition_date = submitInput.val();
      data.evaluator_reback_date = rebackInput.val();
      data.evaluation_status = statusSelect.val();

      if (data.evaluation_status === 'rb') {
        if (!data.evaluator_reback_date || data.evaluator_reback_date.trim() === '') {
          toastr.error('Returned date is required for evaluation returned status');
          return false;
        }
      }

      if (data.evaluation_status === 'r') {
        if (!data.evaluator_recept_date || data.evaluator_recept_date.trim() === '') {
          toastr.error('Received date is required for evaluation accepted status');
          return false;
        }
      }
    } 
    else if (section === 'scrutiny') {
      let scrutReceptInput = $('#scrutinizer_recept_date_' + top_sheet_details_id);
      let scrutExpectedInput = $('#scrutinizer_expected_submition_date_' + top_sheet_details_id);
      let scrutSubmitInput = $('#scrutinizer_submition_date_' + top_sheet_details_id);
      let scrutRebackInput = $('#scrutinizer_reback_date_' + top_sheet_details_id);
      let scrutStatusSelect = $('#scrutinizer_status_' + top_sheet_details_id);
      
      scrutReceptInput.prop('disabled', false);
      scrutExpectedInput.prop('disabled', false);
      scrutSubmitInput.prop('disabled', false);
      scrutRebackInput.prop('disabled', false);
      
      data.scrutinizer_recept_date = scrutReceptInput.val();
      data.scrutinizer_expected_submition_date = scrutExpectedInput.val();
      data.scrutinizer_submition_date = scrutSubmitInput.val();
      data.scrutinizer_reback_date = scrutRebackInput.val();
      data.scrutinizer_status = scrutStatusSelect.val();

      if (data.scrutinizer_status === 'rb') {
        if (!data.scrutinizer_reback_date || data.scrutinizer_reback_date.trim() === '') {
          toastr.error('Returned date is required for scrutiny returned status');
          return false;
        }
      }

      if (data.scrutinizer_status === 'r') {
        if (!data.scrutinizer_recept_date || data.scrutinizer_recept_date.trim() === '') {
          toastr.error('Received date is required for scrutiny accepted status');
          return false;
        }
      }
    }
    else if (section === 'head_examiner') {
      let headReceptInput = $('#head_examiner_recept_date_' + top_sheet_details_id);
      let headExpectedInput = $('#head_examiner_expected_submition_date_' + top_sheet_details_id);
      let headSubmitInput = $('#head_examiner_submition_date_' + top_sheet_details_id);
      let headRebackInput = $('#head_examiner_reback_date_' + top_sheet_details_id);
      let headStatusSelect = $('#head_examiner_status_' + top_sheet_details_id);
      
      headReceptInput.prop('disabled', false);
      headExpectedInput.prop('disabled', false);
      headSubmitInput.prop('disabled', false);
      headRebackInput.prop('disabled', false);
      
      data.head_examiner_recept_date = headReceptInput.val();
      data.head_examiner_expected_submition_date = headExpectedInput.val();
      data.head_examiner_submition_date = headSubmitInput.val();
      data.head_examiner_reback_date = headRebackInput.val();
      data.head_examiner_status = headStatusSelect.val();

      if (data.head_examiner_status === 'rb') {
        if (!data.head_examiner_reback_date || data.head_examiner_reback_date.trim() === '') {
          toastr.error('Returned date is required for head of examiner returned status');
          return false;
        }
      }

      if (data.head_examiner_status === 'r') {
        if (!data.head_examiner_recept_date || data.head_examiner_recept_date.trim() === '') {
          toastr.error('Received date is required for head of examiner accepted status');
          return false;
        }
      }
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
        if (section === 'evaluation' && xhr.status === 422) {
          let submitInput = $('#evaluator_submition_date_' + top_sheet_details_id);
          submitInput.val('');
          
          let datePickerInstance = submitInput[0]._flatpickr;
          if (datePickerInstance) {
            datePickerInstance.clear();
          }
          submitInput.trigger('change');

          let statusSelect = $('#evaluation_status_' + top_sheet_details_id);
          $.ajax({
            url: getTopSheetDetail,
            type: 'GET',
            data: { top_sheet_details_id: top_sheet_details_id },
            success: function (response) {
              if (response.evaluation_status) {
                statusSelect.val(response.evaluation_status).change();
              }
            }
          });
        }
        else if (section === 'scrutiny' && xhr.status === 422) {
          let submitInput = $('#scrutinizer_submition_date_' + top_sheet_details_id);
          submitInput.val('');
          
          let datePickerInstance = submitInput[0]._flatpickr;
          if (datePickerInstance) {
            datePickerInstance.clear();
          }
          submitInput.trigger('change');

          let statusSelect = $('#scrutinizer_status_' + top_sheet_details_id);
          $.ajax({
            url: getTopSheetDetail,
            type: 'GET',
            data: { top_sheet_details_id: top_sheet_details_id },
            success: function (response) {
              if (response.scrutinizer_status) {
                statusSelect.val(response.scrutinizer_status).change();
              }
            }
          });
        } else if (section === 'head_examiner' && xhr.status === 422) {
          let submitInput = $('#head_examiner_submition_date_' + top_sheet_details_id);
          submitInput.val('');
          
          let datePickerInstance = submitInput[0]._flatpickr;
          if (datePickerInstance) {
            datePickerInstance.clear();
          }
          submitInput.trigger('change');

          let statusSelect = $('#head_examiner_status_' + top_sheet_details_id);
          $.ajax({
            url: getTopSheetDetail,
            type: 'GET',
            data: { top_sheet_details_id: top_sheet_details_id },
            success: function (response) {
              if (response.head_examiner_status) {
                statusSelect.val(response.head_examiner_status).change();
              }
            }
          });
        }
        toastr.error(err.message || 'An error occurred.');
      }
    });
  });

  setTimeout(function() {
    // Check Evaluation Update Button
    $('.update-detail-btn[data-section="evaluation"]').each(function() {
      let top_sheet_details_id = $(this).data('id');
      let submitInput = $('#evaluator_submition_date_' + top_sheet_details_id);
      
      if (submitInput.val() !== '' && submitInput.val() !== null) {
        $(this).prop('disabled', true);
      }
    });

    // Check Scrutiny Update Button
    $('.update-detail-btn[data-section="scrutiny"]').each(function() {
      let top_sheet_details_id = $(this).data('id');
      let submitInput = $('#scrutinizer_submition_date_' + top_sheet_details_id);
      
      if (submitInput.val() !== '' && submitInput.val() !== null) {
        $(this).prop('disabled', true);
      }
    });

    // Check Head Examiner Update Button
    $('.update-detail-btn[data-section="head_examiner"]').each(function() {
      let top_sheet_details_id = $(this).data('id');
      let submitInput = $('#head_examiner_submition_date_' + top_sheet_details_id);
      
      if (submitInput.val() !== '' && submitInput.val() !== null) {
        $(this).prop('disabled', true);
      }
    });
  }, 500);
});