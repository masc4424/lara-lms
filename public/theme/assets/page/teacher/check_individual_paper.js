'use strict';

$(function () {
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
      // processing: true,
      // serverSide: true,
      searchDelay: 500,
      language: {
        searchPlaceholder: "Search student here",
      },
      columns: [
        {data: 'name', name: 'u.fname', width: '25%'},
        {data: 'is_active', width: '10%'},
        {data: 'marks', width: '10%'},
        {data: 'action', width: '25%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs: [
        {
          targets: 2,
          render: function (data, type, full, meta) {
            return (data) ? data : '-'
          }
        },
        { 
          targets: 3, 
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
                columns: [0, 1, 2], // Export only first 3 columns (excluding action column)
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
                        
                        // If still empty, try getting text from all child elements
                        if (!result.trim()) {
                          var allText = [];
                          var walker = document.createTreeWalker(
                            tempDiv,
                            NodeFilter.SHOW_TEXT,
                            null,
                            false
                          );
                          var textNode;
                          while (textNode = walker.nextNode()) {
                            if (textNode.nodeValue.trim()) {
                              allText.push(textNode.nodeValue.trim());
                            }
                          }
                          result = allText.join(' ');
                        }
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
                columns: [0, 1, 2], // Export only first 3 columns (excluding action column)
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
                        
                        // If still empty, try getting text from visible elements only
                        if (!result.trim()) {
                          var visibleElements = tempDiv.querySelectorAll('*:not([style*="display: none"]):not([style*="display:none"])');
                          var textParts = [];
                          
                          Array.from(visibleElements).forEach(function(el) {
                            var text = el.textContent || el.innerText || '';
                            if (text.trim() && !el.querySelector('*')) { // Only leaf nodes
                              textParts.push(text.trim());
                            }
                          });
                          
                          if (textParts.length > 0) {
                            result = textParts.join(' ');
                          }
                        }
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
                columns: [0, 1, 2], // Export only first 3 columns (excluding action column)
                format: {
                  body: function (data, row, column, node) {
                    // Handle empty data
                    if (!data || data.length <= 0) return data;
                    
                    // Create a temporary div to parse HTML
                    var tempDiv = document.createElement('div');
                    tempDiv.innerHTML = data;
                    
                    var result = '';
                    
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
                      .replace(/[^\x20-\x7E\u00A0-\u024F\u1E00-\u1EFF]/g, ''); // Keep only safe printable characters
                    
                    return result.trim();
                  }
                }
              },
              customize: function (doc) {
                // Defensive checks
                if (!doc || !doc.content || !doc.content[1] || !doc.content[1].table) {
                  console.error('PDF export structure is unexpected');
                  return;
                }
            
                // Page setup
                doc.pageOrientation = 'landscape';
                doc.pageSize = 'A4';
                doc.defaultStyle.fontSize = 10;
                
                // Header styles - make header background darker and text white for contrast
                doc.styles.tableHeader = {
                  fontSize: 12,
                  alignment: 'center',
                  fillColor: '#2c3e50', // Dark blue-gray background
                  color: '#ffffff'      // White text
                };
            
                // Calculate column count and set specific widths
                var columnCount = doc.content[1].table.body[0].length;
                
                // Set column widths for student data
                if (columnCount >= 3) {
                  doc.content[1].table.widths = [
                    '50%',  // Name column
                    '25%',  // Status column
                    '25%'   // Marks column
                  ];
                } else {
                  doc.content[1].table.widths = Array(columnCount).fill('*');
                }
            
                // Adjust cell content and alignment
                doc.content[1].table.body.forEach(function (row, rowIndex) {
                  row.forEach(function (cell, cellIndex) {
                    // Apply header styling to first row (header row)
                    if (rowIndex === 0) {
                      cell.fillColor = '#2c3e50'; // Dark background for header
                      cell.color = '#ffffff';     // White text for header
                    }
                    
                    // Fix text encoding issues
                    if (cell.text) {
                      var cleanText = String(cell.text)
                        .replace(/&amp;/g, '&')
                        .replace(/&lt;/g, '<')
                        .replace(/&gt;/g, '>')
                        .replace(/&quot;/g, '"')
                        .replace(/&#039;/g, "'")
                        .replace(/&nbsp;/g, ' ')
                        .replace(/[\u0000-\u001F\u007F-\u009F]/g, '')
                        .replace(/[^\x20-\x7E\u00A0-\u024F\u1E00-\u1EFF]/g, '');
                      
                      cell.text = cleanText;
                    }
                    
                    // Center-align status and marks columns
                    if (cellIndex === 1 || cellIndex === 2) {
                      cell.alignment = 'center';
                    } else {
                      cell.alignment = 'left'; // Name column
                    }
                    
                    // Ensure text wrapping for long content
                    if (typeof cell.text === 'string' && cell.text.length > 30) {
                      cell.margin = [3, 3, 3, 3];
                    }
                  });
                });
            
                // Page margins
                doc.pageMargins = [40, 40, 40, 40];
                
                // Table margins
                doc.content[1].margin = [0, 20, 0, 20];
                doc.content[1].alignment = 'center';
            
                // Table layout with borders
                doc.content[1].layout = {
                  hLineWidth: function (i, node) {
                    return (i === 0 || i === node.table.body.length) ? 2 : 1;
                  },
                  vLineWidth: function (i, node) {
                    return 1;
                  },
                  hLineColor: function (i, node) {
                    return '#666666';
                  },
                  vLineColor: function (i, node) {
                    return '#666666';
                  },
                  paddingLeft: function(i, node) { return 8; },
                  paddingRight: function(i, node) { return 8; },
                  paddingTop: function(i, node) { return 8; },
                  paddingBottom: function(i, node) { return 8; }
                };
            
                // Add title with dark background for better visibility
                doc.content.splice(0, 0, {
                  text: 'Student Examination Results',
                  style: 'header',
                  alignment: 'center',
                  margin: [0, 0, 0, 20]
                });
            
                // Define header style with dark background
                doc.styles.header = {
                  fontSize: 18,
                  alignment: 'center',
                  color: '#2c3e50' // Dark text for title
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