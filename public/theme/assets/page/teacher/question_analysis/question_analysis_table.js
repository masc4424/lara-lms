// question_analysis_table.js

const localConfig = {
  colors: {
    primary: '#696cff',
    secondary: '#8592a3',
    success: '#71dd37',
    danger: '#ff3e1d',
    warning: '#ffab00',
    info: '#03c3ec'
  },
  colors_label: {
    secondary: '#e0e0e0'
  }
};
 
const headingColor = '#566a7f';
 
// Function to create radial bar chart options
function radialBarChart(_color, value, show) {
  // Decide color based on value
  // const color = value < 50 ? localConfig.colors.danger : localConfig.colors.success;
  let color;
  if (value < 50) {
    color = localConfig.colors.danger;
  } else if (value === 50) {
    color = localConfig.colors.success;
  } else {
    color = localConfig.colors.success;
  }

  const radialBarChartOpt = {
    chart: {
      height: show == 'true' ? 48 : 53,
      width: show == 'true' ? 48 : 43,
      type: 'radialBar'
    },
    plotOptions: {
      radialBar: {
        hollow: {
          size: show == 'true' ? '45%' : '33%'
        },
        dataLabels: {
          show: show == 'true',
          value: {
            offsetY: -10,
            fontSize: '12px',
            fontWeight: 500,
            fontFamily: 'Public Sans',
            color: headingColor
          }
        },
        track: {
          background: localConfig.colors_label.secondary
        }
      }
    },
    stroke: {
      lineCap: 'round'
    },
    colors: [color], // Use calculated color
    grid: {
      padding: {
        top: show == 'true' ? -12 : -15,
        bottom: show == 'true' ? -17 : -15,
        left: show == 'true' ? -17 : -5,
        right: -15
      }
    },
    series: [value],
    labels: show == 'true' ? [''] : ['Progress']
  };

  return radialBarChartOpt;
}
 
// Function to apply the radial bar chart styles to each chart element
function applyDTChartStyles() {
  const chartProgressList = document.querySelectorAll('.chart-progress');
  if (chartProgressList) {
    chartProgressList.forEach(function (chartProgressEl) {
      // Check if chart is already initialized
      if (chartProgressEl.querySelector('.apexcharts-canvas')) {
        return;
      }

      const series = parseFloat(chartProgressEl.dataset.series);
      const dataColor = chartProgressEl.dataset.color;
      const color = localConfig.colors[dataColor] || null; // Pass null if not defined
      
      const progress_variant = chartProgressEl.dataset.progress_variant || 'false';
      const optionsBundle = radialBarChart(color, series, progress_variant);

      try {
        const chart = new ApexCharts(chartProgressEl, optionsBundle);
        chart.render();
      } catch (error) {
        console.error('Error rendering chart:', error);
      }
    });
  }
}
 
