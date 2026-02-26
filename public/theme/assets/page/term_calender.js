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
                {data: 'activity', name: 'activity', width: '30%'},
                {data: 'term', name: 'adm_tran_term_calender.term_id', width: '20%'},
                {data: 'program', name: 'adm_tran_term_calender.program_id', width: '10%'},
                {data: 'start_date', name: 'start_date', width: '20%'},
                {data: 'end_date', name: 'end_date', width: '20%'},
                {data: 'action', name: 'action', width: '10%', orderable: false, searchable: false, className: "text-center"}

            ],
            columnDefs: [],
            order: [[1, 'desc']],
            select: {
                style: 'multi',
                selector: 'td:first-child .dt-checkboxes'
            }
        };
        
        loadDT(dt_ajax_table, config);
    }
    
    $(document).on('click', '#search', function() {
        config.data = {
            term_id: $('#term_id').val(),
            university_program_id: $('#university_program_id').val(),
            program_id: $('#program_id').val(),
            activity_name: $('#activity_name').val(), // if you have input for activity
            datatable: true
        };
        loadDT(dt_ajax_table, config);
    });

    $(document).on('click', '.btn-label-primary', function(e) {
        e.preventDefault();
        $('#term_id').val('').trigger('change');
        $('#university_program_id').val('').trigger('change');
        $('#program_id').val('').trigger('change');
        $('#activity_name').val('');
        
        config.data = {
            datatable: true
        };
        loadDT(dt_ajax_table, config);
    });
     $(document).on('submit', '.form-delete', function(event) {
    event.preventDefault();
    var termText = $(this).data('title'),
        data = $(this).serialize(),
        action = $(this).attr('action');
    Swal.fire({
      title: 'Are you sure you want to delete  ?',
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
        $.ajax({
          url: action,
          data: data,
          type: 'POST',
          success: function(response) {
            if(response.error) {
              toastr.error(response.error);
            } else {
              loadDT(dt_ajax_table, config);
              Swal.fire({
                title: response.success,
                text:  response.success_details,
                icon: 'success',
                customClass: {
                  confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
              }); 
            }
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            toastr.error("Something went wrong! Please try again");
          }
        });
      }
    });    
  });
});
loadSelect2();
