'use strict';

window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax',
  page = $('.card-datatable').data('page'),
  ajaxUrl = $('.card-datatable').data('ajax-url');

  if (dt_ajax_table.length>0) {
  // dt_basic = dt_basic_table.DataTable({
  //   processing: true,

  //   ajax: {
  //     url: '/student/review-exam-enrollment',
  //     type: 'GET'
  //   },
    var config = {
          url: ajaxUrl,
          // language: {
          //   searchPlaceholder: "Search "+page.toLowerCase()+" here",
          // },
      columns: [
        { data: 'exam_type', name: 'exam_type' },
        { data: 'term', name: 'term' },
        { data: 'start_date', name: 'start_date' },
        { data: 'end_date', name: 'end_date' },
        { data: 'status', name: 'status' },
        { data: 'actions', name: 'actions', orderable: false, searchable: false },
      ],
      order: [[1, 'asc']],
      displayLength: 10,
      lengthMenu: [10, 25, 50, 75, 100],
      language: {
        search: "",
        searchPlaceholder: "Search exam enrollments..."
      }
    };
    loadDT(dt_ajax_table, config);
  }

  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 300);

  loadSelect2();

  $(document).on('click', '.side_modal_open', function () {
    var ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: "get",
      url: ajaxFormUrl,
      dataType: "json",
      beforeSend: function () {
        $('.side_modal[data-id="common_sideModal"]').offcanvas('show');
      },
      success: function (data) {
        if (data.error) {
          toastr.error(data.error);
          $('.side_modal[data-id="common_sideModal"]').offcanvas('hide');
        } else {
          $('.side_modal[data-id="common_sideModal"] .side_modal_body').html(data.html);
          $('.side_modal[data-id="common_sideModal"]').offcanvas('show');

          initializeCourseSelectionScript();
        }
      },
      error: function () {
        toastr.error("Something went wrong! Please try again");
      }
    });
  });

  $(document).on('click', '.delete-course-btn', function(e) {
    e.preventDefault();
    var examinationScheduleReviewApplicntCourseId = $(this).data('review-application-id');
    var button = $(this);
    var courseRow = button.closest('.card');
    
    console.log('Examination Schedule Review Applicant Course ID:', examinationScheduleReviewApplicntCourseId);
    
    if (!examinationScheduleReviewApplicntCourseId) {
      toastr.error('Missing examination schedule review applicant course ID. Please check the data attributes.');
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
          url: `/student/review-exam-enrollment/delete/${examinationScheduleReviewApplicntCourseId}`, // URL parameter not used in your controller
          type: 'POST',
          data: {
            examination_schedule_review_applicnt_course_id: examinationScheduleReviewApplicntCourseId,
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
                const existingInput = selectedCoursesContainer.querySelector(`input[name="mst_courses_ids[]"][value="${examinationScheduleReviewApplicntCourseId}"]`);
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

  $(document).on('click', '.form-open', function() {
    var title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action'),
        reviewapplicationId = $(this).data('review-application-id'); 
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: "GET",
      url: ajaxFormUrl,
      data: { review_application_id: reviewapplicationId }, 
      dataType: "json",
      beforeSend: function() { 
        $('.modal[data-id="commonModal"] .modal-title').html(title);
        $('.modal[data-id="commonModal"] .modal-footer').hide(); 
        $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="commonModal"]').modal('show');
      },
      success: function(data) {
        if (data.error) {
          toastr.error(data.error);
          $('.modal[data-id="commonModal"]').modal('hide');
        } else {
          $('.modal[data-id="commonModal"] form').attr('action', data.action);
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', false);
          $('.modal[data-id="commonModal"] .modal-body').html(data.html);
          $('.modal[data-id="commonModal"]').modal('show');
          loadModalSelect2();
          // Add form submission handler for the loaded form
          $('.modal[data-id="commonModal"] form').off('submit').on('submit', function(e) {
            e.preventDefault(); // Prevent normal form submission
            var form = $(this);
            var formData = new FormData(this);
            $.ajax({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
              type: "POST",
              url: form.attr('action'),
              data: formData,
              processData: false,
              contentType: false,
              dataType: "json",
              beforeSend: function() {
                form.find('button[type="submit"]').prop('disabled', true);
              },
              success: function(response) {
                if (response.success) {
                  toastr.success(response.message);
                  $('.modal[data-id="commonModal"]').modal('hide');
                  // Reload page or update UI as needed
                  location.reload();
                } else {
                  toastr.error(response.message);
                }
              },
              error: function(xhr) {
                var response = JSON.parse(xhr.responseText);
                if (response.error) {
                  toastr.error(response.error.join(', '));
                } else {
                  toastr.error(response.message || "Something went wrong!");
                }
              },
              complete: function() {
                form.find('button[type="submit"]').prop('disabled', false);
              }
            });
          });
        }
      },
      error: function() {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  });

  // var dt_basic_table = $('#studentTable'),
  //   dt_basic;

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

      // if (hiddenInputs.length === 0) {
      //   e.preventDefault();
      //   alert('Please select at least one course before proceeding.');
      // } else {
        console.log(`Submitting form with ${hiddenInputs.length} selected courses`);
        const formData = new FormData(form);
        console.log('Form data mst_courses_ids:', formData.getAll('mst_courses_ids[]'));
      //}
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