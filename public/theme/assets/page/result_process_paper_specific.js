window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax-e';
  var ajaxUrl = $(dt_ajax_table).closest('.card-datatable').data('ajax-url');

  if ($(dt_ajax_table).length > 0) {
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search course here",
      },
      columns: [
        { data: 'course_name', name: 'course_name', width: '25%' },
        { data: 'action', name: 'action', width: '10%' }
      ],
      order: [],
    };
    loadDT(dt_ajax_table, config);
  }

  $(document).on('click', '.paper-result-process-btn', function () {
    const scheduleDetailsId = $(this).data('id');

    Swal.fire({
        title: 'Are you sure?',
        text: 'You are about to process result for this paper.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes',
        cancelButtonText: 'Cancel',
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: scheduleDetailsProcess, 
                type: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    examination_schedule_details_id: scheduleDetailsId
                },
                success: function (response) {
                    Swal.fire('Success', response.message, 'success');
                     loadDT(dt_ajax_table, config);
                },
                error: function (xhr) {
                    Swal.fire('Error', 'Something went wrong.', 'error');
                }
            });
        }
    });
});

});
