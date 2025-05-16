'use strict';

$(function () {
  var dt_basic_table = $('.datatables-basic'),
      dt_basic;

  if (typeof term_id !== 'undefined' && term_id !== '') {
    $('#term_id').change();
  }

  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 300);

  loadSelect2();

  $.validator.setDefaults({
    submitHandler: function(form) {
      var data = $(form).serialize();
      
      initializeDataTable(data);
      
      if (history.pushState) {
        var newUrl = window.location.protocol + "//" + window.location.host + 
                     window.location.pathname + '?' + data;
        window.history.pushState({ path: newUrl }, '', newUrl);

        window.location.reload();
      }
      
      return false;
    }
  });
  
  $('#validation-form').validate({
    rules: {
      program_id: {
        required: true,
      },
      term_id: {
        required: true,
      },
      examination_schedule_id: {
        required: true,
      },
      university_program_id: {
        required: true,
      }
    },
    messages: {
      program_id: {
        required: "Please select a program",
      },
      term_id: {
        required: "Please select a term",
      },
      examination_schedule_id: {
        required: "Please select a schedule",
      },
      university_program_id: {
        required: "Please select a university program",
      }
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });

  if ($('#program_id').val()) {
    $('#program_id').change();
  } else if ($('#term_id').val()) {
    $('#term_id').change();
  }

  $(document).on('click', '.side_modal_open', function() {
    var ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: "get",
      url: ajaxFormUrl,
      dataType: "json",
      beforeSend: function() {         
        $('.side_modal[data-id="common_sideModal"]').offcanvas('show');
      },
      success: function(data) {
        if (data.error) {
          toastr.error(data.error);
          $('.side_modal[data-id="common_sideModal"]').offcanvas('hide');
        } else {
          $('.side_modal[data-id="common_sideModal"] .side_modal_body').html(data.html);
          $('.side_modal[data-id="common_sideModal"]').offcanvas('show');          
        }
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
        $('.side_modal[data-id="common_sideModal"]').offcanvas('hide');
      }
    });   
  });

  function initializeDataTable(formData) {
    $('#dataTableCard').show();
    
    if ($.fn.DataTable.isDataTable('#Table')) {
      $('#Table').DataTable().destroy();
    }
    
    dt_basic = $('#Table').DataTable({
      processing: true,
      serverSide: true,
      ajax: {
        url: $('#validation-form').attr('action'),
        type: 'GET',
        data: function(d) {
          var formParams = new URLSearchParams(formData);
          for (const [key, value] of formParams.entries()) {
            d[key] = value;
          }
          return d;
        },
        error: function(xhr, error, thrown) {
          console.error('DataTables error:', error);
          
          if (xhr.status === 500) {
            toastr.error("Server error occurred. Please try again later.");
          } else if (xhr.status === 422) {
            toastr.error("Validation error. Please check your inputs.");
          } else {
            toastr.error("Could not load data. Please check your selection and try again.");
          }
        }
      },
      columns: [
        { data: 'checkbox', name: 'checkbox', orderable: false, searchable: false },
        { data: 'name', name: 'name' },
        { data: 'student_id', name: 'student_id' },
        { data: 'email', name: 'email' },
        { data: 'phone', name: 'phone' },
        { data: 'status', name: 'status' },
        { data: 'actions', name: 'actions', orderable: false, searchable: false },
      ],
      columnDefs: [
        {
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return data || '<input type="checkbox" class="dt-checkboxes form-check-input" name="student_ids[]" value="'+full.id+'">';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input">'
          }
        }
      ],
      order: [[1, 'asc']],
      dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
      displayLength: 10,
      lengthMenu: [10, 25, 50, 75, 100],
      buttons: [
        {
          extend: 'collection',
          className: 'btn btn-label-primary dropdown-toggle me-2',
          text: '<i class="ti ti-file-export me-sm-1"></i> <span class="d-none d-sm-inline-block">Export</span>',
          buttons: [
            {
              extend: 'csv',
              text: '<i class="ti ti-file-text me-1"></i>Csv',
              className: 'dropdown-item'
            },
            {
              extend: 'excel',
              text: '<i class="ti ti-file-spreadsheet me-1"></i>Excel',
              className: 'dropdown-item'
            },
            {
              extend: 'pdf',
              text: '<i class="ti ti-file-description me-1"></i>Pdf',
              className: 'dropdown-item',
              orientation: 'landscape'
            },
          ]
        },
        {
          text: '<span class="d-none d-sm-inline-block">Approve</span>',
          className: 'btn btn-primary',
          action: function () {
            var selectedIds = [];
            $('input[name="student_ids[]"]:checked').each(function() {
              selectedIds.push($(this).val());
            });
            
            if (selectedIds.length === 0) {
              toastr.warning("Please select at least one student to approve.");
              return;
            }
            
            console.log("Selected IDs for approval:", selectedIds);
            // Add your approval AJAX call here
          }
        }
      ],
      language: {
        processing: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>',
        zeroRecords: "No matching records found. Please check your selection criteria.",
        emptyTable: "No data available. Please select filters and click Search."
      }
    });
  }
  
  $(document).on('change', 'input[type="checkbox"][class="form-check-input"]', function() {
    var isChecked = $(this).prop('checked');
    $('input[name="student_ids[]"]').prop('checked', isChecked);
  });
  
  var urlParams = new URLSearchParams(window.location.search);
  if (urlParams.has('term_id') && urlParams.has('program_id') && 
      urlParams.has('examination_schedule_id') && urlParams.has('university_program_id')) {
    var formData = urlParams.toString();
    initializeDataTable(formData);
  } else {
    $('#dataTableCard').hide();
  }

  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
});