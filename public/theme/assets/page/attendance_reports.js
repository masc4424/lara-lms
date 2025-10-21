'use strict';
loadSelect2();
loadDatePicker();

window.onload = (function () {
  var dt_ajax_table1 = '.datatables-ajax-1';
  var dt_ajax_table2 = '.datatables-ajax-2';
  
  var config1 = {
    url: ajaxUrl,
    columns: [
      {data: 'course_name', name: 'course_name'},
      {data: 'section', name: 'section'},
      {data: 'start_time', name: 'start_time'},
      {data: 'teacher', name: 'teacher'},
      {data: 'student_attendance', name: 'student_attendance'},
      {data: 'action', name: 'action', orderable: false, searchable: false},
    ],
    columnDefs: [],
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

  var config2 = {
    url: ajaxUrl2,
    columns: [
      {data: 'course_name', name: 'course_name'},
      {data: 'section', name: 'section'},
      {data: 'start_time', name: 'start_time'},
      {data: 'teacher', name: 'teacher'},
      {data: 'location', name: 'location'},
      {data: 'student_attendance', name: 'student_attendance'},
      {data: 'action', name: 'action', orderable: false, searchable: false},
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

  // Initialize the correct table based on is_new value
  // Default to 'on' (online) if not 'off'
  if (is_new == 'off') {
    loadDT(dt_ajax_table2, config2);
  } else {
    // Default to online tab
    loadDT(dt_ajax_table1, config1);
  }

  // Handle tab switching
  $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
    var table = $(e.target).data("table");
    
    // Destroy existing DataTables before creating new ones
    if ($.fn.DataTable.isDataTable(dt_ajax_table1)) {
      $(dt_ajax_table1).DataTable().destroy();
    }
    if ($.fn.DataTable.isDataTable(dt_ajax_table2)) {
      $(dt_ajax_table2).DataTable().destroy();
    }

    // Load the appropriate table
    if (table == 2) {
      loadDT(dt_ajax_table2, config2);
    } else {
      loadDT(dt_ajax_table1, config1);
    }
  });

  // Handle search button click
  $(document).on('click', '#search', function() {
    var searchData = {
      term_id: $('#term_id').val(),
      program_id: $('#program_id').val(),
      course_id: $('#course_id').val(),
      date: $('#date').val(),
      datatable: true
    };

    // Check which tab is active
    var activeTab = $('.nav-link.active').attr('aria-controls');
    
    // Destroy and reload the appropriate table
    if (activeTab === 'nav-off-attendance') {
      if ($.fn.DataTable.isDataTable(dt_ajax_table2)) {
        $(dt_ajax_table2).DataTable().destroy();
      }
      config2.data = searchData;
      loadDT(dt_ajax_table2, config2);
    } else {
      if ($.fn.DataTable.isDataTable(dt_ajax_table1)) {
        $(dt_ajax_table1).DataTable().destroy();
      }
      config1.data = searchData;
      loadDT(dt_ajax_table1, config1);
    }
  });

  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);
});