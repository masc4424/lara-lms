/**
 * DataTables Basic
 */

'use strict';

let fv, offCanvasEl;

// datatable (jquery)
window.onload = (function () {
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
                try {
                  // === Page setup ===
                  doc.pageSize = 'TABLOID';               // Use larger paper size
                  doc.pageOrientation = 'landscape';    // Ensure landscape orientation
                  doc.pageMargins = [20, 20, 20, 20];   // Standard margins
                  delete doc.defaultStyle.font;        // Use default font to avoid errors
                  doc.defaultStyle.fontSize = 9;

                  // === Validate structure ===
                  if (!doc || !doc.content || !doc.content[1] || !doc.content[1].table || !doc.content[1].table.body) {
                    console.error('PDF export structure is unexpected');
                    return;
                  }

                  if (!Array.isArray(doc.content[1].table.body) || doc.content[1].table.body.length === 0) {
                    console.error('PDF export table body is invalid');
                    return;
                  }

                  if (!doc.content[1].table.body[0] || !Array.isArray(doc.content[1].table.body[0])) {
                    console.error('PDF export first row is invalid');
                    return;
                  }

                  // === Header style ===
                  if (doc.styles && doc.styles.tableHeader) {
                    doc.styles.tableHeader.fontSize = 10;
                    doc.styles.tableHeader.alignment = 'center';
                    delete doc.styles.tableHeader.font;
                  }

                  // === Column widths ===
                  var columnCount = doc.content[1].table.body[0].length;
                  if (columnCount <= 0) {
                    console.error('Invalid column count:', columnCount);
                    return;
                  }

                  // You can either:
                  // A) Use this for strict 16-column support
                  if (columnCount === 16) {
                    doc.content[1].table.widths = [
                      '6%',   // 0 - Student ID
                      '10%',  // 1 - Student Name
                      '12%',  // 2 - Email
                      '8%',   // 3 - Program
                      '6%',   // 4 - Semester
                      '10%',  // 5 - Exam Name
                      '6%',   // 6 - Duration
                      '10%',  // 7 - Exam Schedule From
                      '10%',  // 8 - Exam Schedule End
                      '10%',  // 9 - Student Start Time
                      '10%',  //10 - Student End Time
                      '8%',   //11 - Upload Answer Sheet
                      '8%',   //12 - Attempt Status
                      '6%',   //13 - Marks
                      '10%',  //14 - Evaluator Name
                      '10%'   //15 - Invigilator Name
                    ];
                  } else {
                    // B) Fallback to proportional auto widths
                    doc.content[1].table.widths = Array(columnCount).fill('*');
                  }

                  // === Clean table data ===
                  var validRows = [];
                  doc.content[1].table.body.forEach(function (row, rowIndex) {
                    if (Array.isArray(row)) {
                      var validRow = [];

                      for (var i = 0; i < columnCount; i++) {
                        var cell = row[i] || { text: '' };

                        if (typeof cell === 'string') {
                          cell = { text: cell };
                        }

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
                        } else {
                          cell.text = '';
                        }

                        // Align text
                        cell.alignment = 'center';
                        if (i === 2 || i === 7) {
                          cell.alignment = 'left';
                        }

                        // Add padding for long text
                        if (typeof cell.text === 'string' && cell.text.length > 20) {
                          cell.margin = [2, 2, 2, 2];
                        }

                        validRow.push(cell);
                      }

                      validRows.push(validRow);
                    }
                  });

                  // Replace body
                  doc.content[1].table.body = validRows;

                  // === Table styles ===
                  doc.content[1].margin = [0, 10, 0, 10];
                  doc.content[1].alignment = 'center';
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

                  console.log('PDF Export Customization Applied Successfully');
                } catch (error) {
                  console.error('Error in PDF customize function:', error);
                  // fallback setup
                  if (doc && doc.defaultStyle) {
                    delete doc.defaultStyle.font;
                    doc.pageSize = 'A4';
                    doc.pageOrientation = 'landscape';
                  }
                }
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

  $.validator.setDefaults({
    submitHandler: function(form){
      var data = $(form).serialize();
      window.location.href = $(form).attr('action')+'?'+data;
    }
  });
  $('#validation-form').validate({
    rules: {
      section_id: {
        required: true,
      },
    },
    messages: {
      section_id: {
        required: "Please select a section",
      },
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });

});