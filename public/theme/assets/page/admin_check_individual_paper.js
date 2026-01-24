'use strict';

window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';
  var dataTable; // Store DataTable instance
  
  if ($(dt_ajax_table).length > 0) {
    var config = {
      ajax: {
        url: ajaxUrl,
        type: 'GET',
        data: function(d) {
          // Add custom filter data
          d.sort_by = $('#sort_by').val();
          d.section = $('#section').val();
          d.status = $('#status').val();
          d.datatable = true;
        }
      },
      searchDelay: 500,
      language: {
        searchPlaceholder: "Search student here",
      },
      columns: [
        {data: 'student_id', name: 'u.identification_number', width: '12%'},
        {data: 'name', name: 'u.fname', width: '20%'},
        {data: 'email', name: 'u.email', width: '18%', visible: false}, // Hidden column
        {data: 'program_name', name: 'up.name', width: '20%'},
        {data: 'is_active', width: '10%'},
        {data: 'evaluation_time', width: '15%', visible: false},
        {data: 'marks', width: '10%'},
        {data: 'action', width: '15%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs: [
        {
          targets: 5, // evaluation_time column
          render: function (data, type, full, meta) {
            return (data) ? data : '-'
          }
        },
        { 
          targets: 6, // marks column
          orderable: false,
        }
      ],
      order: [],
      dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
      buttons: [
        {
          extend: 'collection',
          className: 'btn btn-label-primary dropdown-toggle',
          text: '<i class="ti ti-file-export me-sm-1"></i> <span class="d-none d-sm-inline-block">Export</span>',
          buttons: [
            {
              extend: 'csv',
              text: '<i class="ti ti-file-text me-1"></i>Csv',
              className: 'dropdown-item',
              exportOptions: {
                columns: [0, 1, 2, 3, 4, 5, 6], // Export all columns including hidden email
                format: {
                  body: function (data, row, column, node) {
                    // Handle empty data
                    if (!data || data.length <= 0) return '';
                    
                    // If data is already plain text, return it
                    if (typeof data === 'string' && data.indexOf('<') === -1) {
                      return data.trim();
                    }
                    
                    var result = '';
                    
                    try {
                      // Create a temporary div to parse HTML
                      var tempDiv = document.createElement('div');
                      tempDiv.innerHTML = data;
                      
                      // Check if it contains emp_name class (for name column)
                      var empNameEl = tempDiv.querySelector('.emp_name');
                      if (empNameEl) {
                        result = empNameEl.textContent || empNameEl.innerText || '';
                      } else {
                        // Use textContent to get clean text without HTML
                        result = tempDiv.textContent || tempDiv.innerText || '';
                      }
                    } catch (e) {
                      console.error('Error parsing HTML in CSV export:', e);
                      // Fallback: strip HTML tags manually
                      result = data.replace(/<[^>]*>/g, '');
                    }
                    
                    // Clean up the result
                    result = result
                      .replace(/&amp;/g, '&')
                      .replace(/&lt;/g, '<')
                      .replace(/&gt;/g, '>')
                      .replace(/&quot;/g, '"')
                      .replace(/&#039;/g, "'")
                      .replace(/&nbsp;/g, ' ')
                      .replace(/\s+/g, ' ') // Normalize whitespace
                      .trim();
                    
                    return result || '';
                  }
                }
              }
            },
            {
              extend: 'excel',
              text: '<i class="ti ti-file-spreadsheet me-1"></i>Excel',
              className: 'dropdown-item',
              exportOptions: {
                columns: [0, 1, 2, 3, 4, 5, 6], // Export all columns including hidden email
                format: {
                  body: function (data, row, column, node) {
                    // Handle empty data
                    if (!data || data.length <= 0) return '';
                    
                    // If data is already plain text, return it
                    if (typeof data === 'string' && data.indexOf('<') === -1) {
                      return data.trim();
                    }
                    
                    var result = '';
                    
                    try {
                      // Create a temporary div to parse HTML
                      var tempDiv = document.createElement('div');
                      tempDiv.innerHTML = data;
                      
                      // Handle emp_name class specifically (for name column)
                      var empNameEl = tempDiv.querySelector('.emp_name');
                      if (empNameEl) {
                        result = empNameEl.textContent || empNameEl.innerText || '';
                      } else {
                        // Use textContent to get clean text without HTML
                        result = tempDiv.textContent || tempDiv.innerText || '';
                      }
                    } catch (e) {
                      console.error('Error parsing HTML in Excel export:', e);
                      // Fallback: strip HTML tags manually
                      result = data.replace(/<[^>]*>/g, '');
                    }
                    
                    // Clean up the result
                    result = result
                      .replace(/&amp;/g, '&')
                      .replace(/&lt;/g, '<')
                      .replace(/&gt;/g, '>')
                      .replace(/&quot;/g, '"')
                      .replace(/&#039;/g, "'")
                      .replace(/&nbsp;/g, ' ')
                      .replace(/\s+/g, ' ') // Normalize whitespace
                      .trim();
                    
                    return result || '';
                  }
                }
              }
            },
            {
              extend: 'pdf',
              text: '<i class="ti ti-file-description me-1"></i>Pdf',
              className: 'dropdown-item',
              exportOptions: {
                columns: [0, 1, 2, 3, 4, 6], // Export visible columns (excluding hidden email and evaluation_time)
                format: {
                  body: function (data, row, column, node) {
                    // Handle empty or null data
                    if (!data || data === null || data === undefined) {
                      return '';
                    }
                    
                    // Convert to string if not already
                    data = String(data);
                    
                    // If data is already plain text, return it
                    if (data.indexOf('<') === -1) {
                      return data.trim();
                    }
                    
                    var result = '';
                    
                    try {
                      // Create a temporary div to parse HTML
                      var tempDiv = document.createElement('div');
                      tempDiv.innerHTML = data;
                      
                      // Check if it contains emp_name class
                      var empNameEl = tempDiv.querySelector('.emp_name');
                      if (empNameEl) {
                        result = empNameEl.textContent || empNameEl.innerText || '';
                      } else {
                        // Extract all text content
                        result = tempDiv.textContent || tempDiv.innerText || '';
                      }
                      
                      // Clean the result for PDF export
                      result = result
                        .replace(/&amp;/g, '&')
                        .replace(/&lt;/g, '<')
                        .replace(/&gt;/g, '>')
                        .replace(/&quot;/g, '"')
                        .replace(/&#039;/g, "'")
                        .replace(/&nbsp;/g, ' ')
                        .replace(/[\u0000-\u001F\u007F-\u009F]/g, '') // Remove control characters
                        .replace(/[^\x20-\x7E\u00A0-\u024F\u1E00-\u1EFF]/g, '') // Keep only safe printable characters
                        .replace(/\s+/g, ' '); // Normalize whitespace
                      
                      return result.trim();
                    } catch (e) {
                      console.error('Error parsing HTML in PDF export:', e);
                      // Fallback: strip HTML tags manually
                      result = data.replace(/<[^>]*>/g, '').trim();
                      return result || '';
                    }
                  }
                }
              },
              customize: function (doc) {
                // Page setup
                doc.pageOrientation = 'landscape';
                doc.pageSize = 'A4';
                doc.defaultStyle.fontSize = 9;
                
                // Header styles
                doc.styles.tableHeader = {
                  fontSize: 11,
                  alignment: 'center',
                  fillColor: '#2c3e50',
                  color: '#ffffff'
                };

                // Set column widths for 6 columns (Student ID, Name, Email, Program, Status, Marks)
                doc.content[1].table.widths = [
                  '15%',  // Student ID
                  '25%',  // Name
                  '20%',  // Email  
                  '20%',  // Program
                  '10%',  // Status
                  '10%'   // Marks
                ];

                // Process table rows
                doc.content[1].table.body.forEach(function (row, rowIndex) {
                  if (!Array.isArray(row)) return;

                  row.forEach(function (cell, cellIndex) {
                    if (typeof cell !== 'object' || cell === null) {
                      row[cellIndex] = { text: String(cell || '') };
                      cell = row[cellIndex];
                    }

                    // Apply header styling to first row
                    if (rowIndex === 0) {
                      cell.fillColor = '#2c3e50';
                      cell.color = '#ffffff';
                      cell.bold = true;
                    }
                    
                    if (!cell.hasOwnProperty('text')) {
                      cell.text = '';
                    }
                    
                    // Clean text content
                    if (cell.text) {
                      var cleanText = String(cell.text)
                        .replace(/&amp;/g, '&')
                        .replace(/&lt;/g, '<')
                        .replace(/&gt;/g, '>')
                        .replace(/&quot;/g, '"')
                        .replace(/&#039;/g, "'")
                        .replace(/&nbsp;/g, ' ')
                        .replace(/[\u0000-\u001F\u007F-\u009F]/g, '')
                        .replace(/[^\x20-\x7E\u00A0-\u024F\u1E00-\u1EFF]/g, '')
                        .replace(/\s+/g, ' ');
                      
                      cell.text = cleanText.trim();
                    }
                    
                    // Set alignment based on column
                    if (cellIndex === 0 || cellIndex === 1) {
                      cell.alignment = 'left';   // Student ID and Name
                    } else {
                      cell.alignment = 'center'; // Other columns
                    }
                  });
                });

                // Add title
                doc.content.splice(0, 0, {
                  text: 'Student Examination Results',
                  style: 'header',
                  alignment: 'center',
                  margin: [0, 0, 0, 20]
                });

                doc.styles.header = {
                  fontSize: 16,
                  alignment: 'center',
                  color: '#2c3e50'
                };
              }
            }
          ]
        }
      ]
    };

    // Initialize DataTable directly
    dataTable = $(dt_ajax_table).DataTable(config);
    
    loadSelect2();
  }

  loadSelect2();

  // Function to filter specific column
  function filterColumn(columnIndex, searchValue) {
    if (dataTable) {
      dataTable.column(columnIndex).search(searchValue).draw();
    }
  }

  // on key up from input field
  // $('input.dt-input').on('keyup', function () {
  //   if (dataTable) {
  //     dataTable.search($(this).val()).draw();
  //   }
  // });
  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);

  // Handle filter changes
  $(document).on('change', '.search-data', function() {
    if (dataTable) {
      // Reload the DataTable with new parameters
      dataTable.ajax.reload();
    }
  });
});