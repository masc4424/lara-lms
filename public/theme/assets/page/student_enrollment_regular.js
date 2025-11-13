'use strict';

window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax',
      page = $('.card-datatable').data('page'),
      ajaxUrl = $('.card-datatable').data('ajax-url');
  
  if ($(dt_ajax_table).length>0) {
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        { data: 'program_student_id', name: 'program_student_id', width: '5%' },
        { data: 'full_name', name: 'full_name', width: '15%' },
        { data: 'student_id', name: 'student_id', width: '15%' },
        { data: 'email', name: 'email', width: '15%' },
        { data: 'phone', name: 'phone', width: '15%' },
        { data: 'courses', name: 'courses', width: '15%' },
      ],
      columnDefs: [
        {
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="program_student_ids[]" value="'+full.program_student_id+'">';
          },
          checkboxes: {
            selectRow: true,
            selectAllRender: '<input type="checkbox" class="form-check-input">'
          }
        },
        { targets: 5, orderable: false }
      ],

      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      },
      pageLength: 100
    };
    loadDT(dt_ajax_table, config);
  }

  $(document).on('click', '#search', function() {
    config.data = {
      term_id: $('#term_id').val(),
      examination_schedule_id : $('#examination_schedule_id').val(),
      university_program_id: $('#university_program_id').val(),
      program_id : $('#program_id').val(),
      status: $('#status').val(),
      student_id : $('#student_id').val(),
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });

  // Enable/Disable assign button based on checkbox selection
  $(document).on('change', '.dt-checkboxes', function () {
    if ($('.dt-checkboxes:checked').length > 0) {
      $('#submit-btn').prop('disabled', false);
    } else {
      $('#submit-btn').prop('disabled', true);
    }
  });

  $(document).on('change', '.dataTables_wrapper thead input[type="checkbox"]', function () {
    if ($('.dt-checkboxes:checked').length > 0) {
      $('#submit-btn').prop('disabled', false);
    } else {
      $('#submit-btn').prop('disabled', true);
    }
  });

  $(document).on('draw.dt', '.datatables-ajax', function () {
    $('#submit-btn').prop('disabled', true);
  });  

  $(document).on('change', '.dt-checkboxes', function () {
    if ($('.dt-checkboxes:checked').length > 0) {
      $('#remove-btn').prop('disabled', false);
    } else {
      $('#remove-btn').prop('disabled', true);
    }
  });

  $(document).on('change', '.dataTables_wrapper thead input[type="checkbox"]', function () {
    if ($('.dt-checkboxes:checked').length > 0) {
      $('#remove-btn').prop('disabled', false);
    } else {
      $('#remove-btn').prop('disabled', true);
    }
  });

  $(document).on('draw.dt', '.datatables-ajax', function () {
    $('#remove-btn').prop('disabled', true);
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
  }, 200);

  loadSelect2();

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
  if ($('#examination_schedule_id').val()) {
    $('#examination_schedule_id').change();
  }
  if ($('#status').val()) {
    $('#status').change();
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
    // updateBulkActionButtons();
    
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
  
  // function updateBulkActionButtons() {
  //   var selectedCount = $('input[name="program_student_ids[]"]:checked').length;
  //   var bulkApproveBtn = $('.dt-buttons .btn-primary');
  //   var bulkSendAlertBtn = $('.dt-buttons .btn-warning');
    
  //   if (selectedCount > 0) {
  //     bulkApproveBtn.removeClass('disabled').prop('disabled', false);
  //     bulkSendAlertBtn.removeClass('disabled').prop('disabled', false);
      
  //     bulkApproveBtn.html('<span class="d-none d-sm-inline-block">Approve </span>');
  //     bulkSendAlertBtn.html('<span class="d-none d-sm-inline-block">Send Alert </span>');
  //   } else {
  //     bulkApproveBtn.addClass('disabled').prop('disabled', true);
  //     bulkSendAlertBtn.addClass('disabled').prop('disabled', true);
      
  //     bulkApproveBtn.html('<span class="d-none d-sm-inline-block">Approve</span>');
  //     bulkSendAlertBtn.html('<span class="d-none d-sm-inline-block">Send Alert</span>');
  //   }
  // }

  // function bulkApprove(selectedIds) {
  //   Swal.fire({
  //     title: 'Confirm Bulk Approval',
  //     text: 'Are you sure you want to approve ' + selectedIds.length + ' application(s)?',
  //     icon: 'warning',
  //     showCancelButton: true,
  //     confirmButtonColor: 'btn btn-primary me-3',
  //     cancelButtonColor: 'btn btn-label-secondary',
  //     confirmButtonText: 'Yes',
  //     cancelButtonText: 'No'
  //   }).then((result) => {
  //     if (result.isConfirmed) {
  //       var bulkApproveBtn = $('.dt-buttons .btn-primary');
  //       var originalHtml = bulkApproveBtn.html();
  
  //       $.ajax({
  //         url: '/exam-enrollment/bulk-approve',
  //         type: 'POST',
  //         data: {
  //           program_student_ids: selectedIds,
  //           _token: $('meta[name="csrf-token"]').attr('content')
  //         },
  //         success: function(response) {
  //           if (response.success) {
  //             toastr.success(response.message);
              
  //             // Reload the whole page
  //             setTimeout(function() {
  //               window.location.reload();
  //             }, 1000); // Give time for toast to show
              
  //           } else {
  //             toastr.error(response.message);
  //           }
  //         },
  //         error: function(xhr, status, error) {
  //           var errorMessage = 'An error occurred while processing the request.';
  //           if (xhr.responseJSON && xhr.responseJSON.message) {
  //             errorMessage = xhr.responseJSON.message;
  //           }
  //           toastr.error(errorMessage);
  //         },
  //         complete: function() {
  //           // Reset button state
  //           bulkApproveBtn.prop('disabled', false).html(originalHtml);
  //           updateBulkActionButtons();
  //         }
  //       });
  //     }
  //   });
  // }
  
  // Individual approve function
  // $(document).on('click', '.individual-approve-btn', function(e) {
  //   e.preventDefault();
  //   var applicationId = $(this).data('id');
  //   var button = $(this);
    
  //   Swal.fire({
  //     title: 'Confirm Approval',
  //     text: 'Are you sure you want to approve this application?',
  //     icon: 'warning',
  //     showCancelButton: true,
  //     confirmButtonColor: 'btn btn-primary me-3',
  //     cancelButtonColor: 'btn btn-label-secondary',
  //     confirmButtonText: 'Yes',
  //     cancelButtonText: 'No',
  //   }).then((result) => {
  //     if (result.isConfirmed) {
  //       var originalHtml = button.html();
  
  //       $.ajax({
  //         url: '/exam-enrollment/approve', 
  //         type: 'POST',
  //         data: {
  //           application_id: applicationId, 
  //           _token: $('meta[name="csrf-token"]').attr('content')
  //         },
  //         success: function(response) {
  //           if (response.success) {
  //             toastr.success(response.message);
              
  //             // Reload the whole page
  //             setTimeout(function() {
  //               window.location.reload();
  //             }, 1000); // Give time for toast to show
              
  //           } else {
  //             toastr.error(response.message || 'Approval failed');
  //           }
  //         },
  //         error: function(xhr, status, error) {
  //           var errorMessage = 'An error occurred while processing the request.';
  //           if (xhr.responseJSON && xhr.responseJSON.message) {
  //             errorMessage = xhr.responseJSON.message;
  //           }
  //           toastr.error(errorMessage);
  //         },
  //         complete: function() {
  //           button.prop('disabled', false).html(originalHtml);
  //         }
  //       });
  //     }
  //   });
  // });

  // Individual alert 
  // $(document).on('click', '.individual-alert-btn', function(e) {
  //   e.preventDefault(); 
  //   var applicationId = $(this).data('id');
  //   var button = $(this);
    
  //   Swal.fire({
  //     title: 'Send Alert',
  //     text: 'Are you sure you want to send an alert?',
  //     icon: 'warning',
  //     showCancelButton: true,
  //     confirmButtonColor: 'btn btn-primary me-3',
  //     cancelButtonColor: 'btn btn-label-secondary',
  //     confirmButtonText: 'Yes',
  //     cancelButtonText: 'No',
  //   }).then((result) => {
  //     if (result.isConfirmed) {
  //       var originalHtml = button.html();

  //       $.ajax({
  //         url: '/exam-enrollment/alert', 
  //         type: 'POST',
  //         data: {
  //           application_id: applicationId, 
  //           _token: $('meta[name="csrf-token"]').attr('content')
  //         },
  //         success: function(response) {
  //           if (response.success) {
  //             toastr.success(response.message);
              
  //             // Reload the whole page
  //             setTimeout(function() {
  //               window.location.reload();
  //             }, 1000); // Give time for toast to show
              
  //           } else {
  //             toastr.error(response.message || 'Failed to send alert');
  //           }
  //         },
  //         error: function(xhr, status, error) {
  //           var errorMessage = 'An error occurred while processing the request.';
  //           if (xhr.responseJSON && xhr.responseJSON.message) {
  //             errorMessage = xhr.responseJSON.message;
  //           }
  //           toastr.error(errorMessage);
  //         },
  //         complete: function() {
  //           button.prop('disabled', false).html(originalHtml);
  //         }
  //       });
  //     }
  //   });
  // });
  
  // Delete course function with SweetAlert confirmation
  // $(document).on('click', '.delete-course-btn', function(e) {
  //   e.preventDefault();
  //   var examinationScheduleApplicntCourseId = $(this).data('application-id');
  //   var button = $(this);
  //   var courseRow = button.closest('.card');
    
  //   console.log('Examination Schedule Applicant Course ID:', examinationScheduleApplicntCourseId);
    
  //   if (!examinationScheduleApplicntCourseId) {
  //     toastr.error('Missing examination schedule applicant course ID. Please check the data attributes.');
  //     return;
  //   }
    
  //   Swal.fire({
  //     title: 'Are you sure?',
  //     text: 'You want to delete this course?',
  //     icon: 'warning',
  //     showCancelButton: true,
  //     confirmButtonColor: '#d33',
  //     cancelButtonColor: '#3085d6',
  //     confirmButtonText: 'Yes',
  //     cancelButtonText: 'No'
  //   }).then((result) => {
  //     if (result.isConfirmed) {
  //       var originalHtml = button.html();
  
  //       $.ajax({
  //         url: `/exam-enrollment/delete/${examinationScheduleApplicntCourseId}`,
  //         type: 'POST',
  //         data: {
  //           examination_schedule_applicnt_course_id: examinationScheduleApplicntCourseId,
  //           _token: $('meta[name="csrf-token"]').attr('content')
  //         },
  //         beforeSend: function() {
  //           console.log('Sending AJAX request...');
  //         },
  //         success: function(response) {
  //           console.log('Response received:', response);
            
  //           if (response.success) {
  //             courseRow.fadeOut(300, function() {
  //               $(this).remove();
  //             });
              
  //             // Remove from selected courses container if it exists
  //             const selectedCoursesContainer = document.getElementById('selected-courses-container');
  //             if (selectedCoursesContainer) {
  //               const existingInput = selectedCoursesContainer.querySelector(`input[name="mst_courses_ids[]"][value="${examinationScheduleApplicntCourseId}"]`);
  //               if (existingInput) {
  //                 existingInput.remove();
  //               }
  //             }
              
  //             Swal.fire({
  //               title: 'Deleted!',
  //               text: response.success_details || 'Course has been removed successfully.',
  //               icon: 'success',
  //               timer: 3000,
  //               showConfirmButton: false
  //             }).then(() => {
  //               location.reload(); 
  //             });
              
  //             // Update course count
  //             const accordionHeaderText = document.getElementById('accordionHeaderText');
  //             if (accordionHeaderText) {
  //               const currentText = accordionHeaderText.textContent;
  //               const matches = currentText.match(/\((\d+)\)/);
  //               if (matches) {
  //                 const currentCount = parseInt(matches[1]);
  //                 const newCount = currentCount - 1;
  //                 accordionHeaderText.textContent = currentText.replace(/\(\d+\)/, `(${newCount})`);
  //               }
  //             }
  //           } else {
  //             console.log('Delete failed:', response);
  //             toastr.error(response.error || 'Failed to delete course');
  //             button.prop('disabled', false).html(originalHtml);
  //           }
  //         },
  //         error: function(xhr, status, error) {
  //           console.log('AJAX Error:', xhr.responseText);
  //           console.log('Status:', status);
  //           console.log('Error:', error);
            
  //           var errorMessage = 'An error occurred while deleting the course.';
  //           if (xhr.responseJSON && xhr.responseJSON.error) {
  //             errorMessage = xhr.responseJSON.error;
  //           } else if (xhr.responseText) {
  //             errorMessage = xhr.responseText;
  //           }
            
  //           toastr.error(errorMessage);
  //           button.prop('disabled', false).html(originalHtml);
  //         }
  //       });
  //     }
  //   });
  // });

  // Bulk send alert function
  // function bulkSendAlert(selectedIds) {
  //   Swal.fire({
  //     title: 'Confirm Bulk Alert',
  //     text: 'Are you sure you want to send ' + selectedIds.length + ' alert(s)?',
  //     icon: 'warning',
  //     showCancelButton: true,
  //     confirmButtonColor: 'btn btn-primary me-3',
  //     cancelButtonColor: 'btn btn-label-secondary',
  //     confirmButtonText: 'Yes',
  //     cancelButtonText: 'No'
  //   }).then((result) => {
  //     if (result.isConfirmed) {
  //       var bulkSendAlertBtn = $('.dt-buttons .btn-warning');
  //       var originalHtml = bulkSendAlertBtn.html();
  
  //       $.ajax({
  //         url: '/exam-enrollment/bulk-alert',
  //         type: 'POST',
  //         data: {
  //           program_student_ids: selectedIds,
  //           _token: $('meta[name="csrf-token"]').attr('content')
  //         },
  //         success: function(response) {
  //           if (response.success) {
  //             toastr.success(response.message);
              
  //             // Reload the whole page
  //             setTimeout(function() {
  //               window.location.reload();
  //             }, 1000); // Give time for toast to show
              
  //           } else {
  //             toastr.error(response.message);
  //           }
  //         },
  //         error: function(xhr, status, error) {
  //           var errorMessage = 'An error occurred while processing the request.';
  //           if (xhr.responseJSON && xhr.responseJSON.message) {
  //             errorMessage = xhr.responseJSON.message;
  //           }
  //           toastr.error(errorMessage);
  //         },
  //         complete: function() {
  //           bulkSendAlertBtn.prop('disabled', false).html(originalHtml);
  //           updateBulkActionButtons();
  //         }
  //       });
  //     }
  //   });
  // }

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

    toggleButtons();

    $('#status').on('change', function () {
        toggleButtons();
    });
  });

  $(document).ready(function () {
    var actionType = null; // store which button was clicked

    $('#student-enrollment-form .submit-form').on('click', function(e) {
        actionType = $(this).data('action'); // 'submit' or 'remove'
    });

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

      var examination_schedule_id = $('#examination_schedule_id').val();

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
                  
                  // Reload the whole page
                  setTimeout(function() {
                      window.location.reload();
                  }, 1000); // Give time for toast to show
                  
              } else {
                  toastr.error(response.message || 'Something went wrong.');
              }
              actionType = null;
          },
          error: function(xhr) {
              toastr.error('Error: ' + xhr.responseText);
              actionType = null;
          }
      });
    });
  });
  
  // var urlParams = new URLSearchParams(window.location.search);
  // if (urlParams.has('term_id') &&  
  //     urlParams.has('examination_schedule_id') && urlParams.has('university_program_id')) {
  //   var formData = urlParams.toString();
  //   initializeDataTable(formData);
  // } else {
  //   $('#dataTableCard').hide();
  // }

  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

  // function initializeCourseSelectionScript() {
  //   const selectedCoursesContainer = document.getElementById('selected-courses-container');
  //   const form = document.querySelector('form');
  //   if (!form || !selectedCoursesContainer) return;

  //   let selectedCoursesCount = 0;

  //   document.querySelectorAll('.select-btn').forEach(button => {
  //     button.addEventListener('click', function () {
  //       const courseId = this.getAttribute('data-id');

  //       this.classList.toggle('btn-outline-primary');
  //       this.classList.toggle('btn-primary');

  //       const isSelected = this.textContent.trim() === 'Select';
  //       this.textContent = isSelected ? 'Selected' : 'Select';

  //       const inputName = `mst_courses_ids[]`;
  //       const existingInput = document.querySelector(`input[name="${inputName}"][value="${courseId}"]`);

  //       if (isSelected) {
  //         if (!existingInput) {
  //           const input = document.createElement('input');
  //           input.type = 'hidden';
  //           input.name = inputName;
  //           input.value = courseId;
  //           selectedCoursesContainer.appendChild(input);
  //           selectedCoursesCount++;
  //         }
  //       } else {
  //         if (existingInput) {
  //           existingInput.remove();
  //           selectedCoursesCount--;
  //         }
  //       }

  //       console.log(`Course ${courseId} ${isSelected ? 'selected' : 'deselected'}. Total selected: ${selectedCoursesCount}`);
  //     });
  //   });

  //   form.addEventListener('submit', function (e) {
  //     const hiddenInputs = selectedCoursesContainer.querySelectorAll('input[name="mst_courses_ids[]"]');

  //     if (hiddenInputs.length === 0) {
  //       e.preventDefault();
  //       alert('Please select at least one course before proceeding.');
  //     } else {
  //       console.log(`Submitting form with ${hiddenInputs.length} selected courses`);
  //       const formData = new FormData(form);
  //       console.log('Form data mst_courses_ids:', formData.getAll('mst_courses_ids[]'));
  //     }
  //   });

  //   const resetButton = document.querySelector('button[type="reset"]');
  //   if (resetButton) {
  //     resetButton.addEventListener('click', function () {
  //       document.querySelectorAll('.select-btn').forEach(button => {
  //         button.classList.remove('btn-primary');
  //         button.classList.add('btn-outline-primary');
  //         button.textContent = 'Select';
  //       });

  //       selectedCoursesContainer.innerHTML = '';
  //       selectedCoursesCount = 0;
  //     });
  //   }
  // }

  // initializeCourseSelectionScript();

  // // Debug helper function
  // function debugDataTable() {
  //   console.log('DataTable debug info:');
  //   console.log('dt_basic exists:', !!dt_basic);
  //   console.log('DataTable is initialized:', $.fn.DataTable.isDataTable('#Table'));
  //   console.log('Table element exists:', $('#Table').length);
  //   console.log('Form data:', $('#validation-form').serialize());
  // }

  // // Make debug function available globally for testing
  // window.debugDataTable = debugDataTable;
});