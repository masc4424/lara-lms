'use strict';

$(function () {
    var dt_ajax_table = '.datatables-ajax',
        page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');

    if (dt_ajax_table.length) {
        var config = {
            url: ajaxUrl,
            language: {
                searchPlaceholder: "Search " + page.toLowerCase() + " here",
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'name', name: 'name' },
                { data: 'program_name', name: 'program_name' },
               
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            order: [], 
        };

        loadDT(dt_ajax_table, config);
    }

    $(document).on('click', '#search', function () {
        config.data = {
            academic_struct_id: $('#academic_struct_id').val(),
            university_program_id: $('#university_program_id').val(),
            hod: $('#hod').val(),
            datatable: true
        };
        loadDT(dt_ajax_table, config);
    });

    loadSelect2();
    loadPophover();
});
