'use strict';

window.onload = (function () {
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

  // $(document).on('click', '.form-open', function() {
  //   var title = $(this).data('title'),
  //       ajaxFormUrl = $(this).data('action'),
  //       applicationId = $(this).data('application-id'); 
  //   $.ajax({
  //     headers: {
  //       'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  //     },
  //     type: "GET",
  //     url: ajaxFormUrl,
  //     data: { application_id: applicationId }, 
  //     dataType: "json",
  //     beforeSend: function() { 
  //       $('.modal[data-id="commonModal"] .modal-title').html(title);
  //       $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', true);
  //       $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
  //       $('.modal[data-id="commonModal"]').modal('show');
  //     },
  //     success: function(data) {
  //       if (data.error) {
  //         toastr.error(data.error);
  //         $('.modal[data-id="commonModal"]').modal('hide');
  //       } else {
  //         $('.modal[data-id="commonModal"] form').attr('action', data.action);
  //         $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', false);
  //         $('.modal[data-id="commonModal"] .modal-body').html(data.html);
  //         $('.modal[data-id="commonModal"]').modal('show');
  //         loadModalSelect2();
  //         // Add form submission handler for the loaded form
  //         $('.modal[data-id="commonModal"] form').off('submit').on('submit', function(e) {
  //           e.preventDefault(); // Prevent normal form submission
  //           var form = $(this);
  //           var formData = new FormData(this);
  //           $.ajax({
  //             headers: {
  //               'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  //             },
  //             type: "POST",
  //             url: form.attr('action'),
  //             data: formData,
  //             processData: false,
  //             contentType: false,
  //             dataType: "json",
  //             beforeSend: function() {
  //               form.find('button[type="submit"]').prop('disabled', true);
  //             },
  //             success: function(response) {
  //               if (response.success) {
  //                 toastr.success(response.message);
  //                 $('.modal[data-id="commonModal"]').modal('hide');
  //                 location.reload();
  //               } else if (response.error) {
  //                 toastr.error(response.error.join(', '));
  //               } else {
  //                 toastr.error(response.message || "Something went wrong!");
  //               }
  //             },
  //             error: function(xhr) {
  //               var response = JSON.parse(xhr.responseText);
  //               if (response.error) {
  //                 toastr.error(response.error.join(', '));
  //               } else {
  //                 toastr.error(response.message || "Something went wrong!");
  //               }
  //             },
  //             complete: function() {
  //               form.find('button[type="submit"]').prop('disabled', false);
  //             }
  //           });
  //         });
  //       }
  //     },
  //     error: function() {
  //       toastr.error("Something went wrong! Please try again");
  //     }
  //   });   
  // });

 
  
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
  } else
  if ($('#term_id').val()) {
    $('#term_id').change();
  }
  if ($('#status').val()) {
    $('#status').change();
  }

  // $(document).on('click', '.side_modal_open', function() {
  //   var ajaxFormUrl = $(this).data('action');
  //   $.ajax({
  //     headers: {
  //       'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  //     },
  //     type: "get",
  //     url: ajaxFormUrl,
  //     dataType: "json",
  //     beforeSend: function() {         
  //       $('.side_modal[data-id="common_sideModal"]').offcanvas('show');
  //     },
  //     success: function(data) {
  //       if (data.error) {
  //         toastr.error(data.error);
  //         $('.side_modal[data-id="common_sideModal"]').offcanvas('hide');
  //       } else {
  //         $('.side_modal[data-id="common_sideModal"] .side_modal_body').html(data.html);
  //         $('.side_modal[data-id="common_sideModal"]').offcanvas('show'); 
          
  //         initializeCourseSelectionScript();
  //       }
  //     },
  //     error: function(XMLHttpRequest, textStatus, errorThrown) {
  //       toastr.error("Something went wrong! Please try again");
  //       $('.side_modal[data-id="common_sideModal"]').offcanvas('hide');
  //     }
  //   });   
  // });

  // $(document).on('submit', '.form-delete', function(event) {
  //   event.preventDefault();
  //   var termText = $(this).data('title'),
  //       data = $(this).serialize(),
  //       action = $(this).attr('action');
  //   Swal.fire({
  //     title: 'Are you sure you want to delete '+termText+' ?',
  //     icon: 'warning',
  //     showCancelButton: true,
  //     confirmButtonText: 'Yes',
  //     cancelButtonText: 'No',
  //     customClass: {
  //       confirmButton: 'btn btn-primary me-3',
  //       cancelButton: 'btn btn-label-secondary'
  //     },
  //     buttonsStyling: false
  //   }).then(function (result) {
  //     if (result.value) {
  //       $.ajax({
  //         url: action,
  //         data: data,
  //         type: 'POST',
  //         success: function(response) {
  //           if(response.error) {
  //             toastr.error(response.error);
  //           } else {
  //             window.location.href = response.redirect_url;
  //             Swal.fire({
  //               title: response.success,
  //               text:  response.success_details,
  //               icon: 'success',
  //               customClass: {
  //                 confirmButton: 'btn btn-primary'
  //               },
  //               buttonsStyling: false
  //             }); 
  //           }
  //         },
  //         error: function(XMLHttpRequest, textStatus, errorThrown) {
  //           toastr.error("Something went wrong! Please try again");
  //         }
  //       });
  //     }
  //   });    
  // });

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
        { data: 'courses', name: 'courses' },
      ],
      columnDefs: [
          {
              targets: 0,
              searchable: false,
              orderable: false,
              render: function (data, type, full, meta) {
                return `<input type="checkbox" class="dt-checkboxes form-check-input program-student-checkbox" name="program_student_ids[]" value="${data}" checked>`;
              },
              checkboxes: {
                  selectRow: false,
                  selectAllRender: '<input type="checkbox" class="form-check-input" id="select-all-checkbox" checked>'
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
      ],
      language: {
        processing: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>',
        search: "_INPUT_",
        searchPlaceholder: "Search students here...",
        zeroRecords: "No matching records found. Please check your selection criteria.",
        emptyTable: "No data available. Please select filters and click Search."
      },
      drawCallback: function() {
        // After each draw, ensure the select-all checkbox reflects the current state
        updateSelectAllCheckbox();
      }
    });
}

