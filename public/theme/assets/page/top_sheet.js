//Datatable
window.onload = (function () {
  loadSelect2();
  var dt_ajax_table = '.datatables-ajax';
  var dt_ajax_table_1 = '.datatables-ajax-1';
  
  var page      = $('.card-datatable').data('page');
  var ajaxUrl   = $('.card-datatable').data('ajax-url');
  var finalRole = parseInt($('.card-datatable').data('final-role'));

  function buildColumnsAndHeadings() {
    let columns = [];
    let headings = [];

    function push(col, title) {
      columns.push(col);
      headings.push(`<th>${title}</th>`);
    }

    push({data:'action', orderable:false, searchable:false, className:"text-center"}, 'Actions');
    push({data:'download_foil', orderable:false, searchable:false, className:"text-center"}, 'Download Foil');
    push({data:'schedule_title'}, 'Schedule Name');
    push({data:'course_name'}, 'Course Name');
    push({data:'course_code'}, 'Course Code');
    push({data:'foil_number'}, 'Foil No');
    push({data:'number_of_student'}, 'No of Student');
    push({data:'evaluation_status'}, 'Status of Evaluation');

    if (finalRole >= 2) {
      push({data:'scrutinizer_status'}, 'Status of scrutiny');
    }

    if (finalRole == 3) {
      push({data:'head_examiner_status'}, 'Status of Head of Examiner ');
    }

    push({data:'evaluator'}, 'Evaluator');
    push({data:'evaluator_recept_date'}, 'Evaluation Receive Date');
    push({data:'evaluator_submition_date'}, 'Evaluation Submit Date');
    push({data:'evaluator_reback_date'}, 'Evaluation Return Date');

    if (finalRole >= 2) {
      push({data:'scrutinizer'}, 'Scrutinizer');
      push({data:'scrutinizer_recept_date'}, 'scrutiny Receive Date');
      push({data:'scrutinizer_submition_date'}, 'scrutiny Submit Date');
      push({data:'scrutinizer_reback_date'}, 'scrutiny Return Date');
    }

    if (finalRole == 3) {
      push({data:'head_examiner'}, 'Head of Examiner');
      push({data:'head_examiner_recept_date'}, 'Head of Examiner Receive Date');
      push({data:'head_examiner_submition_date'}, 'Head of Examiner Submit Date');
      push({data:'head_examiner_reback_date'}, 'Head of Examiner Return Date');
    }

    let thead = `<tr>${headings.join('')}</tr>`;
    $(dt_ajax_table + ' thead').html(thead);

    return columns;
  }

  function buildColumnDefs() {

    let defs = [];
    let statusIndexes = [];

    let idx = 7;
    statusIndexes.push(idx);

    if (finalRole >= 2) statusIndexes.push(++idx);
    if (finalRole == 3) statusIndexes.push(++idx);

    statusIndexes.forEach(i => {
      defs.push({
        targets: i,
        render: function (data) {
          if (!data || data === 'i')
            return '<span class="badge bg-label-secondary">Initial</span>';
          if (data === 'a')
            return '<span class="badge bg-label-warning">Receipt</span>';
          if (data === 'r')
            return '<span class="badge bg-label-primary">Accepted</span>';
          if (data === 'rb')
            return '<span class="badge bg-label-danger">Reback</span>';
          if (data === 's')
            return '<span class="badge bg-label-success">Submitted</span>';
          return data;
        }
      });
    });

    defs.push({
      targets: '_all',
      render: function (data) {
        return data ? data : '-';
      }
    });

    return defs;
  }

  let config = {
    url: ajaxUrl,
    language: {
      searchPlaceholder: "Search " + page.toLowerCase() + " here",
    },
    columns: buildColumnsAndHeadings(),
    columnDefs: buildColumnDefs(),
    order: [],
    processing: true,
    serverSide: true
  };

  if ($(dt_ajax_table).length) {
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
        {data: 'action', name: 'action', width: '5%', orderable: false, searchable: false, className: "text-center"},
        {data: 'download_foil', name: 'download_foil', width: '5%', orderable: false, searchable: false, className: "text-center"},
        {data: 'schedule_title', name: 'schedule_title', width: '30%'},
        {data: 'course_name', name: 'course_name', width: '30%'},
        {data: 'course_code', name: 'course_code', width: '30%'},
        {data: 'foil_number', name: 'foil_number', width: '30%'},
        {data: 'number_of_student', name: 'number_of_student', width: '30%'},
        // {data: 'evaluation_status', name: 'evaluation_status', width: '30%'},
        {data: 'scrutinizer_status', name: 'scrutinizer_status', width: '30%'},
        {data: 'head_examiner_status', name: 'head_examiner_status', width: '30%'},
        // {data: 'evaluator', name: 'evaluator', width: '30%', className:"d-none"},
        // {data: 'evaluator_recept_date', name: 'evaluator_recept_date', width: '30%', className:"d-none"},
        // {data: 'evaluator_submition_date', name: 'evaluator_submition_date', width: '30%', className:"d-none"},
        // {data: 'evaluator_reback_date', name: 'evaluator_reback_date', width: '30%', className:"d-none"},
        {data: 'scrutinizer', name: 'scrutinizer', width: '30%'},
        {data: 'scrutinizer_recept_date', name: 'scrutinizer_recept_date', width: '30%'},
        {data: 'scrutinizer_submition_date', name: 'scrutinizer_submition_date', width: '30%'},
        {data: 'scrutinizer_reback_date', name: 'scrutinizer_reback_date', width: '30%'},
        {data: 'head_examiner', name: 'head_examiner', width: '30%'},
        {data: 'head_examiner_recept_date', name: 'head_examiner_recept_date', width: '30%'},
        {data: 'head_examiner_submition_date', name: 'head_examiner_submition_date', width: '30%'},
        {data: 'head_examiner_reback_date', name: 'head_examiner_reback_date', width: '30%'},
      ],
      columnDefs: [ 
        // {
        //   targets: 7,
        //   render: function(data, type, row) {
        //     if (!data || data === 'i') {
        //       return '<span class="badge bg-label-secondary">Initial</span>';
        //     } else if (data === 'a') {
        //         return '<span class="badge bg-label-warning">Receipt</span>';
        //     } else if (data === 'r') {
        //         return '<span class="badge bg-label-primary">Accepted</span>';
        //     } else if (data === 'rb') {
        //         return '<span class="badge bg-label-danger">Reback</span>';
        //     } else if (data === 's') {
        //         return '<span class="badge bg-label-success">Submitted</span>';
        //     } else {
        //         return data;
        //     }
        //   }
        // },
        {
          targets: 7,
          render: function(data, type, row) {
            if (!data || data === 'i') {
              return '<span class="badge bg-label-secondary">Initial</span>';
            } else if (data === 'a') {
                return '<span class="badge bg-label-warning">Receipt</span>';
            } else if (data === 'r') {
                return '<span class="badge bg-label-primary">Accepted</span>';
            } else if (data === 'rb') {
                return '<span class="badge bg-label-danger">Reback</span>';
            } else if (data === 's') {
                return '<span class="badge bg-label-success">Submitted</span>';
            } else {
                return data;
            }
          }
        },
        {
          targets: 8,
          render: function(data, type, row) {
            if (!data || data === 'i') {
              return '<span class="badge bg-label-secondary">Initial</span>';
            } else if (data === 'a') {
                return '<span class="badge bg-label-warning">Receipt</span>';
            } else if (data === 'r') {
                return '<span class="badge bg-label-primary">Accepted</span>';
            } else if (data === 'rb') {
                return '<span class="badge bg-label-danger">Reback</span>';
            } else if (data === 's') {
                return '<span class="badge bg-label-success">Submitted</span>';
            } else {
                return data;
            }
          }
        }, 
        {
          targets: 10,
          render: function(data) { return data ? data : '-'; }
        },
        {
          targets: 11,
          render: function(data) { return data ? data : '-'; }
        },
        {
          targets: 12,
          render: function(data) { return data ? data : '-'; }
        },
        {
          targets: 13,
          render: function(data) { return data ? data : '-'; }
        },
        {
          targets: 14,
          render: function(data) { return data ? data : '-'; }
        },
        {
          targets: 15,
          render: function(data) { return data ? data : '-'; }
        },
        {
          targets: 16,
          render: function(data) { return data ? data : '-'; }
        }
        // {
        //   targets: 17,
        //   render: function(data) { return data ? data : '-'; }
        // },
        // {
        //   targets: 18,
        //   render: function(data) { return data ? data : '-'; }
        // },
        // {
        //   targets: 19,
        //   render: function(data) { return data ? data : '-'; }
        // },
        // {
        //   targets: 20,
        //   render: function(data) { return data ? data : '-'; }
        // },
        // {
        //   targets: 21,
        //   render: function(data) { return data ? data : '-'; }
        // }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };   
    loadDT(dt_ajax_table_1, config1);
  }

  $(document).on('click', '#search', function() {
    config.data = {
      examination_schedule_id: $('#examination_schedule_id').val(),
      mst_courses_id: $('#mst_courses_id').val(),
      course_code: $('#course_code').val(),
      evaluation_status: $('#evaluation_status').val(),
      scrutinizer_status: $('#scrutinizer_status').val(),
      head_examiner_status: $('#head_examiner_status').val(),
      datatable: true
    };
    loadDT(dt_ajax_table, config);
  });

  $(document).on('click', '#search', function() {
    config1.data = {
      examination_schedule_id: $('#examination_schedule_id').val(),
      mst_courses_id: $('#mst_courses_id').val(),
      course_code: $('#course_code').val(),
      evaluation_status: $('#evaluation_status').val(),
      scrutinizer_status: $('#scrutinizer_status').val(),
      head_examiner_status: $('#head_examiner_status').val(),
      datatable: true
    };
    loadDT(dt_ajax_table_1, config1);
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
  }, 500);

  // Get Form
  $(document).on('click', '.form-open', function() {
    var title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
        type = $(this).data('type');
        $table = $(this).closest('table');
        isTable1 = $table.hasClass('datatables-ajax-1');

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
          if (isTable1) {
            loadDT(dt_ajax_table_1, config1);
          } else {
            loadDT(dt_ajax_table, config);
          }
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
});