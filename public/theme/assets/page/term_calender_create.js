loadSelect2();
loadDateTimePicker();
$(function () {
  var dt_ajax_table = '.datatables-ajax';
  if ($(dt_ajax_table).length>0) {
    var page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'checkbox', name: 'checkbox', width: '5%', orderable: false, searchable: false},
        {data: 'name', name: 'name', width: '30%'},
      ],
      
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };   
      loadDT(dt_ajax_table, config);
  }
});
$(document).ready(function () {
    $('#btnNext').on('click', function () {
        $(this).hide();

        $('#dataTableCard').removeClass('d-none');
        $('#submitDiv').removeClass('d-none');
    });
});
$(document).ready(function () {
    $('#btnSubmit').prop('disabled', true);

    $(document).on('change', '.program-checkbox', function () {
        let selectedPrograms = $('.program-checkbox:checked').length;
        $('#btnSubmit').prop('disabled', selectedPrograms === 0);
    });

    $(document).on('click', '#btnSubmit', function () {
        let selectedPrograms = [];
        $('.program-checkbox:checked').each(function () {
            selectedPrograms.push($(this).val());
        });

        if (selectedPrograms.length === 0) {
            console.log("Please select at least one University Program");
            return;
        }

        let data = {
            term_id: $('#term_id').val(),
            category_calender_activity_id: $('#category_calender_activity_id').val(),
            program_ids: $('#program_id').val(),   
            start_on: $('#start_on').val(),
            end_at: $('#end_at').val(),
            university_programs: selectedPrograms,
            _token: $('meta[name="csrf-token"]').attr('content')
        };

        $.ajax({
            url: storeUrl,
            type: "POST",
            data: data,
            dataType: "json",
            success: function (res) {
                if (res.success) {
                    window.location.href = res.redirect_url; // redirect from backend
                } else {
                    console.log(res.message || "Something went wrong");
                }
            },
            error: function (xhr) {
                console.log(xhr.responseJSON?.message || "Server error occurred");
            }
        });
    });
});


