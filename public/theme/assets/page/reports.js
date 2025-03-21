/**
 * DataTables Basic
 */

'use strict';

let fv, offCanvasEl;

// datatable (jquery)
$(function () {
  var dt_basic_table = $('.datatables-basic'),
    dt_basic;

  // DataTable with buttons
  // --------------------------------------------------------------------

  if (dt_basic_table.length) {
    dt_basic = dt_basic_table.DataTable({
      order: [[1, 'desc']],
      scrollX: true,
      dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
      displayLength: 10,
      lengthMenu: [10, 25, 50, 75, 100, 200],
      language: {
        searchPlaceholder: "Search "+title.toLowerCase().replace('today&#039;s', "today's") +" here",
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
                format: {
                  body: function (inner, coldex, rowdex) {
                    if (inner.length <= 0) return inner;
                    var el = $.parseHTML(inner);
                    var result = '';
                    $.each(el, function (index, item) {
                      if (item.classList !== undefined && item.classList.contains('user-name')) {
                        //result = result + item.lastChild.firstChild.textContent;
                        result = result + item.querySelector('.emp_name').textContent;
                      } else if (item.innerText === undefined) {
                        result = result + item.textContent;
                      } else result = result + item.innerText;
                    });
                    return result;
                  }
                }
              }
            },
            {
              extend: 'excel',
              text: '<i class="ti ti-file-spreadsheet me-1"></i>Excel',
              className: 'dropdown-item',
              exportOptions: {
                columns: columns,
                // prevent avatar to be display
                format: {
                  body: function (inner, coldex, rowdex) {
                    if (inner.length <= 0) return inner;
                    var el = $.parseHTML(inner);
                    var result = '';
                    $.each(el, function (index, item) {
                      if (item.classList !== undefined && item.classList.contains('user-name')) {
                        //result = result + item.lastChild.firstChild.textContent;
                        result = result + item.querySelector('.emp_name').textContent;
                      } else if (item.innerText === undefined) {
                        result = result + item.textContent;
                      } else result = result + item.innerText;
                    });
                    return result;
                  }
                }
              }
            },
            {
              extend: 'pdf',
              text: '<i class="ti ti-file-description me-1"></i>Pdf',
              className: 'dropdown-item',
              exportOptions: {
                columns: columns,
                // prevent avatar to be display
                format: {
                  body: function (inner, coldex, rowdex) {
                    if (inner.length <= 0) return inner;
                    var el = $.parseHTML(inner);
                    var result = '';
                    $.each(el, function (index, item) {
                      if (item.classList !== undefined && item.classList.contains('user-name')) {
                        //result = result + item.lastChild.firstChild.textContent;
                        result = result + item.querySelector('.emp_name').textContent;
                      } else if (item.innerText === undefined) {
                        result = result + item.textContent;
                      } else result = result + item.innerText;
                    });
                    return result;
                  }
                }
              },
              customize: function (doc) {
                doc.pageOrientation = 'landscape'; // Sets page to landscape mode
                doc.pageSize = 'A4'; // Increases page size to fit more content
                doc.defaultStyle.fontSize = 9; // Reduces font size for better fit
                doc.styles.tableHeader.fontSize = 10; // Adjusts header font size
                // Center-align headers
                doc.styles.tableHeader.alignment = 'center';

                // Center-align table content
                doc.content[1].table.body.forEach(function (row) {
                    row.forEach(function (cell) {
                        cell.alignment = 'center';
                    });
                });
                // Auto-adjust column widths
                let tableWidth = doc.content[1].table.widths;
                if (tableWidth) {
                  doc.content[1].table.widths = Array(tableWidth.length).fill('*'); // Distribute width evenly
                }
                // Center the entire table on the page
                doc.content[1].layout = 'lightHorizontalLines';
                doc.content[1].margin = [30, 20, 30, 20]; // Adjust margins
                doc.content[1].alignment = 'center'; // Center the entire table
                
                // Make sure the page has enough space
                doc.content[1].table.widths = Array(doc.content[1].table.body[0].length).fill('auto');
              }
            },
          ]
        },
      ],
    });
    $('div.head-label').html('<h5 class="card-title mb-0">'+title+'</h5>');
  }

  loadSelect2();

  // Delete Record
  $('.datatables-basic tbody').on('click', '.delete-record', function () {
    dt_basic.row($(this).parents('tr')).remove().draw();
  });

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 300);
});