'use strict';

window.onload = (function () {
    var dt_ajax_table = '.datatables-ajax',
        page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');

    if ($(dt_ajax_table).length) {
        var config = {
            processing: true,
            serverSide: true,
            ajax: {
                url: ajaxUrl,
                type: "GET"
            },
            language: {
                searchPlaceholder: "Search " + page.toLowerCase() + " here",
            },
            searching: false,
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'name', name: 'name' },
                { data: 'program_name', name: 'program_name' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            order: [],
            dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',  // Ensures buttons show up
            buttons: [
                {
                    extend: 'collection',
                    className: 'btn btn-label-primary dropdown-toggle',
                    text: '<i class="ti ti-file-export me-sm-1"></i> <span class="d-none d-sm-inline-block">Export</span>',
                    buttons: [
                        {
                            extend: 'csv',
                            text: '<i class="ti ti-file-text me-1"></i>CSV',
                            className: 'dropdown-item',
                            exportOptions: { columns: [0, 1, 2] }
                        },
                        {
                            extend: 'excel',
                            text: '<i class="ti ti-file-spreadsheet me-1"></i>Excel',
                            className: 'dropdown-item',
                            exportOptions: { columns: [0, 1, 2] }
                        },
                        {
                            extend: 'pdf',
                            text: '<i class="ti ti-file-description me-1"></i>PDF',
                            className: 'dropdown-item',
                            exportOptions: { columns: [0, 1, 2] },
                            customize: function (doc) {
                                doc.styles.tableHeader.alignment = 'center';
                                doc.content[1].table.body.forEach(function (row) {
                                    row.forEach(function (cell) {
                                        cell.alignment = 'center';
                                    });
                                });
                                doc.content[1].margin = [80, 20, 80, 20];
                                doc.styles.tableHeader.fontSize = 12;
                                doc.styles.tableHeader.bold = true;
                                doc.content[1].table.widths = ['30%', '30%', '40%'];
                            }
                        }
                    ]
                }
            ]
        };

        var table = $(dt_ajax_table).DataTable(config);

        // Handle search button click
        $(document).on('click', '#search', function () {
            table.ajax.url(ajaxUrl + "?academic_struct_id=" + $('#department_id').val() + "&university_program_id=" + $('#university_program_id').val()).load();
        });
    }

    loadSelect2();
});