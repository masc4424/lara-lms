window.onload = (function () {
  const dt_ajax_table = '.datatables-ajax';
  if ($(dt_ajax_table).length > 0) {
    const page = $('.card-datatable').data('page');
    const ajaxUrl = $('.card-datatable').data('ajax-url');

    const config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search " + page.toLowerCase() + " here",
      },
      columns: [
        { data: 'student_id', width: '1%' },
        { data: 'student_name', name: 'student_name', width: '10%' },
        { data: 'semester', name: 'semester', width: '10%' },
        { data: 'marksheet', name: 'marksheet', width: '10%', orderable: false, searchable: false, className: "text-center" }
      ],
      columnDefs: [
        {
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return `<input type="checkbox" class="dt-checkboxes form-check-input student-checkbox" name="student_id[]" value="${full.student_id}">`;
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input select-all-checkbox">'
          }
        },
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      },
      drawCallback: function () {
        togglePrintButton();
      }
    };

    loadDT(dt_ajax_table, config);

    // Checkbox handling
    $(document).on('change', '.student-checkbox, .select-all-checkbox', togglePrintButton);

    $(document).on('change', '.select-all-checkbox', function () {
      const isChecked = $(this).is(':checked');
      $('.student-checkbox').prop('checked', isChecked);
      togglePrintButton();
    });

    function togglePrintButton() {
      const selected = $('.student-checkbox:checked').length > 0;
      $('#print-all-btn').toggleClass('disabled', !selected);
    }

    $(document).on('click', '#print-all-btn', function (e) {
      e.preventDefault();
      if ($(this).hasClass('disabled')) return;

      const selectedIds = $('.student-checkbox:checked')
        .map(function () { return $(this).val(); })
        .get();

      if (selectedIds.length === 0) {
        toastr.warning('Please select at least one student to finalize.');
        return;
      }

      const url = $(this).attr('href');
      const parts = url.split('/');
      const university_program_id = parts[parts.length - 2];
      const program_id = parts[parts.length - 1];

      Swal.fire({
        title: 'Are you sure?',
        text: 'This will finalize marksheets for the selected students.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, finalize all',
        cancelButtonText: 'Cancel',
        customClass: {
          confirmButton: 'btn btn-primary me-3',
          cancelButton: 'btn btn-label-secondary'
        },
        buttonsStyling: false
      }).then((result) => {
        if (result.isConfirmed) {
          $.ajax({
            url: url,
            method: 'POST',
            data: {
              _token: $('meta[name="csrf-token"]').attr('content'),
              selected_students: selectedIds,
              university_program_id: university_program_id,
              program_id: program_id
            },
            beforeSend: function () {
              $('#print-all-btn').prop('disabled', true).text('Finalizing...');
            },
            success: function (res) {
              if (res.success) {
                toastr.success(res.message || 'All selected marksheets finalized successfully.');
                $('.datatables-ajax').DataTable().ajax.reload(null, false);
              } else {
                toastr.warning(res.message || 'Some issue occurred while finalizing.');
              }
            },
            error: function (xhr) {
              toastr.error('Something went wrong while finalizing marksheets.');
            },
            complete: function () {
              $('#print-all-btn').prop('disabled', false).text('Finalize All');
            }
          });
        }
      });
    });
  }
});