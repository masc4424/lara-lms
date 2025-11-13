'use strict';

var exam_type = 'e';
var dt_ajax_table = '.datatables-ajax-' + exam_type;
var dataTable = null;
var validator = null;

// Initialize page
window.onload = (function () {
  // Initialize select2 dropdowns
  loadSelect2();
  
  // Initialize validation
  initializeValidation();
  
  // Initialize empty datatable (no data loaded initially)
  initializeEmptyDataTable();
  
  // Form submit event for search
  $(document).on('submit', '#searchForm', function(e) {
    e.preventDefault();
    e.stopPropagation();
    
    // Manually trigger validation on the required field
    var isValid = $('#examination_schedule_id').valid();
    
    if (isValid) {
      // Re-enable button just in case
      $('#search').prop('disabled', false);
      loadDataTable();
    }
    
    return false;
  });

  // Tab change event
  $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
    exam_type = $(e.target).data("exam-type");
    dt_ajax_table = '.datatables-ajax-' + exam_type;
    initializeEmptyDataTable();
  });
  
  // Reset button click event
  $(document).on('click', '#searchForm button[type="reset"]', function(e) {
    e.preventDefault();
    setTimeout(function() {
      validator.resetForm();
      $('#examination_schedule_id').removeClass('is-invalid is-valid');
      $('#examination_schedule_id').val('').trigger('change');
      $('#university_program_id').val('').trigger('change');
      $('#program_id').val('').trigger('change');
      $('#mst_courses_id').val('').trigger('change');
      
      // Disable Print All button
      $('#printAll').prop('disabled', true);
      
      // Clear and reload empty datatable
      if (dataTable) {
        dataTable.destroy();
        initializeEmptyDataTable();
      }
    }, 10);
  });
  
  // Print All button click event
  $(document).on('click', '#printAll', function(e) {
    e.preventDefault();
    
    if ($(this).prop('disabled')) {
      return false;
    }
    
    // Get all filter values
    var examination_schedule_id = $('#examination_schedule_id').val();
    var university_program_id = $('#university_program_id').val();
    var program_id = $('#program_id').val();
    var mst_courses_id = $('#mst_courses_id').val();
    
    // Build print URL with all filters
    // var printUrl = "{{ route('attendance_sheet_print.print_all') }}";
    // printUrl += "?examination_schedule_id=" + examination_schedule_id;
    
    // if (university_program_id) {
    //   printUrl += "&university_program_id=" + university_program_id;
    // }
    
    // if (program_id) {
    //   printUrl += "&program_id=" + program_id;
    // }
    
    // if (mst_courses_id) {
    //   printUrl += "&mst_courses_id=" + mst_courses_id;
    // }
    
    // Open print URL in new window
    window.open(printUrl, '_blank');
  });
});

// Initialize jQuery Validate - Only Schedule required
function initializeValidation() {
  validator = $('#searchForm').validate({
    rules: {
      examination_schedule_id: {
        required: true
      }
    },
    messages: {
      examination_schedule_id: {
        required: "Please select a Schedule"
      }
    },
    errorElement: 'div',
    errorClass: 'invalid-feedback',
    errorPlacement: function(error, element) {
      error.addClass('d-block');
      element.closest('.col-md-3').append(error);
    },
    highlight: function(element) {
      $(element).addClass('is-invalid').removeClass('is-valid');
    },
    unhighlight: function(element) {
      $(element).removeClass('is-invalid').addClass('is-valid');
    },
    // Add this to prevent button disabling
    disabled: false
  });
  
  // Validate on select2 change
  $('#examination_schedule_id').on('change', function() {
    $(this).valid();
  });
}

// Initialize empty datatable structure
function initializeEmptyDataTable() {
  var page = $('.card-datatable[data-exam-type="' + exam_type + '"]').data('page');
  
  if (dt_ajax_table.length > 0) {
    var config = {
      url: $('.card-datatable[data-exam-type="' + exam_type + '"]').data('ajax-url'),
      language: {
        searchPlaceholder: "Search " + page.toLowerCase() + " here",
      },
      data: {
        datatable: true,
        exam_type: exam_type,
        empty_initial: true
      },
      columns: [
        {data: 'exam_schedule_foil_id', width: '5%'},
        {data: 'schedule_title', name: 'schedule_title', width: '18%'},
        {data: 'course_name', name: 'course_name', width: '10%'},
        {data: 'venue_name', name: 'venue_name', width: '18%'},
        {data: 'foil_no', name: 'foil_no', width: '18%'},
        {data: 'student', name: 'student', width: '8%'},
        {data: 'action', name: 'action', width: '15%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs: [
        {
          targets: 0,
          searchable: false,
          orderable: false,
          visible: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="user_id[]" value="' + (full.examination_id || '') + '">';
          },
          checkboxes: {
            selectRow: true,
            selectAllRender: '<input type="checkbox" class="form-check-input">'
          }
        },
        { 
          targets: 5, 
          orderable: false
        }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      },
      deferRender: true,
      processing: false,
      serverSide: false,
      searching: false,
      paging: false,
      info: false
    };
    
    if (dataTable) {
      dataTable.destroy();
    }
    
    dataTable = $(dt_ajax_table).DataTable(config);
    dataTable.clear().draw();
  }
}

// Load datatable with actual data based on filters
function loadDataTable() {
  var page = $('.card-datatable[data-exam-type="' + exam_type + '"]').data('page');
  
  if (dt_ajax_table.length > 0) {
    var config = {
      url: $('.card-datatable[data-exam-type="' + exam_type + '"]').data('ajax-url'),
      language: {
        searchPlaceholder: "Search " + page.toLowerCase() + " here",
      },
      data: {
        datatable: true,
        exam_type: exam_type,
        examination_schedule_id: $('#examination_schedule_id').val(),
        university_program_id: $('#university_program_id').val(),
        program_id: $('#program_id').val(),
        mst_courses_id: $('#mst_courses_id').val()
      },
      columns: [
        {data: 'exam_schedule_foil_id', width: '5%'},
        {data: 'schedule_title', name: 'schedule_title', width: '18%'},
        {data: 'course_name', name: 'course_name', width: '10%'},
        {data: 'venue_name', name: 'venue_name', width: '18%'},
        {data: 'foil_no', name: 'foil_no', width: '18%'},
        {data: 'student', name: 'student', width: '8%'},
        {data: 'action', name: 'action', width: '15%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs: [
        {
          targets: 0,
          searchable: false,
          orderable: false,
          visible: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="user_id[]" value="' + full.examination_id + '">';
          },
          checkboxes: {
            selectRow: true,
            selectAllRender: '<input type="checkbox" class="form-check-input">'
          }
        },
        { 
          targets: 5, 
          orderable: false
        }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      },
      processing: true,
      serverSide: true,
      searching: true,
      paging: true,
      info: true,

      // ✅ Enable Print All when data loads
      drawCallback: function(settings) {
        const table = $(this).DataTable();
        const hasRows = table.rows().count() > 0;
        $('#printAll').prop('disabled', !hasRows);
      }
    };
    
    // Destroy and reload
    if (dataTable) {
      dataTable.destroy();
    }

    // Initialize directly (avoid loadDT wrapper)
    dataTable = $(dt_ajax_table).DataTable(config);
  }
}