// Function to update the select-all checkbox state
function updateSelectAllCheckbox() {
  var totalCheckboxes = $('input.program-student-checkbox').length;
  var checkedCheckboxes = $('input.program-student-checkbox:checked').length;
  var selectAllCheckbox = $('#select-all-checkbox');
  
  if (checkedCheckboxes === 0) {
    selectAllCheckbox.prop('checked', false);
    selectAllCheckbox.prop('indeterminate', false);
  } else if (checkedCheckboxes === totalCheckboxes) {
    selectAllCheckbox.prop('checked', true);
    selectAllCheckbox.prop('indeterminate', false);
  } else {
    selectAllCheckbox.prop('checked', false);
    selectAllCheckbox.prop('indeterminate', true);
  }
}

// Handle select-all checkbox change
$(document).on('change', '#select-all-checkbox', function() {
  var isChecked = $(this).prop('checked');
  $('input.program-student-checkbox').prop('checked', isChecked);
});

// Handle individual checkbox change
$(document).on('change', 'input.program-student-checkbox', function() {
  updateSelectAllCheckbox();
});
  
  $(document).on('change', 'input[name="program_student_ids[]"]', function() {
    updateBulkActionButtons();
    
    var totalCheckboxes = $('input[name="program_student_ids[]"]').length;
    var checkedCheckboxes = $('input[name="program_student_ids[]"]:checked').length;
    
    if (checkedCheckboxes === 0) {
      $('#select-all-checkbox').prop('indeterminate', false).prop('checked', false);
    } else if (checkedCheckboxes === totalCheckboxes) {
      $('#select-all-checkbox').prop('indeterminate', false).prop('checked', true);
    } else {
      $('#select-all-checkbox').prop('indeterminate', true);
    }
  });
  
  function updateBulkActionButtons() {
    var selectedCount = $('input[name="program_student_ids[]"]:checked').length;
    var bulkApproveBtn = $('.dt-buttons .btn-primary');
    var bulkSendAlertBtn = $('.dt-buttons .btn-warning');
    
    if (selectedCount > 0) {
      bulkApproveBtn.removeClass('disabled').prop('disabled', false);
      bulkSendAlertBtn.removeClass('disabled').prop('disabled', false);
      
      bulkApproveBtn.html('<span class="d-none d-sm-inline-block">Approve </span>');
      bulkSendAlertBtn.html('<span class="d-none d-sm-inline-block">Send Alert </span>');
    } else {
      bulkApproveBtn.addClass('disabled').prop('disabled', true);
      bulkSendAlertBtn.addClass('disabled').prop('disabled', true);
      
      bulkApproveBtn.html('<span class="d-none d-sm-inline-block">Approve</span>');
      bulkSendAlertBtn.html('<span class="d-none d-sm-inline-block">Send Alert</span>');
    }
  }

  function bulkApprove(selectedIds) {
    Swal.fire({
      title: 'Confirm Bulk Approval',
      text: 'Are you sure you want to approve ' + selectedIds.length + ' application(s)?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: 'btn btn-primary me-3',
      cancelButtonColor: 'btn btn-label-secondary',
      confirmButtonText: 'Yes',
      cancelButtonText: 'No'
    }).then((result) => {
      if (result.isConfirmed) {
        var bulkApproveBtn = $('.dt-buttons .btn-primary');
        var originalHtml = bulkApproveBtn.html();
  
        $.ajax({
          url: '/exam-enrollment/bulk-approve', // Direct URL instead of route()
          type: 'POST',
          data: {
            program_student_ids: selectedIds,
            _token: $('meta[name="csrf-token"]').attr('content')
          },
          success: function(response) {
            if (response.success) {
              toastr.success(response.message);
              
              dt_basic.ajax.reload(null, false);
              
              $('#select-all-checkbox').prop('checked', false).prop('indeterminate', false);
            } else {
              toastr.error(response.message);
            }
          },
          error: function(xhr, status, error) {
            var errorMessage = 'An error occurred while processing the request.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
              errorMessage = xhr.responseJSON.message;
            }
            toastr.error(errorMessage);
          },
          complete: function() {
            // Reset button state
            bulkApproveBtn.prop('disabled', false).html(originalHtml);
            updateBulkActionButtons();
          }
        });
      }
    });
  }
  
  // Individual approve function
  $(document).on('click', '.individual-approve-btn', function(e) {
    e.preventDefault(); // Prevent the default link behavior
    var applicationId = $(this).data('id');
    var button = $(this);
    
    Swal.fire({
      title: 'Confirm Approval',
      text: 'Are you sure you want to approve this application?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: 'btn btn-primary me-3',
      cancelButtonColor: 'btn btn-label-secondary',
      confirmButtonText: 'Yes',
      cancelButtonText: 'No',
    }).then((result) => {
      if (result.isConfirmed) {
        var originalHtml = button.html();
  
        $.ajax({
          url: '/exam-enrollment/approve', 
          type: 'POST',
          data: {
            application_id: applicationId, 
            _token: $('meta[name="csrf-token"]').attr('content')
          },
          success: function(response) {
            if (response.success) {
              toastr.success(response.message);
              dt_basic.ajax.reload(null, false);
            } else {
              toastr.error(response.message || 'Approval failed');
            }
          },
          error: function(xhr, status, error) {
            var errorMessage = 'An error occurred while processing the request.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
              errorMessage = xhr.responseJSON.message;
            }
            toastr.error(errorMessage);
          },
          complete: function() {
            button.prop('disabled', false).html(originalHtml);
          }
        });
      }
    });
  });

  //Individual alert 
  $(document).on('click', '.individual-alert-btn', function(e) {
    e.preventDefault(); 
    var applicationId = $(this).data('id');
    var button = $(this);
    
    Swal.fire({
      title: 'Send Alert',
      text: 'Are you sure you want to send an alert?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: 'btn btn-primary me-3',
      cancelButtonColor: 'btn btn-label-secondary',
      confirmButtonText: 'Yes',
      cancelButtonText: 'No',
    }).then((result) => {
      if (result.isConfirmed) {
        var originalHtml = button.html();
        // button.prop('disabled', true).html('<i class="ti ti-loader ti-spin"></i>');

        $.ajax({
          url: '/exam-enrollment/alert', 
          type: 'POST',
          data: {
            application_id: applicationId, 
            _token: $('meta[name="csrf-token"]').attr('content')
          },
          success: function(response) {
            if (response.success) {
              toastr.success(response.message);
              dt_basic.ajax.reload(null, false);
            } else {
              toastr.error(response.message || 'Failed to send alert');
            }
          },
          error: function(xhr, status, error) {
            var errorMessage = 'An error occurred while processing the request.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
              errorMessage = xhr.responseJSON.message;
            }
            toastr.error(errorMessage);
          },
          complete: function() {
            button.prop('disabled', false).html(originalHtml);
          }
        });
      }
    });
  });
  
  // Delete course function with SweetAlert confirmation
  $(document).on('click', '.delete-course-btn', function(e) {
    e.preventDefault();
    var examinationScheduleApplicntCourseId = $(this).data('application-id'); // Changed to use data-id
    var button = $(this);
    var courseRow = button.closest('.card');
    
    // Debug: Log the values
    console.log('Examination Schedule Applicant Course ID:', examinationScheduleApplicntCourseId);
    
    if (!examinationScheduleApplicntCourseId) {
      toastr.error('Missing examination schedule applicant course ID. Please check the data attributes.');
      return;
    }
    
    Swal.fire({
      title: 'Are you sure?',
      text: 'You want to delete this course?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: 'Yes',
      cancelButtonText: 'No'
    }).then((result) => {
      if (result.isConfirmed) {
        var originalHtml = button.html();
        // button.prop('disabled', true).html('<i class="ti ti-loader ti-spin"></i>');
  
        $.ajax({
          url: `/exam-enrollment/delete/${examinationScheduleApplicntCourseId}`, // URL parameter not used in your controller
          type: 'POST',
          data: {
            examination_schedule_applicnt_course_id: examinationScheduleApplicntCourseId,
            _token: $('meta[name="csrf-token"]').attr('content')
          },
          beforeSend: function() {
            console.log('Sending AJAX request...');
          },
          success: function(response) {
            console.log('Response received:', response);
            
            if (response.success) {
              courseRow.fadeOut(300, function() {
                $(this).remove();
              });
              
              // Remove from selected courses container if it exists
              const selectedCoursesContainer = document.getElementById('selected-courses-container');
              if (selectedCoursesContainer) {
                const existingInput = selectedCoursesContainer.querySelector(`input[name="mst_courses_ids[]"][value="${examinationScheduleApplicntCourseId}"]`);
                if (existingInput) {
                  existingInput.remove();
                }
              }
              
              Swal.fire({
                title: 'Deleted!',
                text: response.success_details || 'Course has been removed successfully.',
                icon: 'success',
                timer: 3000,
                showConfirmButton: false
              }).then(() => {
                location.reload(); 
              });
              
              // Update course count
              const accordionHeaderText = document.getElementById('accordionHeaderText');
              if (accordionHeaderText) {
                const currentText = accordionHeaderText.textContent;
                const matches = currentText.match(/\((\d+)\)/);
                if (matches) {
                  const currentCount = parseInt(matches[1]);
                  const newCount = currentCount - 1;
                  accordionHeaderText.textContent = currentText.replace(/\(\d+\)/, `(${newCount})`);
                }
              }
            } else {
              console.log('Delete failed:', response);
              toastr.error(response.error || 'Failed to delete course');
              button.prop('disabled', false).html(originalHtml);
            }
          },
          error: function(xhr, status, error) {
            console.log('AJAX Error:', xhr.responseText);
            console.log('Status:', status);
            console.log('Error:', error);
            
            var errorMessage = 'An error occurred while deleting the course.';
            if (xhr.responseJSON && xhr.responseJSON.error) {
              errorMessage = xhr.responseJSON.error;
            } else if (xhr.responseText) {
              errorMessage = xhr.responseText;
            }
            
            toastr.error(errorMessage);
            button.prop('disabled', false).html(originalHtml);
          }
        });
      }
    });
  });

  // Bulk send alert function
  function bulkSendAlert(selectedIds) {
    Swal.fire({
      title: 'Confirm Bulk Alert',
      text: 'Are you sure you want to send ' + selectedIds.length + ' alert(s)?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: 'btn btn-primary me-3',
      cancelButtonColor: 'btn btn-label-secondary',
      confirmButtonText: 'Yes',
      cancelButtonText: 'No'
    }).then((result) => {
      if (result.isConfirmed) {
        var bulkSendAlertBtn = $('.dt-buttons .btn-primary');
        var originalHtml = bulkSendAlertBtn.html();
  
        $.ajax({
          url: '/exam-enrollment/bulk-alert',
          type: 'POST',
          data: {
            program_student_ids: selectedIds,
            _token: $('meta[name="csrf-token"]').attr('content')
          },
          success: function(response) {
            if (response.success) {
              toastr.success(response.message);
              
              dt_basic.ajax.reload(null, false);
              
              $('#select-all-checkbox').prop('checked', false).prop('indeterminate', false);
            } else {
              toastr.error(response.message);
            }
          },
          error: function(xhr, status, error) {
            var errorMessage = 'An error occurred while processing the request.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
              errorMessage = xhr.responseJSON.message;
            }
            toastr.error(errorMessage);
          },
          complete: function() {
            bulkSendAlertBtn.prop('disabled', false).html(originalHtml);
            updateBulkActionButtons();
          }
        });
      }
    });
  }

  $(document).on('change', 'input[type="checkbox"][class="form-check-input"]', function() {
    var isChecked = $(this).prop('checked');
    $('input[name="id[]"]').prop('checked', isChecked);
  });

  $(document).ready(function () {
    function toggleButtons() {
        let status = $('#status').val();
        if (status === "Not Applied") {
            $('#submit-btn').show();
            $('#remove-btn').hide();
        } else if (status === "Already Applied") {
            $('#submit-btn').hide();
            $('#remove-btn').show();
        } else {
            $('#submit-btn').hide();
            $('#remove-btn').hide();
        }
    }

    // Run on page load (so default selection works)
    toggleButtons();

    // Run on change
    $('#status').on('change', function () {
        toggleButtons();
    });
});