// Handle the click on a question
function handleQuestionClick(el) {
  const questionText = el.innerText;

  const cos = el.getAttribute('data-cos');
  const bts = el.getAttribute('data-bts');
  const ques = el.getAttribute('data-ques');
  const quesType = el.getAttribute('data-questype');
  const quesSrno = el.getAttribute('data-srno');

  console.log('co names :', cos);
  
  // Get CO descriptions attribute
  const coDescriptions = el.getAttribute('data-co-descriptions');
  let coDescriptionsArray = [];
  
  // Try to parse the CO descriptions if they exist
  try {
    if (coDescriptions && coDescriptions !== 'null' && coDescriptions !== '') {
      // Make sure we're parsing a valid JSON string
      coDescriptionsArray = JSON.parse(coDescriptions);
      
      // Double-check if the parsed result is an array
      if (!Array.isArray(coDescriptionsArray)) {
        console.log('CO descriptions is not an array:', coDescriptionsArray);
        // If it's an object with numeric keys, convert to array
        if (typeof coDescriptionsArray === 'object') {
          coDescriptionsArray = Object.values(coDescriptionsArray);
        } else {
          // Fall back to an empty array
          coDescriptionsArray = [];
        }
      }
    }
  } catch (e) {
    console.error('Failed to parse CO descriptions:', e);
    console.log('Raw CO descriptions string:', coDescriptions);
    coDescriptionsArray = [];
  }

  // Show the modal
  const modal = $('.modal[data-id="commonModal"]');
  modal.modal('show');

  // Ensure CSRF token is available
  const token = $('meta[name="csrf-token"]').attr('content');
  if (!token) {
    console.error('CSRF token not found');
    toastr.error('Security token not found. Please refresh the page.');
    return;
  }

  // Fetch form data from the route
  $.ajax({
    headers: {
      'X-CSRF-TOKEN': token
    },
    type: "GET",
    url: qa_form, // Using the variable for the URL
    dataType: "json",
    beforeSend: function () {
      modal.find('.modal-title').html('Question Details');
      modal.find('.modal-footer button[type="submit"]').prop('disabled', true);
      modal.find('.modal-body').html('<div class="text-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
    },
    success: function (data) {
      if (data && data.html) {
        // Inject the form into the modal body
        modal.find('.modal-body').html(data.html);
    
        // Update accordion title: Q{quesSrno} - {quesType}
        const accordionButton = modal.find('.accordion-button');
        if (accordionButton.length) {
          accordionButton.text(`Q${quesSrno} - ${quesType}`);
        }
    
        // Update accordion body content with `ques`
        const accordionBody = modal.find('.accordion-body');
        if (accordionBody.length) {
          accordionBody.text(ques);
        }
    
        // Update BT pills - Create a pill for each BT level
        const btContainer = modal.find('#bt-pills-container');
        if (btContainer.length && bts) {
          // Split the comma-separated BT values
          const btArray = bts.split(', ');
          
          // Clear existing content
          btContainer.empty();
          
          // Create a pill for each BT level
          btArray.forEach(bt => {
            const btPill = `<span class="badge rounded-pill bg-label-secondary text-dark me-2 mb-2">${bt}</span>`;
            btContainer.append(btPill);
          });
        }
    
        // Update CO cards with descriptions
        const coContainer = modal.find('#co-cards-container');
        if (coContainer.length) {
          // Clear existing content
          coContainer.empty();
          
          if (Array.isArray(coDescriptionsArray) && coDescriptionsArray.length > 0) {
            // Create a card for each CO with its description
            for (let i = 0; i < coDescriptionsArray.length; i++) {
              const co = coDescriptionsArray[i];
              if (co ) {
                const coName = typeof co === 'object' ? (co.name || 'CO') : co;
                const coDescription = typeof co === 'object' ? (co.description || 'No description available') : 'Course Outcome';

                const coCard = `
                  <div class="card me-2 mb-2">
                    <div class="card-body">
                      <h5 class="card-title">${coName}</h5>
                      <p class="card-text">${coDescription}</p>
                    </div>
                  </div>
                `;
                coContainer.append(coCard);
              }
            }
          } else if (cos) {
            // Fallback to showing just CO names if descriptions aren't available
            const coArray = cos.split(', ');
            
            for (let i = 0; i < coArray.length; i++) {
              const co = coArray[i];
              if (co.trim()) { // Only add cards for non-empty CO values
                const coCard = `
                  <div class="card me-2 mb-2" style="min-width: 150px;">
                    <div class="card-body">
                      <h5 class="card-title">${co}</h5>
                      <p class="card-text">Course Outcome</p>
                    </div>
                  </div>
                `;
                coContainer.append(coCard);
              }
            }
          }
        }
    
        // Reinitialize accordion if necessary
        const accordionEl = document.getElementById('formAccordian');
        if (accordionEl) {
          const myAccordion = new bootstrap.Collapse(accordionEl, {
            toggle: false
          });
        }
    
        // Hide buttons
        modal.find('.modal-footer button[type="submit"]').hide();
        modal.find('.modal-footer button[data-bs-dismiss="modal"]').hide();
      } else {
        modal.find('.modal-body').html('<div class="alert alert-danger">Invalid response from server</div>');
      }
    },
    error: function (xhr, status, error) {
      console.error('Ajax error:', error);
      toastr.error('Something went wrong! Please try again.');
      modal.find('.modal-body').html('<div class="alert alert-danger">Failed to load question details</div>');
    }
  });
}


// Function to calculate truncation length based on actual column width
function calculateTruncationByWidth(columnWidth) {
  // Approximate characters per pixel (adjust based on your font)
  // This is roughly based on average character width in typical web fonts
  const avgCharWidth = 8; // pixels per character (you may need to adjust this)
  
  // Account for padding, margins, and extra space needed
  const usableWidth = columnWidth - 40; // subtract padding/margins
  
  // Calculate approximate character count that will fit
  const maxChars = Math.floor(usableWidth / avgCharWidth);
  
  // Set minimum and maximum limits
  return Math.max(3, Math.min(maxChars, 200));
}

// Function to get actual column width
function getColumnWidth(tableId, columnIndex) {
  try {
    const table = $(`#${tableId}`).DataTable();
    const column = table.column(columnIndex);
    const columnHeader = $(column.header());
    const width = columnHeader.outerWidth();
    return width > 0 ? width : 300; // fallback only if width is invalid
  } catch (e) {
    console.error('Error getting column width:', e);
    return 300;
  }
}

$('<style>#individualQuesReport { width: 200% !important; }</style>').appendTo('head');
$('<style>.chart-progress { margin: 0 auto; display: flex; justify-content: center; }</style>').appendTo('head');
$('<style>.dt-buttons { margin-left: 10px; }</style>').appendTo('head');
// Add style to position the export button correctly
$('<style>.dataTables_filter, .dt-buttons { display: inline-block; }</style>').appendTo('head');
$(function () {
  const dt_ajax_table = '#individualQuesReport';
  
  if ($(dt_ajax_table).length > 0) {
    const page = $('.card-datatable').data('page') || 'default';

    // Initialize DataTable only when accordion is expanded
    const accordionItem = $('#collapseTwo');
    accordionItem.on('shown.bs.collapse', function () {
      // Get the assessment ID from the accordion button
      const assessmentId = $('#headingTwo .accordion-button').data('assessment-id');
      const courseId = $('#SecondChart').data('course-id');
      const dtConfig = {
        processing: true,
        serverSide: true,
        ajax: {
          url: qa_ind_q_report, // Make sure this variable is defined elsewhere in your code
          type: 'GET',
          data: function(d) {
            // Add assessment_id and course_id to the AJAX request
            d.assessment_id = assessmentId;
            d.course_id = courseId; // Added course_id parameter
            return d;
          },
          error: function(xhr, error, thrown) {
            console.error('DataTables error:', error, thrown);
            console.log('Server response:', xhr.responseText); // Log the actual response for debugging
            $(dt_ajax_table + '_wrapper').find('.dataTables_processing').hide();
            toastr.error('Error loading data. Please try again.');
          }
        },
        columns: [
          { data: 'sr_no', width: '5%' },
          {
            data: null, 
            width: '90%',
            render: function(data, type, row, meta) {
              // For export, return the full question text without HTML
              if (type === 'export') {
                return row.question;
              }
              
              // Get the actual column width dynamically
              let columnWidth = 300; // default fallback
              let truncateLength = 37; // default truncate length
              
              // Try to get actual column width
              try {
                if (meta.settings && meta.settings.nTable) {
                  const tableId = meta.settings.nTable.id;
                  columnWidth = getColumnWidth(tableId, meta.col);
                  
                  // Only recalculate if we got a meaningful width
                  if (columnWidth > 100) {
                    truncateLength = calculateTruncationByWidth(columnWidth);
                    console.log('Using calculated truncate length:', truncateLength, 'for width:', columnWidth);
                  } else {
                    console.log('Using default truncate length, width too small:', columnWidth);
                  }
                }
              } catch (e) {
                console.log('Using default column width and truncate length');
              }
              
              // For display, show truncated version with additional info
              const truncatedQuestion = row.question.length > truncateLength ? 
                row.question.substring(0, truncateLength) + '...' : 
                row.question;
              
              // Handle co_descriptions properly based on its format
              let coDescriptionsJson = '[]';
              
              try {
                if (row.co_descriptions) {
                  if (typeof row.co_descriptions === 'string') {
                    coDescriptionsJson = row.co_descriptions;
                  } else if (typeof row.co_descriptions === 'object') {
                    coDescriptionsJson = JSON.stringify(row.co_descriptions);
                  }
                }
              } catch (e) {
                console.error('Error processing CO descriptions:', e);
                coDescriptionsJson = '[]';
              }
              
              // Escape quotes for HTML attribute
              const escapedCoDescriptions = coDescriptionsJson.replace(/"/g, '&quot;');
              
              return `<div class="question-cell" 
                           style="cursor: pointer; color: #696cff; 
                                  overflow: hidden;
                                  word-wrap: break-word;
                                  line-height: 1.4;" 
                           data-question-id="${row.question_id}"
                           data-ques="${$('<div>').text(row.question).html()}"
                           data-cos="${$('<div>').text(row.co_labels).html()}"
                           data-bts="${$('<div>').text(row.bt_labels).html()}"
                           data-questype="${$('<div>').text(row.question_type).html()}"
                           data-srno="${$('<div>').text(row.sr_no).html()}"
                           data-co-descriptions="${escapedCoDescriptions}"
                           onclick="handleQuestionClick(this)">
                        ${truncatedQuestion}
                        <div style="font-size: 12px; color: #888; margin-top: 4px;">
                          ${row.question_type} &nbsp; ${row.co_count}COs &bull; ${row.bt_count}BT
                        </div>
                      </div>`;
            }
          },
          { data: 'avg_score', width: '8%' },
          { 
            data: 'accuracy', 
            width: '8%',
            render: function(data, type, row) {
              if (type === 'export') {
                return data;
              }
              const formattedData = parseFloat(data).toFixed(1);
              // Return the HTML for the chart - will be initialized in drawCallback
              return `<div class="chart-progress" data-series="${formattedData}" data-progress_variant="true"></div>
                      <span class="d-none export-accuracy">${formattedData}</span>`;
            } 
          },
          { data: 'topic', width: '8%' },
          { data: 'attempted', width: '4%' },
          { data: 'correct', width: '4%' },
          { data: 'incorrect', width: '4%' },
          { data: 'skipped', width: '4%' }
        ],
        columnDefs: [
          {
            targets: 0, // sr_no column
            className: 'text-center'
          },
          {
            targets: 1, // question column
            className: 'text-wrap' // Add Bootstrap text-wrap class
          },
          {
            targets: [2, 3, 5, 6, 7, 8], // numeric columns
            className: 'text-center'
          },
          {
            targets: 3, // accuracy chart column
            orderable: false,
            searchable: false,
            className: 'text-center'
          }
        ],
        scrollX: true,
        scrollCollapse: true,
        autoWidth: false,
        autoWidth: true,
        order: [[0, 'asc']], // Default order by sr_no
        // Change the dom option to put buttons after the filter
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-end align-items-center"f<"dt-buttons btn-group flex-wrap"B>>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
        displayLength: 10,
        lengthMenu: [10, 25, 50, 75, 100],
        buttons: [
          {
            extend: 'collection',
            className: 'btn btn-label-primary dropdown-toggle ms-2',
            text: '<i class="ti ti-file-export me-sm-1"></i> <span class="d-none d-sm-inline-block">Export</span>',
            buttons: [
              {
                extend: 'csv',
                text: '<i class="ti ti-file-text me-1"></i>CSV',
                className: 'dropdown-item',
                exportOptions: { 
                  columns: ':visible:not(.noExport)',
                  format: {
                    body: function(data, row, column, node) {
                      // For the question column, extract just the original question text from data attributes
                      if (column === 1) {
                        // Try to get the original question text from data attribute
                        const div = document.createElement('div');
                        div.innerHTML = data;
                        const questionCell = div.querySelector('.question-cell');
                        
                        if (questionCell && questionCell.dataset.ques) {
                          return questionCell.dataset.ques;
                        }
                      }
                      
                      // For other columns or if extraction fails, ensure data is a string before using replace
                      return typeof data === 'string' ? data.replace(/<[^>]+>/g, '').replace(/&nbsp;/g, ' ') : data;
                    }
                  }
                }
              },
              {
                extend: 'excel',
                text: '<i class="ti ti-file-spreadsheet me-1"></i>Excel',
                className: 'dropdown-item',
                exportOptions: { 
                  columns: ':visible:not(.noExport)',
                  format: {
                    body: function(data, row, column, node) {
                      // For the question column, extract just the original question text from data attributes
                      if (column === 1) {
                        // Try to get the original question text from data attribute
                        const div = document.createElement('div');
                        div.innerHTML = data;
                        const questionCell = div.querySelector('.question-cell');
                        
                        if (questionCell && questionCell.dataset.ques) {
                          return questionCell.dataset.ques;
                        }
                      }
                      
                      // For other columns or if extraction fails, ensure data is a string before using replace
                      return typeof data === 'string' ? data.replace(/<[^>]+>/g, '') : data;
                    }
                  }
                }
              },
              {
                extend: 'pdf',
                text: '<i class="ti ti-file-description me-1"></i>PDF',
                className: 'dropdown-item',
                exportOptions: { 
                  columns: ':visible:not(.noExport)',
                  format: {
                    body: function(data, row, column, node) {
                      // For the question column, extract just the original question text from data attributes
                      if (column === 1) {
                        // Try to get the original question text from data attribute
                        const div = document.createElement('div');
                        div.innerHTML = data;
                        const questionCell = div.querySelector('.question-cell');
                        
                        if (questionCell && questionCell.dataset.ques) {
                          return questionCell.dataset.ques;
                        }
                      }
                      
                      // For other columns or if extraction fails, ensure data is a string before using replace
                      return typeof data === 'string' ? data.replace(/<[^>]+>/g, '') : data;
                    }
                  }
                }
              }
            ]
          }
        ],
        language: {
          searchPlaceholder: "Search " + page.toLowerCase() + " here...",
          processing: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>'
        },
        drawCallback: function () {
          // Initialize charts after table is drawn
          setTimeout(function() {
            applyDTChartStyles();
          }, 100);
          
          // Force recalculation of truncation after table is fully rendered
          setTimeout(() => {
            const table = $(dt_ajax_table).DataTable();
            
            // Get all question cells and recalculate truncation
            table.rows().every(function() {
              const rowNode = this.node();
              const questionCell = $(rowNode).find('.question-cell');
              
              if (questionCell.length) {
                const originalQuestion = questionCell.attr('data-ques');
                if (originalQuestion) {
                  // Get current column width
                  const columnWidth = getColumnWidth('individualQuesReport', 1);
                  const newTruncateLength = calculateTruncationByWidth(columnWidth);
                  
                  console.log('Recalculating for row - Width:', columnWidth, 'New truncate:', newTruncateLength);
                  
                  // Update the truncated text
                  const newTruncatedQuestion = originalQuestion.length > newTruncateLength ? 
                    originalQuestion.substring(0, newTruncateLength) + '...' : 
                    originalQuestion;
                  
                  // Update only the question text, keep the metadata div
                  const metadataDiv = questionCell.find('div').prop('outerHTML') || '';
                  questionCell.html(newTruncatedQuestion + metadataDiv);
                }
              }
            });
          }, 200);
          
          // Optional: Adjust positioning of elements after render
          $(dt_ajax_table + '_wrapper .dt-buttons').css('margin-bottom', '0');
        }
      };

      // Initialize DataTable when the accordion is opened
      const table = $(dt_ajax_table).DataTable(dtConfig);

      setupColumnResizeListener('individualQuesReport');
      
      // Add event listener for debugging
      $(dt_ajax_table).on('xhr.dt', function(e, settings, json, xhr) {
        console.log('DataTables XHR response:', json);
      });
    });

    // Optional: If you want to destroy the table when the accordion is collapsed
    accordionItem.on('hidden.bs.collapse', function () {
      if ($.fn.DataTable.isDataTable(dt_ajax_table)) {
        $(dt_ajax_table).DataTable().clear().destroy();
      }
    });
  }
});

// Function to refresh table when column is resized
function setupColumnResizeListener(tableId) {
  // Listen for column resize events (if using column resize plugin)
  $(`#${tableId}`).on('column-resize.dt', function(e, settings, details) {
    console.log('Column resized:', details);
    // Redraw table to apply new truncation
    setTimeout(() => {
      $(`#${tableId}`).DataTable().draw(false);
    }, 100);
  });
  
  // Alternative: Listen for window resize to handle responsive changes
  let resizeTimer;
  $(window).on('resize', function() {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function() {
      if ($.fn.DataTable.isDataTable(`#${tableId}`)) {
        $(`#${tableId}`).DataTable().columns.adjust().draw(false);
      }
    }, 250);
  });
} 


