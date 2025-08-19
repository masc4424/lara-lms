window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';
  if ($(dt_ajax_table).length > 0) {
    var page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search " + page.toLowerCase() + " here",
      },
      columns: [
        { data: 'program_student_id', width: '1%' },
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
            return '<input type="checkbox" class="dt-checkboxes form-check-input student-checkbox" name="user_id[]" value="' + data + '">';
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
        togglePrintButton(); // check on each redraw
      }
    };
    loadDT(dt_ajax_table, config);
    
    // Bind checkbox events after table load
    $(document).on('change', '.student-checkbox, .select-all-checkbox', function () {
      togglePrintButton();
    });
    
    // Handle select all functionality
    $(document).on('change', '.select-all-checkbox', function () {
      var isChecked = $(this).is(':checked');
      $('.student-checkbox').prop('checked', isChecked);
      togglePrintButton();
    });
    
    function togglePrintButton() {
      const selected = $('.student-checkbox:checked').length > 0;
      $('#print-all-btn').toggleClass('disabled', !selected);
    }
    
    // Handle Print All button click
    $(document).on('click', '#print-all-btn', function(e) {
      e.preventDefault();

      if ($(this).hasClass('disabled')) return;

      const selectedIds = $('.student-checkbox:checked').map(function() {
        return $(this).val();
      }).get();

      const form = $('<form>', {
        method: 'POST',
        action: $(this).attr('href'),
        target: '_blank'
      }).append(
        $('<input>', {
          type: 'hidden',
          name: '_token',
          value: $('meta[name="csrf-token"]').attr('content')
        }),
        $('<input>', {
          type: 'hidden',
          name: 'selected_students',
          value: selectedIds.join(',')
        })
      );

      $('body').append(form);
      form.submit();
      form.remove();
    });
    
    // Search functionality
    $(document).on('click', '#search', function () {
      config.data = {
        term_name: $('#term_name').val(),
        datatable: true
      };
      loadDT(dt_ajax_table, config);
    });
  }
});