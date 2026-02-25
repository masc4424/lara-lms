loadSelect2();
window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';
  if ($(dt_ajax_table).length > 0) {
    var page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search " + page.toLowerCase() + " here"
      },
      columns: [
        { data: 'term_name', name: 'term_name', width: '30%' },
        { data: 'program_name', name: 'program_name', width: '30%' },
        { data: 'semester_name', name: 'semester_name', width: '15%' },
        { data: 'total_grade_point', name: 'total_grade_point', width: '15%' }
      ],
      columnDefs: [],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };
    loadDT(dt_ajax_table, config);
  }

  // Hide/disable publish button initially
  $(".form-publish-all").addClass("d-none");
  $(".btn-publish").prop("disabled", true);

  // SEARCH BUTTON CLICK
  $(document).on('click', '#search', function () {
    if (!$('#term_id').val() || !$('#university_program_id').val() || !$('#program_id').val()) {
      toastr.warning("Please select all filters (Term, University Program, and Program)");
      $(".form-publish-all").addClass("d-none");
      $(".btn-publish").prop("disabled", true);
      return false;
    }

    config.data = {
      term_id: $('#term_id').val(),
      university_program_id: $('#university_program_id').val(),
      program_id: $('#program_id').val(),
      section_id: $('#section_id').val(),
      academic_struct_id: $('#academic_struct_id').val(),
      datatable: true
    };

    var dt = loadDT(dt_ajax_table, config);

    $(".form-publish-all").addClass("d-none");
    $(".btn-publish").prop("disabled", true);

    $(dt_ajax_table)
      .off('xhr.dt')
      .on('xhr.dt', function (e, settings, json, xhr) {
        if (json && json.data && json.data.length > 0) {
          $(".form-publish-all").removeClass("d-none");
          $(".btn-publish").prop("disabled", false);
        } else {
          $(".form-publish-all").addClass("d-none");
          $(".btn-publish").prop("disabled", true);
        }
      });
  });

  // Disable Publish if any dropdown changes
  $(document).on('change', '#term_id, #university_program_id, #program_id, #section_id, #academic_struct_id', function () {
    $(".form-publish-all").addClass("d-none");
    $(".btn-publish").prop("disabled", true);
  });

  // Filter input (optional)
  $('input.dt-input').on('keyup', function () {
    filterColumn($(this).attr('data-column'), $(this).val());
  });

  // Remove small classes
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 500);

  // PUBLISH FORM SUBMIT
  $(document).on('submit', '.form-publish-all', function (event) {
    event.preventDefault();

    var action = $(this).attr('action');

    if (!$('#term_id').val() || !$('#university_program_id').val() || !$('#program_id').val()) {
      toastr.error("Please select Term, University Program, and Program before publishing.");
      return false;
    }

    Swal.fire({
      title: 'Are you sure you want to publish results for this Term, Program & Term Category combination?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes',
      cancelButtonText: 'No',
      customClass: {
        confirmButton: 'btn btn-primary me-3',
        cancelButton: 'btn btn-label-secondary'
      },
      buttonsStyling: false
    }).then(function (result) {
      if (result.value) {
        $(".btn-publish").prop("disabled", true);
        $.ajax({
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          url: action,
          type: 'POST',
          data: {
            term_id: $('#term_id').val(),
            university_program_id: $('#university_program_id').val(),
            program_id: $('#program_id').val(),
            section_id: $('#section_id').val(),
            academic_struct_id: $('#academic_struct_id').val()
          },
          success: function (response) {
            if (response.error) {
              toastr.error(response.error);
            } else {
              Swal.fire({
                title: response.success,
                icon: 'success',
                customClass: { confirmButton: 'btn btn-primary' },
                buttonsStyling: false
              });
              $(".form-publish-all").addClass("d-none");
            }
          },
          complete: function () {
            loadDT(dt_ajax_table, config);
            $(".btn-publish").prop("disabled", true);
          },
          error: function () {
            toastr.error("Something went wrong! Please try again");
            $(".btn-publish").prop("disabled", false);
          }
        });
      }
    });
  });
});