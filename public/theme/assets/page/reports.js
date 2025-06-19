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
      searching: false,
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
                      
                      // Check if it contains user-name class (columns 3,4 with nested structure)
                      var userNameEl = tempDiv.querySelector('.user-name .emp_name');
                      if (userNameEl) {
                        result = userNameEl.textContent || userNameEl.innerText || '';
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
                columns: columns,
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
                      
                      // Handle user-name class specifically (for columns with nested structure)
                      var userNameEl = tempDiv.querySelector('.user-name .emp_name');
                      if (userNameEl) {
                        result = userNameEl.textContent || userNameEl.innerText || '';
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
                columns: columns,
                format: {
                  body: function (data, row, column, node) {
                    // Handle empty data
                    if (!data || data.length <= 0) return data;
                    
                    // Create a temporary div to parse HTML
                    var tempDiv = document.createElement('div');
                    tempDiv.innerHTML = data;
                    
                    var result = '';
                    
                    // Check if it contains user-name class
                    var userNameEl = tempDiv.querySelector('.user-name .emp_name');
                    if (userNameEl) {
                      result = userNameEl.textContent || userNameEl.innerText || '';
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
            
                // Fix font encoding issues
                doc.defaultStyle.font = 'Helvetica';
                
                // Page setup - use A3 for more columns or keep A4 landscape
                doc.pageOrientation = 'landscape';
                doc.pageSize = 'A3'; // Changed from A4 to A3 for more space
                doc.defaultStyle.fontSize = 8; // Reduced font size
                
                // Header styles
                doc.styles.tableHeader.fontSize = 9; // Reduced header font size
                doc.styles.tableHeader.alignment = 'center';
            
                // Calculate column count and set specific widths
                var columnCount = doc.content[1].table.body[0].length;
                
                // Option 1: Set specific widths based on content type
                // Adjust these percentages based on your actual column content
                if (columnCount >= 7) {
                  doc.content[1].table.widths = [
                    '8%',   // Column 0 - typically ID/number
                    '12%',  // Column 1 - date
                    '15%',  // Column 2 - name/description
                    '12%',  // Column 3 - time in
                    '12%',  // Column 4 - time out
                    '15%',  // Column 5 - status/details
                    '10%',  // Column 6 - hours/duration
                    '16%'   // Column 7 - remarks/notes
                  ];
                } else {
                  // Fallback for fewer columns
                  doc.content[1].table.widths = Array(columnCount).fill('*');
                }
            
                // Adjust cell content and alignment
                doc.content[1].table.body.forEach(function (row, rowIndex) {
                  row.forEach(function (cell, cellIndex) {
                    // Fix text encoding issues
                    if (cell.text) {
                      // Clean up the text content
                      var cleanText = String(cell.text)
                        .replace(/&amp;/g, '&')
                        .replace(/&lt;/g, '<')
                        .replace(/&gt;/g, '>')
                        .replace(/&quot;/g, '"')
                        .replace(/&#039;/g, "'")
                        .replace(/&nbsp;/g, ' ')
                        .replace(/[\u0000-\u001F\u007F-\u009F]/g, '') // Remove control characters
                        .replace(/[^\x20-\x7E\u00A0-\u024F\u1E00-\u1EFF]/g, ''); // Keep only printable characters
                      
                      cell.text = cleanText;
                    }
                    
                    // Center-align most columns
                    cell.alignment = 'center';
                    
                    // Left-align text-heavy columns (adjust indices as needed)
                    if (cellIndex === 2 || cellIndex === 7) { // Name and remarks columns
                      cell.alignment = 'left';
                    }
                    
                    // Ensure text wrapping for long content
                    if (typeof cell.text === 'string' && cell.text.length > 20) {
                      cell.margin = [2, 2, 2, 2];
                    }
                  });
                });
            
                // Page margins - reduce for more space
                doc.pageMargins = [20, 20, 20, 20]; // [left, top, right, bottom]
                
                // Table margins
                doc.content[1].margin = [0, 10, 0, 10];
                doc.content[1].alignment = 'center';
            
                // Table layout with borders
                doc.content[1].layout = {
                  hLineWidth: function (i, node) {
                    return (i === 0 || i === node.table.body.length) ? 1 : 0.5;
                  },
                  vLineWidth: function (i, node) {
                    return 0.5;
                  },
                  hLineColor: function (i, node) {
                    return '#cccccc';
                  },
                  vLineColor: function (i, node) {
                    return '#cccccc';
                  },
                  paddingLeft: function(i, node) { return 4; },
                  paddingRight: function(i, node) { return 4; },
                  paddingTop: function(i, node) { return 4; },
                  paddingBottom: function(i, node) { return 4; }
                };
            
                // Debug logging
                console.log('PDF Export Customization Applied - Column Count:', columnCount);
                console.log('Table widths:', doc.content[1].table.widths);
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