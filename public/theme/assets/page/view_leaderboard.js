    'use strict';

//Datatable
$(function () {
    var dt_basic_table = $('#studentTable'),
        dt_basic;

      // DataTable with buttons
      // --------------------------------------------------------------------

      if (dt_basic_table.length) {
        dt_basic = dt_basic_table.DataTable({
          order: [[1, 'desc']],
          dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
          displayLength: 10,
          lengthMenu: [10, 25, 50, 75, 100, 200],
          language: {
            searchPlaceholder: "Search here",
          },
          buttons: [
            {
              extend: 'collection',
              className: 'btn btn-label-primary dropdown-toggle',
              text: '<i class="ti ti-file-export me-sm-1"></i> <span class="d-none d-sm-inline-block">Export</span>',
              buttons: [
                {
                  extend: 'csv',
                  text: '<i class="ti ti-file-text me-1" ></i>Csv',
                  className: 'dropdown-item',
                  exportOptions: {
                    columns: columns,
                    // prevent avatar to be display
                  }
                },
                {
                  extend: 'excel',
                  text: '<i class="ti ti-file-spreadsheet me-1"></i>Excel',
                  className: 'dropdown-item',
                  exportOptions: {
                    columns: columns,
                    // prevent avatar to be display                
                  }
                },
                {
                  extend: 'pdf',
                  text: '<i class="ti ti-file-description me-1"></i>Pdf',
                  className: 'dropdown-item',
                  exportOptions: {
                    columns: columns,
                    // prevent avatar to be display
                  }
                },
              ]
            },
          ],
        });
        //$('div.head-label').html('<h5 class="card-title mb-0">'+title+'</h5>');
      }
    });