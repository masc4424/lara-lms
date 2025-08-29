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
                {data: 'activity', name: 'activity', width: '50%'},
                {data: 'start_date', name: 'start_date', width: '25%'},
                {data: 'end_date', name: 'end_date', width: '25%'},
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
});
loadSelect2();