$(document).ready(function () {
  var actionType = null; // store which button was clicked

  // Capture which button was clicked
  $('#student-enrollment-form .submit-form').on('click', function(e) {
      actionType = $(this).data('action'); // 'submit' or 'remove'
  });

  // Handle form submission
  $('#student-enrollment-form').on('submit', function(e) {
      e.preventDefault();

      if (!actionType) {
          toastr.warning('Please click a valid action button.');
          return;
      }

      var selectedIds = $('input[name="program_student_ids[]"]:checked').map(function() {
          return $(this).val();
      }).get();

      if (selectedIds.length === 0) {
          toastr.warning('Please select at least one student.');
          return;
      }

      var examination_schedule_id = $('input[name="examination_schedule_id"]').val();

      $.ajax({
          url: $(this).attr('action'),
          method: 'POST',
          data: {
              program_student_ids: selectedIds,
              examination_schedule_id: examination_schedule_id,
              action_type: actionType,
              _token: $('meta[name="csrf-token"]').attr('content')
          },
          success: function(response) {
              if (response.success) {
                  toastr.success(response.message);
                  dt_basic.ajax.reload(null, false); // reload DataTable
              } else {
                  toastr.error(response.message || 'Something went wrong.');
              }
              actionType = null; // reset after submission
          },
          error: function(xhr) {
              toastr.error('Error: ' + xhr.responseText);
              actionType = null;
          }
      });
  });
});

  
  var urlParams = new URLSearchParams(window.location.search);
  if (urlParams.has('term_id') &&  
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

  function initializeCourseSelectionScript() {
    const selectedCoursesContainer = document.getElementById('selected-courses-container');
    const form = document.querySelector('form');
    if (!form || !selectedCoursesContainer) return;

    let selectedCoursesCount = 0;

    document.querySelectorAll('.select-btn').forEach(button => {
      button.addEventListener('click', function () {
        const courseId = this.getAttribute('data-id');

        this.classList.toggle('btn-outline-primary');
        this.classList.toggle('btn-primary');

        const isSelected = this.textContent.trim() === 'Select';
        this.textContent = isSelected ? 'Selected' : 'Select';

        const inputName = `mst_courses_ids[]`;
        const existingInput = document.querySelector(`input[name="${inputName}"][value="${courseId}"]`);

        if (isSelected) {
          if (!existingInput) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = inputName;
            input.value = courseId;
            selectedCoursesContainer.appendChild(input);
            selectedCoursesCount++;
          }
        } else {
          if (existingInput) {
            existingInput.remove();
            selectedCoursesCount--;
          }
        }

        console.log(`Course ${courseId} ${isSelected ? 'selected' : 'deselected'}. Total selected: ${selectedCoursesCount}`);
      });
    });

    form.addEventListener('submit', function (e) {
      const hiddenInputs = selectedCoursesContainer.querySelectorAll('input[name="mst_courses_ids[]"]');

      if (hiddenInputs.length === 0) {
        e.preventDefault();
        alert('Please select at least one course before proceeding.');
      } else {
        console.log(`Submitting form with ${hiddenInputs.length} selected courses`);
        const formData = new FormData(form);
        console.log('Form data mst_courses_ids:', formData.getAll('mst_courses_ids[]'));
      }
    });

    const resetButton = document.querySelector('button[type="reset"]');
    if (resetButton) {
      resetButton.addEventListener('click', function () {
        document.querySelectorAll('.select-btn').forEach(button => {
          button.classList.remove('btn-primary');
          button.classList.add('btn-outline-primary');
          button.textContent = 'Select';
        });

        selectedCoursesContainer.innerHTML = '';
        selectedCoursesCount = 0;
      });
    }
  }

  initializeCourseSelectionScript();
});