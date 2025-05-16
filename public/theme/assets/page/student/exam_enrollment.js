'use strict';

$(function () {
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

  var dt_basic_table = $('#studentTable'),
    dt_basic;

  if (dt_basic_table.length) {
    dt_basic = dt_basic_table.DataTable({
      processing: true,
      serverSide: true,
      ajax: {
        url: '/student/exam-enrollment',
        type: 'GET'
      },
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
    });
  }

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