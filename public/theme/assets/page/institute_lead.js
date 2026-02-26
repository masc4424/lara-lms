window.onload = function () {
    var dt_ajax_table = '.datatables-ajax';
    if ($(dt_ajax_table).length > 0) {
        var ajaxUrl = $('.card-datatable').data('ajax-url');

      
        $(dt_ajax_table).DataTable({
            processing: true,
            serverSide: true,
            ajax: ajaxUrl,
            columns: [
                {
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    width: '5%',
                    orderable: false,
                    searchable: false   
                },
                { data: 'institute_name', name: 'institute_name', width: '30%' },
                { data: 'spoc_name', name: 'spoc_name', width: '25%' },
                { data: 'spoc_email', name: 'spoc_email', width: '25%' },
                { data: 'spoc_mobile', name: 'spoc_mobile', width: '15%' }
            ],
            order: [[1, 'desc']]
        });

    }
};
