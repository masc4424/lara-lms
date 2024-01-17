'use strict';


var dt_ajax_table = '.datatables-ajax',
page = $('.card-datatable').data('page'),
ajaxUrl = $('.card-datatable').data('ajax-url');

$(function () {
    if (dt_ajax_table.length) {
        var config = {
            url: ajaxUrl,
            language: {
                searchPlaceholder: "Search "+page.toLowerCase()+" here",
            },
            columns: [
                {data: 'client_id', width: '5%'},
                {data: 'name', name: 'name', width: '15%'},
                {data: 'code', name: 'code', width: '15%'},
                {data: 'active_from', name: 'active_from', width: '15%'},
                {data: 'active_to', name: 'active_to', width: '15%'},
                {data: 'is_active', name: 'is_active', width: '10%'},
                //{data: 'terms', name: 'terms', width: '30%'},
                {data: 'action', name: 'action', width: '15%', orderable: false, searchable: false, className: "text-center"}
            ],
            columnDefs  : [
                {
                targets: 0,
                searchable: false,
                orderable: false,
                render: function (data, type, full, meta) {
                    return '<input type="checkbox" class="dt-checkboxes form-check-input" name="user_id[]" value="'+full.id+'">';
                },
                checkboxes: {
                    selectRow: true,
                    selectAllRender: '<input type="checkbox" class="form-check-input">'
                }
                },
                {
                targets: 5,
                render: function (data, type, full, meta) {
                    var $status_number = full['is_active'];
                    var $status = {
                    'y': { title: 'Active', class: ' bg-label-success' },
                    'n': { title: 'Inactive', class: ' bg-label-danger' },
                    };
                    if (typeof $status[$status_number] === 'undefined') {
                    return data;
                    }
                    return (
                    '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
                    );
                }
                },
                // { 
                // targets: 3 , 
                // orderable:  false,
                // }
            ],
            order: [],
            select: {
                style: 'multi'
            }
            };
            loadDT(dt_ajax_table, config);
        }
    }   
);